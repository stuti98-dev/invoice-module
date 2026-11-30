<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Customer;
use PDO;
use RuntimeException;

final class CustomerRepository
{
    public function __construct(private readonly PDO $pdo) {}

    /** @return Customer[] */
    public function findAll(): array
    {
        $rows = $this->pdo->query('SELECT id, name, email, tier FROM customers ORDER BY name')->fetchAll();
        return array_map(
            static fn(array $row): Customer => new Customer((int)$row['id'], $row['name'], $row['email'], $row['tier']),
            $rows
        );
    }

    public function findById(int $id): Customer
    {
        $stmt = $this->pdo->prepare('SELECT id, name, email, tier FROM customers WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new RuntimeException('Selected customer was not found.');
        }
        return new Customer((int)$row['id'], $row['name'], $row['email'], $row['tier']);
    }
}
