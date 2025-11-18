<?php

namespace App\Repositories;

use App\Database;

class ProductRepository
{
    public function all(): array
    {
        $stmt = Database::connection()->query('SELECT * FROM products ORDER BY name');
        return $stmt->fetchAll();
    }

    public function count(): int
    {
        $stmt = Database::connection()->query('SELECT COUNT(*) as total FROM products');
        $row = $stmt->fetch();
        return (int) ($row['total'] ?? 0);
    }

    public function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO products (name, description, unit_price) VALUES (:name, :description, :unit_price)'
        );
        $stmt->execute([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'unit_price' => $data['unit_price'],
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE products SET name = :name, description = :description, unit_price = :unit_price WHERE id = :id'
        );
        $stmt->execute([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'unit_price' => $data['unit_price'],
            'id' => $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
