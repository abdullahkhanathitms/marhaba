<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'business_name' => 'MARHABA FOODS & CATERING',
            'contact_1_name' => 'Ishtiaque Ahmed',
            'contact_1_phone' => '0300-3244556',
            'contact_2_name' => 'Abdullah Shaikh',
            'contact_2_phone' => '0300-0373997',
            'contact_3_name' => 'Hizbullah',
            'contact_3_phone' => '0347-3098599',
            'business_address' => 'Marhaba Foods Unit # 05, Latifabad, Hyderabad',
            'currency_symbol' => 'Rs.',
            'currency_code' => 'PKR',
            'invoice_prefix' => 'INV-',
            'invoice_next_number' => '1',
            'quotation_prefix' => 'QTN-',
            'quotation_next_number' => '1',
            'receipt_prefix' => 'RCP-',
            'receipt_next_number' => '1',
            'signature_left_label' => 'CEO',
            'signature_right_label' => 'HIZBULLAH',
            'invoice_rows' => '25',
            'invoice_footer_note' => 'Thank you for choosing Marhaba Foods & Catering.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function allCached(): array
    {
        return Cache::remember('app_settings_map', 3600, function (): array {
            $stored = static::query()->pluck('value', 'key')->all();

            return array_merge(static::defaults(), array_map(
                fn ($value): string => (string) ($value ?? ''),
                $stored
            ));
        });
    }

    public static function getValue(string $key, string $default = ''): string
    {
        $all = static::allCached();

        return $all[$key] ?? $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => (string) ($value ?? '')]
        );

        Cache::forget('app_settings_map');
    }

    public static function contactsLine(): string
    {
        $settings = static::allCached();
        $parts = [];

        foreach ([1, 2, 3] as $i) {
            $name = trim($settings["contact_{$i}_name"] ?? '');
            $phone = trim($settings["contact_{$i}_phone"] ?? '');

            if ($name !== '' && $phone !== '') {
                $parts[] = "{$name} ({$phone})";
            } elseif ($name !== '') {
                $parts[] = $name;
            } elseif ($phone !== '') {
                $parts[] = $phone;
            }
        }

        return implode(', ', $parts);
    }

    public static function formatMoney(float|int|string|null $amount): string
    {
        $symbol = static::getValue('currency_symbol', 'Rs.');
        $value = (float) ($amount ?? 0);

        return trim($symbol).' '.number_format($value, 2);
    }

    public static function flushCache(): void
    {
        Cache::forget('app_settings_map');
    }
}
