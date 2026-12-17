<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Settings;
use Illuminate\Http\Request;
use App\Mail\Notice;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Throwable;

class SettingController extends Controller
{
    public function edit(Settings $settings)
    {
        return view('admin.settings', [
            's' => $settings->all(),
            'mailReady' => $settings->mailConfigured(),
            'lastInvoice' => \App\Models\Order::whereNotNull('invoice_number')->latest('paid_at')->value('invoice_number'),
        ]);
    }

    public function update(Request $request, Settings $settings)
    {
        $request->mergeIfMissing(['razorpay_mode' => 'test', 'mail_encryption' => 'ssl']
            + collect(['invoice_prefix', 'invoice_next_number', 'wallet_min_inr', 'wallet_max_inr', 'wallet_min_usd', 'wallet_max_usd'])->mapWithKeys(fn ($k) => [$k => $settings->get($k)])->all());
        $data = $request->validate([
            'site_name' => 'required|string|max:100',
            'tagline' => 'nullable|string|max:190',
            'legal_name' => 'nullable|string|max:190',
            'support_email' => 'nullable|email|max:190',
            'support_phone' => 'nullable|string|max:40',
            'whatsapp' => 'nullable|string|max:40',
            'address' => 'nullable|string|max:500',
            'gstin' => 'nullable|string|max:20',
            'jurisdiction' => 'nullable|string|max:120',
            'business_hours' => 'nullable|string|max:120',
            'default_currency' => 'required|in:INR,USD',
            'tax_rate_inr' => 'required|numeric|min:0|max:50',
            'tax_rate_usd' => 'required|numeric|min:0|max:50',
            'tax_label' => 'required|string|max:20',
            'stripe_mode' => 'required|in:test,live',
            'stripe_publishable_key' => 'nullable|string|max:255',
            'stripe_secret_key' => 'nullable|string|max:255',
            'stripe_webhook_secret' => 'nullable|string|max:255',
            'cashfree_mode' => 'required|in:sandbox,production',
            'cashfree_app_id' => 'nullable|string|max:255',
            'cashfree_secret_key' => 'nullable|string|max:255',
            'razorpay_mode' => 'required|in:test,live',
            'razorpay_key_id' => ['nullable', 'string', 'max:64', 'regex:/^rzp_(test|live)_[A-Za-z0-9]+$/'],
            'razorpay_key_secret' => 'nullable|string|max:255',
            'razorpay_webhook_secret' => 'nullable|string|max:255',
            'mail_host' => 'nullable|string|max:190',
            'mail_port' => 'nullable|integer|min:1|max:65535',
            'mail_encryption' => 'required|in:ssl,tls,none',
            'mail_username' => 'nullable|string|max:190',
            'mail_password' => 'nullable|string|max:255',
            'mail_from_address' => 'nullable|email|max:190',
            'mail_from_name' => 'nullable|string|max:120',
            'invoice_prefix' => ['nullable', 'string', 'max:20', 'regex:/^[A-Za-z0-9\-\/]*$/'],
            'invoice_next_number' => 'required|integer|min:1|max:999999999',
            'wallet_min_inr' => 'required|numeric|min:1',
            'wallet_max_inr' => 'required|numeric|gte:wallet_min_inr',
            'wallet_min_usd' => 'required|numeric|min:1',
            'wallet_max_usd' => 'required|numeric|gte:wallet_min_usd',
        ], [
            'invoice_prefix.regex' => 'The invoice prefix may only contain letters, numbers, - and /.',
            'razorpay_key_id.regex' => 'The Razorpay Key ID should start with rzp_test_ or rzp_live_.',
        ]);
        if (! empty($data['razorpay_key_id']) && ! str_starts_with($data['razorpay_key_id'], 'rzp_'.$data['razorpay_mode'].'_')) {
            return back()->withInput()->withErrors(['razorpay_key_id' => 'This is a '.(str_starts_with($data['razorpay_key_id'], 'rzp_live_') ? 'live' : 'test').' key but the mode is set to '.$data['razorpay_mode'].'. Use the matching key pair or change the mode.']);
        }
        $data['stripe_enabled'] = $request->boolean('stripe_enabled') ? '1' : '0';
        $data['cashfree_enabled'] = $request->boolean('cashfree_enabled') ? '1' : '0';
        $data['razorpay_enabled'] = $request->boolean('razorpay_enabled') ? '1' : '0';
        $data['mail_admin_alerts'] = $request->boolean('mail_admin_alerts') ? '1' : '0';
        foreach (['wallet_enabled', 'require_email_verification'] as $toggle) {
            if ($request->has($toggle)) { // the form sends a hidden 0 before each checkbox
                $data[$toggle] = $request->boolean($toggle) ? '1' : '0';
            }
        }
        $data['invoice_prefix'] = (string) ($data['invoice_prefix'] ?? '');
        $data['invoice_next_number'] = (string) $data['invoice_next_number'];
        // Blank secret fields keep the stored value: secrets are never echoed back to the browser.
        foreach (Settings::SECRET as $secret) {
            if (($data[$secret] ?? '') === '') {
                unset($data[$secret]);
            }
        }
        $settings->set($data);

        if ($request->boolean('send_test')) {
            // Use the values just saved, not the ones this request booted with.
            $settings->applyMailConfig();
            Mail::purge();

            return $this->sendTest((string) $request->user()->email, 'smtp_test');
        }

        return back()->with('status', 'Settings saved.');
    }

    public function testMail(Request $request)
    {
        $to = $request->validate(['test_email' => 'required|email|max:190'])['test_email'];

        return $this->sendTest($to, 'test_email');
    }

    /** Sends a short "hello" through the configured mailbox and reports exactly what happened. */
    private function sendTest(string $to, string $errorKey)
    {
        if (config('mail.default') !== 'smtp') {
            return back()->withErrors([$errorKey => 'SMTP is not set up yet: fill in host, username and password in the Email (SMTP) section, then try again.']);
        }
        try {
            Mail::to($to)->send(new Notice(
                subjectLine: 'Hello from '.setting('site_name').' — test email',
                heading: 'Hello! Your email settings work',
                lines: ['This test was sent from the admin console at '.now()->format('d M Y, h:i A').'. Sign-up codes, password-reset codes, payment receipts and enquiry replies are sent the same way.'],
                rows: [
                    'From' => config('mail.from.name').' <'.config('mail.from.address').'>',
                    'Mail server' => config('mail.mailers.smtp.host').':'.config('mail.mailers.smtp.port'),
                ],
            ));
        } catch (Throwable $e) {
            return back()->withErrors([$errorKey => 'Settings saved, but the test email failed: '.Str::limit($e->getMessage(), 300)]);
        }

        return back()->with('status', 'Connected. A hello email was sent to '.$to.' — check the inbox and the spam folder.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()],
        ]);
        $request->user()->update(['password' => $data['password']]);

        return back()->with('status', 'Password changed.');
    }
}
