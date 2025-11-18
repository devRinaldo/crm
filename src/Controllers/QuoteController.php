<?php

namespace App\Controllers;

use App\Repositories\ClientRepository;
use App\Repositories\ProductRepository;
use App\Repositories\QuoteRepository;
use App\Services\PdfGenerator;
use App\Services\WhatsAppLinkGenerator;
use App\Support\Flash;

class QuoteController extends Controller
{
    public function __construct(
        private QuoteRepository $quotes,
        private ClientRepository $clients,
        private ProductRepository $products,
        private PdfGenerator $pdf,
        array $config
    ) {
        parent::__construct($config);
    }

    public function index(): void
    {
        $this->render('quotes/index', [
            'quotes' => $this->quotes->all(),
        ]);
    }

    public function create(): void
    {
        $this->render('quotes/form', [
            'clients' => $this->clients->all(),
            'products' => $this->products->all(),
            'selectedClient' => isset($_GET['client']) ? (int) $_GET['client'] : null,
        ]);
    }

    public function store(): void
    {
        $payload = $this->sanitize($_POST);
        if ($payload['client_id'] <= 0) {
            Flash::add('danger', 'Selecione um cliente.');
            $this->redirect('index.php?page=quotes&action=create');
        }
        if (empty($payload['items'])) {
            Flash::add('danger', 'Adicione ao menos um item.');
            $this->redirect('index.php?page=quotes&action=create');
        }

        $quoteId = $this->quotes->create($payload);
        $quote = $this->quotes->find($quoteId);
        $filename = $this->generatePdf($quote);
        $this->quotes->attachPdf($quoteId, $filename);

        Flash::add('success', 'Orçamento criado e PDF gerado.');
        $this->redirect('index.php?page=quotes&action=show&id=' . $quoteId);
    }

    public function show(int $id): void
    {
        $quote = $this->quotes->find($id);
        if (!$quote) {
            Flash::add('danger', 'Orçamento não encontrado.');
            $this->redirect('index.php?page=quotes');
        }

        $pdfUrl = $this->pdfPublicUrl($quote['pdf_filename']);
        $whatsappLink = null;
        if (!empty($quote['client_phone']) && $pdfUrl) {
            $message = sprintf('Olá %s! Segue seu orçamento #%d: %s', $quote['client_name'], $quote['id'], $pdfUrl);
            $whatsappLink = WhatsAppLinkGenerator::build(
                $quote['client_phone'],
                $message,
                $this->config['app']['whatsapp']
            );
        }

        $this->render('quotes/show', [
            'quote' => $quote,
            'pdfUrl' => $pdfUrl,
            'whatsappLink' => $whatsappLink,
        ]);
    }

    public function updateStatus(int $id): void
    {
        $quote = $this->quotes->find($id);
        if (!$quote) {
            Flash::add('danger', 'Orçamento não encontrado.');
            $this->redirect('index.php?page=quotes');
        }

        $status = $_POST['status'] ?? $quote['status'];
        $this->quotes->updateStatus($id, $status);
        Flash::add('success', 'Status atualizado.');
        $this->redirect('index.php?page=quotes&action=show&id=' . $id);
    }

    public function regenerate(int $id): void
    {
        $quote = $this->quotes->find($id);
        if (!$quote) {
            Flash::add('danger', 'Orçamento não encontrado.');
            $this->redirect('index.php?page=quotes');
        }

        $filename = $this->generatePdf($quote);
        $this->quotes->attachPdf($id, $filename);
        Flash::add('success', 'PDF atualizado.');
        $this->redirect('index.php?page=quotes&action=show&id=' . $id);
    }

    public function destroy(int $id): void
    {
        $quote = $this->quotes->find($id);
        if ($quote && $quote['pdf_filename']) {
            $path = $this->pdfStoragePath($quote['pdf_filename']);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $this->quotes->updateStatus($id, 'recusado');
        Flash::add('success', 'Orçamento marcado como recusado.');
        $this->redirect('index.php?page=quotes');
    }

    private function sanitize(array $input): array
    {
        $items = [];
        $descriptions = $input['item_description'] ?? [];
        $quantities = $input['item_quantity'] ?? [];
        $prices = $input['item_unit_price'] ?? [];
        $products = $input['item_product_id'] ?? [];

        foreach ($descriptions as $index => $description) {
            $description = trim((string) $description);
            if ($description === '') {
                continue;
            }

            $quantity = (float) ($quantities[$index] ?? 1);
            $unitPrice = (float) ($prices[$index] ?? 0);
            if ($quantity <= 0 || $unitPrice < 0) {
                continue;
            }
            $productIdRaw = $products[$index] ?? null;
            $items[] = [
                'product_id' => $productIdRaw ? (int) $productIdRaw : null,
                'description' => $description,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $quantity * $unitPrice,
            ];
        }

        $total = array_reduce($items, fn ($carry, $item) => $carry + $item['subtotal'], 0.0);

        return [
            'client_id' => (int) ($input['client_id'] ?? 0),
            'notes' => trim($input['notes'] ?? ''),
            'status' => $input['status'] ?? 'enviado',
            'total' => $total,
            'items' => $items,
        ];
    }

    private function generatePdf(array $quote): string
    {
        $storageDir = $this->pdfStoragePath();
        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0775, true);
        }

        $filename = sprintf('orcamento-%d.pdf', $quote['id']);
        $path = $this->pdfStoragePath($filename);

        ob_start();
        $config = $this->config;
        include __DIR__ . '/../../templates/quotes/pdf.php';
        $html = ob_get_clean();

        $pdfContent = $this->pdf->render($html);
        file_put_contents($path, $pdfContent);

        return $filename;
    }

    private function pdfStoragePath(?string $filename = null): string
    {
        $path = __DIR__ . '/../../public' . $this->config['app']['public_storage_path'];
        if ($filename) {
            return $path . '/' . $filename;
        }
        return $path;
    }

    private function pdfPublicUrl(?string $filename): ?string
    {
        if (!$filename) {
            return null;
        }

        return rtrim($this->config['app']['base_url'], '/') . $this->config['app']['public_storage_path'] . '/' . $filename;
    }
}
