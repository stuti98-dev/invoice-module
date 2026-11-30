<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use PDO;
use RuntimeException;

final class ProductRepository
{
    public function __construct(private readonly PDO $pdo) {}

    /** @return Product[] */
    public function findAll(): array
    {
        $rows = $this->pdo->query('SELECT id, name, unit_price FROM products ORDER BY name')->fetchAll();
        return array_map(
            static fn(array $row): Product => new Product((int)$row['id'], $row['name'], (float)$row['unit_price']),
            $rows
        );
    }

    public function findById(int $id): Product
    {
        $stmt = $this->pdo->prepare('SELECT id, name, unit_price FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new RuntimeException('One of the selected products was not found.');
        }
        return new Product((int)$row['id'], $row['name'], (float)$row['unit_price']);
    }
}
