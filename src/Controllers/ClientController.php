<?php

namespace App\Controllers;

use App\Repositories\ClientRepository;
use App\Support\Flash;

class ClientController extends Controller
{
    public function __construct(private ClientRepository $clients, array $config)
    {
        parent::__construct($config);
    }

    public function index(): void
    {
        $this->render('clients/index', [
            'clients' => $this->clients->all(),
        ]);
    }

    public function create(): void
    {
        $this->render('clients/form', [
            'client' => null,
            'title' => 'Novo cliente',
        ]);
    }

    public function store(): void
    {
        $data = $this->sanitize($_POST);
        $this->clients->create($data);
        Flash::add('success', 'Cliente cadastrado.');
        $this->redirect('index.php?page=clients');
    }

    public function edit(int $id): void
    {
        $client = $this->clients->find($id);
        if (!$client) {
            Flash::add('danger', 'Cliente não encontrado.');
            $this->redirect('index.php?page=clients');
        }

        $this->render('clients/form', [
            'client' => $client,
            'title' => 'Editar cliente',
        ]);
    }

    public function update(int $id): void
    {
        $client = $this->clients->find($id);
        if (!$client) {
            Flash::add('danger', 'Cliente não encontrado.');
            $this->redirect('index.php?page=clients');
        }

        $data = $this->sanitize($_POST);
        $this->clients->update($id, $data);
        Flash::add('success', 'Cliente atualizado.');
        $this->redirect('index.php?page=clients');
    }

    public function destroy(int $id): void
    {
        $this->clients->delete($id);
        Flash::add('success', 'Cliente excluído.');
        $this->redirect('index.php?page=clients');
    }

    public function show(int $id): void
    {
        $client = $this->clients->find($id);
        if (!$client) {
            Flash::add('danger', 'Cliente não encontrado.');
            $this->redirect('index.php?page=clients');
        }

        $history = $this->clients->quoteHistory($id);

        $this->render('clients/show', [
            'client' => $client,
            'history' => $history,
        ]);
    }

    private function sanitize(array $input): array
    {
        return [
            'name' => trim($input['name'] ?? ''),
            'email' => trim($input['email'] ?? ''),
            'phone' => trim($input['phone'] ?? ''),
            'document' => trim($input['document'] ?? ''),
            'address' => trim($input['address'] ?? ''),
        ];
    }
}
