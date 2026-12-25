<?php

namespace App\Services;

use App\Models\Invoice;

class BillingCalculator
{
    public const DEFAULT_ROWS = 25;

    public static function parseWeightMultiplier(?string $weight): float
    {
        if ($weight === null) {
            return 0.0;
        }

        $trimmed = trim($weight);
        if ($trimmed === '') {
            return 0.0;
        }

        if (preg_match('/^\d+(?:\.\d+)?/', $trimmed, $matches) === 1) {
            return max(0.0, (float) $matches[0]);
        }

        return 0.0;
    }

    public static function calculateLineAmount(
        float $unitPrice,
        ?float $quantity,
        ?string $weight,
        float $additionAmount
    ): float {
        $unitPrice = max(0.0, $unitPrice);
        $additionAmount = max(0.0, $additionAmount);

        $multiplier = 0.0;
        if ($quantity !== null && $quantity > 0) {
            $multiplier = $quantity;
        } else {
            $weightValue = self::parseWeightMultiplier($weight);
            if ($weightValue > 0) {
                $multiplier = $weightValue;
            }
        }

        return round(($unitPrice * $multiplier) + $additionAmount, 2);
    }

    /**
     * Normalize up to 25 rows and recompute every line amount on the backend.
     *
     * @param  array<int, array<string, mixed>>  $rawItems
     * @return array{items: array<int, array<string, mixed>>, total: float}
     */
    public static function normalizeItems(array $rawItems, int $maxRows = self::DEFAULT_ROWS): array
    {
        $items = [];
        $total = 0.0;
        $nextRow = 1;

        foreach ($rawItems as $raw) {
            if ($nextRow > $maxRows) {
                break;
            }

            if (! is_array($raw)) {
                continue;
            }

            $description = trim((string) ($raw['description'] ?? ''));
            $menuItemId = isset($raw['menu_item_id']) && is_numeric($raw['menu_item_id'])
                ? (int) $raw['menu_item_id']
                : null;
            $unitPrice = isset($raw['unit_price']) && $raw['unit_price'] !== ''
                ? max(0.0, round((float) $raw['unit_price'], 2))
                : 0.0;
            $quantity = isset($raw['quantity']) && $raw['quantity'] !== ''
                ? max(0.0, round((float) $raw['quantity'], 2))
                : null;
            $weight = isset($raw['weight']) ? trim((string) $raw['weight']) : null;
            $weight = $weight === '' ? null : mb_substr($weight, 0, 60);
            $addition = isset($raw['addition_amount']) && $raw['addition_amount'] !== ''
                ? max(0.0, round((float) $raw['addition_amount'], 2))
                : 0.0;

            $hasContent = $description !== ''
                || $unitPrice > 0
                || ($quantity !== null && $quantity > 0)
                || $weight !== null
                || $addition > 0;

            if (! $hasContent) {
                continue;
            }

            if ($description === '') {
                $description = 'Custom Item';
            }

            $rowNumber = isset($raw['row_number']) && is_numeric($raw['row_number'])
                ? (int) $raw['row_number']
                : $nextRow;

            if ($rowNumber < 1 || $rowNumber > $maxRows || isset($items[$rowNumber])) {
                while (isset($items[$nextRow]) && $nextRow <= $maxRows) {
                    $nextRow++;
                }
                if ($nextRow > $maxRows) {
                    break;
                }
                $rowNumber = $nextRow;
            }

            $lineAmount = self::calculateLineAmount($unitPrice, $quantity, $weight, $addition);
            $total += $lineAmount;

            $items[$rowNumber] = [
                'row_number' => $rowNumber,
                'menu_item_id' => $menuItemId,
                'description' => mb_substr($description, 0, 255),
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'weight' => $weight,
                'addition_amount' => $addition,
                'line_amount' => $lineAmount,
            ];

            $nextRow = max($nextRow, $rowNumber + 1);
        }

        ksort($items);

        return [
            'items' => array_values($items),
            'total' => round($total, 2),
        ];
    }

    /**
     * @return array{total: float, discount: float, subtotal: float}
     */
    public static function calculateDocumentTotals(float $total, float $discount): array
    {
        $total = max(0.0, round($total, 2));
        $discount = min(max(0.0, round($discount, 2)), $total);
        $subtotal = round($total - $discount, 2);

        return [
            'total' => $total,
            'discount' => $discount,
            'subtotal' => $subtotal,
        ];
    }

    public static function syncInvoiceTotals(Invoice $invoice): Invoice
    {
        $total = (float) $invoice->items()->sum('line_amount');
        $totals = self::calculateDocumentTotals($total, (float) $invoice->discount_amount);
        $paid = round((float) $invoice->payments()->sum('amount'), 2);
        $balance = round(max(0.0, $totals['subtotal'] - $paid), 2);

        if ($totals['subtotal'] <= 0 && $paid <= 0) {
            $status = 'paid';
        } elseif ($paid <= 0) {
            $status = 'unpaid';
        } elseif ($paid >= $totals['subtotal']) {
            $status = 'paid';
        } else {
            $status = 'partially_paid';
        }

        $invoice->forceFill([
            'total_amount' => $totals['total'],
            'discount_amount' => $totals['discount'],
            'subtotal_amount' => $totals['subtotal'],
            'paid_amount' => $paid,
            'balance_due' => $balance,
            'payment_status' => $status,
        ])->save();

        return $invoice->refresh();
    }
}
