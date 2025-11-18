<?php

namespace App\Repositories;

use App\Database;
use DateTimeImmutable;
use PDO;

class QuoteRepository
{
    public function all(): array
    {
        $sql = 'SELECT q.*, c.name AS client_name FROM quotes q INNER JOIN clients c ON c.id = q.client_id ORDER BY q.issued_at DESC';
        $stmt = Database::connection()->query($sql);
        return $stmt->fetchAll();
    }

    public function count(): int
    {
        $stmt = Database::connection()->query('SELECT COUNT(*) as total FROM quotes');
        $row = $stmt->fetch();
        return (int) ($row['total'] ?? 0);
    }

    public function find(int $id): ?array
    {
        $sql = 'SELECT q.*, c.name AS client_name, c.email AS client_email, c.phone AS client_phone, c.address AS client_address, c.document AS client_document FROM quotes q INNER JOIN clients c ON c.id = q.client_id WHERE q.id = :id';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $quote = $stmt->fetch();

        if (!$quote) {
            return null;
        }

        $quote['items'] = $this->itemsForQuote($id);
        return $quote;
    }

    public function create(array $data): int
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('INSERT INTO quotes (client_id, notes, total, status, issued_at) VALUES (:client_id, :notes, :total, :status, :issued_at)');
            $stmt->execute([
                'client_id' => $data['client_id'],
                'notes' => $data['notes'] ?? null,
                'total' => $data['total'],
                'status' => $data['status'] ?? 'enviado',
                'issued_at' => $data['issued_at'] ?? (new DateTimeImmutable())->format('Y-m-d H:i:s'),
            ]);

            $quoteId = (int) $pdo->lastInsertId();

            $this->syncItems($quoteId, $data['items']);

            $pdo->commit();
            return $quoteId;
        } catch (\Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public function update(int $id, array $data): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('UPDATE quotes SET client_id = :client_id, notes = :notes, total = :total, status = :status WHERE id = :id');
            $stmt->execute([
                'client_id' => $data['client_id'],
                'notes' => $data['notes'] ?? null,
                'total' => $data['total'],
                'status' => $data['status'] ?? 'enviado',
                'id' => $id,
            ]);

            if (!empty($data['items'])) {
                $deleteStmt = $pdo->prepare('DELETE FROM quote_items WHERE quote_id = :quote_id');
                $deleteStmt->execute(['quote_id' => $id]);
                $this->syncItems($id, $data['items']);
            }

            $pdo->commit();
        } catch (\Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = Database::connection()->prepare('UPDATE quotes SET status = :status WHERE id = :id');
        $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function attachPdf(int $id, string $filename): void
    {
        $stmt = Database::connection()->prepare('UPDATE quotes SET pdf_filename = :filename WHERE id = :id');
        $stmt->execute(['filename' => $filename, 'id' => $id]);
    }

    private function syncItems(int $quoteId, array $items): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO quote_items (quote_id, product_id, description, quantity, unit_price, subtotal) VALUES (:quote_id, :product_id, :description, :quantity, :unit_price, :subtotal)'
        );

        foreach ($items as $item) {
            $stmt->execute([
                'quote_id' => $quoteId,
                'product_id' => $item['product_id'] ?? null,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $item['subtotal'],
            ]);
        }
    }

    private function itemsForQuote(int $quoteId): array
    {
        $sql = 'SELECT qi.*, p.name AS product_name FROM quote_items qi LEFT JOIN products p ON p.id = qi.product_id WHERE qi.quote_id = :quote_id';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(['quote_id' => $quoteId]);
        return $stmt->fetchAll();
    }
}
