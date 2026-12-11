<?php

namespace App\Support;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** Sequential invoice numbers: prefix + running number, both set in Admin → Settings → Invoices. */
class Invoices
{
    public static function format(int $number): string
    {
        return setting('invoice_prefix').$number;
    }

    /** Reserves the next number. Call inside the transaction that marks the order paid. */
    public static function next(): string
    {
        return DB::transaction(function () {
            $row = Setting::whereKey('invoice_next_number')->lockForUpdate()->first();
            $number = max(1, (int) ($row?->value ?: Settings::DEFAULTS['invoice_next_number']));
            // Skip any number already used (e.g. the admin moved the counter back).
            while (Order::where('invoice_number', self::format($number))->exists()) {
                $number++;
            }
            Setting::updateOrCreate(['key' => 'invoice_next_number'], ['value' => (string) ($number + 1)]);
            Cache::forget('settings.all');
            app(Settings::class)->forget();

            return self::format($number);
        });
    }
}
