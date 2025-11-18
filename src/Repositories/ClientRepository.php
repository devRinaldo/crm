<?php

namespace App\Repositories;

use App\Database;
use PDO;

class ClientRepository
{
    public function all(): array
    {
        $stmt = Database::connection()->query('SELECT * FROM clients ORDER BY name');
        return $stmt->fetchAll();
    }

    public function paginate(int $perPage = 20): array
    {
        $stmt = Database::connection()->query('SELECT * FROM clients ORDER BY created_at DESC LIMIT ' . $perPage);
        return $stmt->fetchAll();
    }

    public function count(): int
    {
        $stmt = Database::connection()->query('SELECT COUNT(*) as total FROM clients');
        $row = $stmt->fetch();
        return (int) ($row['total'] ?? 0);
    }

    public function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM clients WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO clients (name, email, phone, document, address) VALUES (:name, :email, :phone, :document, :address)'
        );
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'document' => $data['document'] ?? null,
            'address' => $data['address'] ?? null,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE clients SET name = :name, email = :email, phone = :phone, document = :document, address = :address WHERE id = :id'
        );
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'document' => $data['document'] ?? null,
            'address' => $data['address'] ?? null,
            'id' => $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM clients WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function quoteHistory(int $clientId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT q.*, COUNT(qi.id) as items_count FROM quotes q LEFT JOIN quote_items qi ON qi.quote_id = q.id WHERE q.client_id = :clientId GROUP BY q.id ORDER BY q.issued_at DESC'
        );
        $stmt->execute(['clientId' => $clientId]);
        return $stmt->fetchAll();
    }
}
