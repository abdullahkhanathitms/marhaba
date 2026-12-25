<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class NumberGenerator
{
    public static function nextInvoiceNumber(): string
    {
        return self::generate(
            prefixKey: 'invoice_prefix',
            defaultPrefix: 'INV-',
            counterKey: 'invoice_next_number',
            existsCallback: fn (string $num): bool => Invoice::withTrashed()->where('invoice_number', $num)->exists(),
        );
    }

    public static function nextQuotationNumber(): string
    {
        return self::generate(
            prefixKey: 'quotation_prefix',
            defaultPrefix: 'QTN-',
            counterKey: 'quotation_next_number',
            existsCallback: fn (string $num): bool => Quotation::withTrashed()->where('quotation_number', $num)->exists(),
        );
    }

    public static function nextReceiptNumber(): string
    {
        return self::generate(
            prefixKey: 'receipt_prefix',
            defaultPrefix: 'RCP-',
            counterKey: 'receipt_next_number',
            existsCallback: fn (string $num): bool => Payment::withTrashed()->where('receipt_number', $num)->exists(),
        );
    }

    /**
     * @param  callable(string): bool  $existsCallback
     */
    private static function generate(
        string $prefixKey,
        string $defaultPrefix,
        string $counterKey,
        callable $existsCallback,
    ): string {
        return DB::transaction(function () use ($prefixKey, $defaultPrefix, $counterKey, $existsCallback): string {
            $prefixRow = Setting::query()->where('key', $prefixKey)->lockForUpdate()->first();
            $prefix = $prefixRow ? (string) $prefixRow->value : $defaultPrefix;

            $counterRow = Setting::query()->where('key', $counterKey)->lockForUpdate()->first();
            $counter = $counterRow ? max(1, (int) $counterRow->value) : 1;

            do {
                $candidate = $prefix.str_pad((string) $counter, 4, '0', STR_PAD_LEFT);
                $counter++;
            } while ($existsCallback($candidate));

            Setting::query()->updateOrCreate(
                ['key' => $counterKey],
                ['value' => (string) $counter],
            );

            Setting::flushCache();

            return $candidate;
        });
    }
}
