<?php

namespace App\Controllers;

use App\Repositories\ProductRepository;
use App\Support\Flash;

class ProductController extends Controller
{
    public function __construct(private ProductRepository $products, array $config)
    {
        parent::__construct($config);
    }

    public function index(): void
    {
        $this->render('products/index', [
            'products' => $this->products->all(),
        ]);
    }

    public function create(): void
    {
        $this->render('products/form', [
            'product' => null,
            'title' => 'Novo produto/serviço',
        ]);
    }

    public function store(): void
    {
        $data = $this->sanitize($_POST);
        $this->products->create($data);
        Flash::add('success', 'Produto cadastrado.');
        $this->redirect('index.php?page=products');
    }

    public function edit(int $id): void
    {
        $product = $this->products->find($id);
        if (!$product) {
            Flash::add('danger', 'Produto não encontrado.');
            $this->redirect('index.php?page=products');
        }

        $this->render('products/form', [
            'product' => $product,
            'title' => 'Editar produto/serviço',
        ]);
    }

    public function update(int $id): void
    {
        $product = $this->products->find($id);
        if (!$product) {
            Flash::add('danger', 'Produto não encontrado.');
            $this->redirect('index.php?page=products');
        }

        $data = $this->sanitize($_POST);
        $this->products->update($id, $data);
        Flash::add('success', 'Produto atualizado.');
        $this->redirect('index.php?page=products');
    }

    public function destroy(int $id): void
    {
        $this->products->delete($id);
        Flash::add('success', 'Produto excluído.');
        $this->redirect('index.php?page=products');
    }

    private function sanitize(array $input): array
    {
        return [
            'name' => trim($input['name'] ?? ''),
            'description' => trim($input['description'] ?? ''),
            'unit_price' => (float) ($input['unit_price'] ?? 0),
        ];
    }
}
