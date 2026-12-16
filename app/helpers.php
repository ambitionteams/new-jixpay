<?php

use App\Support\Settings;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return app(Settings::class)->get($key, $default);
    }
}

if (! function_exists('money')) {
    function money(float|string|null $amount, string $currency = 'INR'): string
    {
        $amount = (float) $amount;
        if ($currency === 'INR') {
            // Indian digit grouping: 1,49,999
            $whole = (string) (int) floor($amount);
            $last3 = substr($whole, -3);
            $rest = substr($whole, 0, -3);
            $grouped = $rest !== '' ? preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest).','.$last3 : $last3;
            $fraction = round($amount - floor($amount), 2) > 0 ? substr(number_format($amount, 2, '.', ''), -3) : '';

            return '₹'.$grouped.$fraction;
        }

        return '$'.number_format($amount, fmod($amount, 1) > 0 ? 2 : 0);
    }
}

if (! function_exists('current_currency')) {
    function current_currency(): string
    {
        $currency = session('currency', setting('default_currency', 'INR'));

        return in_array($currency, ['INR', 'USD'], true) ? $currency : 'INR';
    }
}

if (! function_exists('admin_path')) {
    /** URL segment of the admin area, configured with ADMIN_PATH. */
    function admin_path(): string
    {
        return config('app.admin_path', 'jxs-control');
    }
}

if (! function_exists('admin_url')) {
    function admin_url(string $path = ''): string
    {
        return url(admin_path().($path !== '' ? '/'.ltrim($path, '/') : ''));
    }
}

if (! function_exists('brand_name')) {
    /** Short brand for the logo lockup: "JixPay Software" → "JixPay" (the tagline line says "Software & Services"). */
    function brand_name(): string
    {
        $name = (string) setting('site_name');

        return trim(preg_replace('/\s+software$/i', '', $name)) ?: $name;
    }
}
