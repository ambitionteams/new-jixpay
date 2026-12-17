<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Throwable;

class Settings
{
    /** Keys stored encrypted at rest. */
    public const SECRET = ['stripe_secret_key', 'stripe_webhook_secret', 'cashfree_secret_key', 'razorpay_key_secret', 'razorpay_webhook_secret', 'mail_password'];

    public const DEFAULTS = [
        'site_name' => 'JixPay Software',
        'tagline' => 'Ready-to-use CRM & HRMS software, web development and SEO services',
        'legal_name' => '',
        'support_email' => '',
        'support_phone' => '',
        'whatsapp' => '',
        'address' => '',
        'gstin' => '',
        'jurisdiction' => '',
        'business_hours' => 'Monday – Saturday, 10:00 AM – 7:00 PM IST',
        'default_currency' => 'INR',
        'tax_rate_inr' => '18',
        'tax_rate_usd' => '0',
        'tax_label' => 'GST',
        'stripe_enabled' => '0',
        'stripe_mode' => 'test',
        'stripe_publishable_key' => '',
        'stripe_secret_key' => '',
        'stripe_webhook_secret' => '',
        'cashfree_enabled' => '0',
        'cashfree_mode' => 'sandbox',
        'cashfree_app_id' => '',
        'cashfree_secret_key' => '',
        'razorpay_enabled' => '0',
        'razorpay_mode' => 'test',
        'razorpay_key_id' => '',
        'razorpay_key_secret' => '',
        'razorpay_webhook_secret' => '',
        'mail_host' => '',
        'mail_port' => '465',
        'mail_encryption' => 'ssl',
        'mail_username' => '',
        'mail_password' => '',
        'mail_from_address' => '',
        'mail_from_name' => '',
        'mail_admin_alerts' => '1',
        'invoice_prefix' => 'JXS-',
        'invoice_next_number' => '1001',
        'wallet_enabled' => '1',
        'require_email_verification' => '1',
        'wallet_min_inr' => '500',
        'wallet_max_inr' => '200000',
        'wallet_min_usd' => '10',
        'wallet_max_usd' => '5000',
    ];

    private ?array $values = null;

    public function all(): array
    {
        if ($this->values !== null) {
            return $this->values;
        }
        try {
            $stored = Cache::rememberForever('settings.all', fn () => Schema::hasTable('settings')
                ? Setting::pluck('value', 'key')->all() : []);
        } catch (Throwable) {
            $stored = [];
        }
        foreach (self::SECRET as $key) {
            if (! empty($stored[$key])) {
                try {
                    $stored[$key] = Crypt::decryptString($stored[$key]);
                } catch (Throwable) {
                    $stored[$key] = '';
                }
            }
        }

        return $this->values = array_merge(self::DEFAULTS, $stored);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->all()[$key] ?? null;

        return ($value === null || $value === '') && $default !== null ? $default : $value;
    }

    public function set(array $values): void
    {
        foreach ($values as $key => $value) {
            $value = (string) ($value ?? '');
            if (in_array($key, self::SECRET, true) && $value !== '') {
                $value = Crypt::encryptString($value);
            }
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('settings.all');
        $this->values = null;
    }

    /**
     * Points Laravel's mailer at the SMTP account saved in Admin → Settings.
     * When none is saved, the .env mail settings stay in force.
     */
    public function applyMailConfig(): void
    {
        config(['app.name' => $this->get('site_name', config('app.name'))]);
        $fromName = $this->get('mail_from_name') ?: $this->get('site_name', config('mail.from.name'));
        // Hosts usually reject mail "from" an address other than the mailbox that logs in, so that is the default.
        $username = (string) $this->get('mail_username');
        $smtpFrom = $this->mailConfigured() && filter_var($username, FILTER_VALIDATE_EMAIL) ? $username : '';
        $fromAddress = $this->get('mail_from_address') ?: $smtpFrom ?: $this->get('support_email') ?: config('mail.from.address');
        config(['mail.from.name' => $fromName, 'mail.from.address' => $fromAddress]);

        if (! $this->mailConfigured()) {
            return;
        }
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.url' => null,
            'mail.mailers.smtp.scheme' => $this->get('mail_encryption') === 'ssl' ? 'smtps' : 'smtp',
            'mail.mailers.smtp.host' => $this->get('mail_host'),
            'mail.mailers.smtp.port' => (int) $this->get('mail_port', 465),
            'mail.mailers.smtp.username' => $this->get('mail_username'),
            'mail.mailers.smtp.password' => $this->get('mail_password'),
            'mail.mailers.smtp.timeout' => 20,
        ]);
    }

    public function forget(): void
    {
        $this->values = null;
    }

    public function mailConfigured(): bool
    {
        return $this->get('mail_host') !== '' && $this->get('mail_username') !== '' && $this->get('mail_password') !== '';
    }
}
