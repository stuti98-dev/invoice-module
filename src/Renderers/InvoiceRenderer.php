<?php
declare(strict_types=1);

namespace App\Renderers;

final class InvoiceRenderer
{
    public function render(array $data): string
    {
        $invoice = $data['invoice'];
        $items = $data['items'];
        $e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $money = static fn($value): string => '₹' . number_format((float)$value, 2);

        $rows = '';
        foreach ($items as $item) {
            $rows .= '<tr><td>' . $e($item['description']) . '</td>'
                . '<td class="num">' . (int)$item['quantity'] . '</td>'
                . '<td class="num">' . $money($item['unit_price']) . '</td>'
                . '<td class="num">' . $money($item['line_subtotal']) . '</td></tr>';
        }

        $number = 'INV-' . str_pad((string)$invoice['id'], 6, '0', STR_PAD_LEFT);
        return '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<title>' . $e($number) . '</title><style>
            *{box-sizing:border-box}body{margin:0;padding:32px;background:#f2f4f7;color:#202938;font-family:Arial,sans-serif}
            .paper{max-width:900px;margin:auto;background:white;padding:42px;border-radius:12px;box-shadow:0 8px 32px #17203312}
            .top{display:flex;justify-content:space-between;gap:20px;border-bottom:2px solid #e8ebef;padding-bottom:24px}
            h1{font-size:30px;margin:0 0 8px}.muted{color:#6b7280}.right{text-align:right}
            .bill{margin:26px 0}table{width:100%;border-collapse:collapse;margin-top:24px}
            th,td{padding:14px 12px;border-bottom:1px solid #e8ebef;text-align:left}th{background:#f8fafc;color:#657084;font-size:12px;text-transform:uppercase}
            .num{text-align:right}.summary{width:min(360px,100%);margin:26px 0 0 auto}.line{display:flex;justify-content:space-between;padding:9px 0}
            .grand{border-top:2px solid #202938;margin-top:8px;padding-top:16px;font-size:21px;font-weight:bold}
            .actions{max-width:900px;margin:16px auto;text-align:right}.print{background:#1f2937;color:white;border:0;border-radius:7px;padding:11px 18px;cursor:pointer}
            @media print{body{background:white;padding:0}.paper{box-shadow:none;border-radius:0}.actions{display:none}}
            @media(max-width:600px){body{padding:10px}.paper{padding:20px}.top{display:block}.right{text-align:left;margin-top:18px}th,td{padding:9px 5px;font-size:13px}}
            </style></head><body><div class="actions"><button class="print" onclick="window.print()">Print invoice</button></div><main class="paper">'
            . '<header class="top"><div><h1>INVOICE</h1><div class="muted">Thank you for your business.</div></div>'
            . '<div class="right"><strong>' . $e($number) . '</strong><br><span class="muted">Date: ' . $e($invoice['created_at']) . '</span></div></header>'
            . '<section class="bill"><strong>Bill To</strong><br>' . $e($invoice['customer_name']) . '<br><span class="muted">' . $e($invoice['customer_email']) . '</span>'
            . '<br><span class="muted">Customer tier: ' . $e($invoice['customer_tier']) . '</span></section>'
            . '<table><thead><tr><th>Product</th><th class="num">Qty</th><th class="num">Unit price</th><th class="num">Subtotal</th></tr></thead><tbody>' . $rows . '</tbody></table>'
            . '<section class="summary"><div class="line"><span>Subtotal</span><strong>' . $money($invoice['subtotal']) . '</strong></div>'
            . '<div class="line"><span>Discount (' . $e($invoice['discount_rate']) . '%)</span><strong>-' . $money($invoice['discount_amount']) . '</strong></div>'
            . '<div class="line grand"><span>Total payable</span><span>' . $money($invoice['total']) . '</span></div></section>'
            . '</main></body></html>';
    }
}
