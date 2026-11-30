<?php
declare(strict_types=1);

namespace App\Repositories;

use PDO;
use RuntimeException;

final class InvoiceRepository
{
    public function __construct(private readonly PDO $pdo) {}

    public function findWithItems(int $id): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT i.*, c.name AS customer_name, c.email AS customer_email
             FROM invoices i INNER JOIN customers c ON c.id = i.customer_id
             WHERE i.id = :id'
        );
        $stmt->execute(['id' => $id]);
        $invoice = $stmt->fetch();
        if (!$invoice) {
            throw new RuntimeException('Invoice could not be found.');
        }

        $lines = $this->pdo->prepare(
            'SELECT description, quantity, unit_price, line_subtotal
             FROM invoice_items WHERE invoice_id = :id ORDER BY id'
        );
        $lines->execute(['id' => $id]);

        return ['invoice' => $invoice, 'items' => $lines->fetchAll()];
    }
}
