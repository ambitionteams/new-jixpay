<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Plan;
use App\Models\User;
use App\Support\Settings;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function customer(): User
    {
        $user = User::create(['name' => 'Asha Verma', 'email' => 'asha@example.com', 'phone' => '9876543210', 'password' => 'Password123']);
        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }

    /** Registers, reads the 6-digit code from the email and enters it. */
    private function registerAndVerify(array $data)
    {
        \Illuminate\Support\Facades\Mail::fake();
        $this->post('/register', $data)->assertRedirect('/verify-email');
        $this->assertGuest();

        return $this->post('/verify-email', ['code' => $this->lastCode($data['email'])]);
    }

    private function lastCode(string $email): string
    {
        $code = null;
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\Notice::class, function ($m) use (&$code, $email) {
            if ($m->hasTo($email) && $m->code) {
                $code = $m->code;
            }

            return true;
        });
        $this->assertNotNull($code, 'No code email was sent to '.$email);

        return $code;
    }

    private function admin(): User
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'AdminPassword123']);
        $admin->is_admin = true;
        $admin->email_verified_at = now();
        $admin->save();

        return $admin;
    }

    private function billing(array $overrides = []): array
    {
        return array_merge([
            'currency' => 'INR', 'name' => 'Asha Verma', 'email' => 'asha@example.com', 'phone' => '9876543210',
            'company' => 'Verma Traders', 'gstin' => '', 'address' => '12 MG Road', 'city' => 'Pune', 'state' => 'Maharashtra',
            'postal_code' => '411001', 'country' => 'IN', 'terms' => '1',
        ], $overrides);
    }

    /** Cart → checkout, leaving the order unpaid (payment methods are switched off just for the checkout step). */
    private function placeOrder(User $user, string $slug = 'crm-growth', array $overrides = [], string $cycle = 'monthly'): Order
    {
        $keys = ['wallet_enabled', 'razorpay_enabled', 'cashfree_enabled', 'stripe_enabled'];
        $saved = collect($keys)->mapWithKeys(fn ($k) => [$k => setting($k)])->all();
        app(Settings::class)->set(array_fill_keys($keys, '0'));
        $this->actingAs($user)->get('/cart/add/'.$slug.'?cycle='.$cycle)->assertRedirect('/cart');
        $this->actingAs($user)->post('/checkout', $this->billing($overrides))->assertRedirect();
        app(Settings::class)->set($saved);

        return Order::latest('id')->firstOrFail();
    }

    public function test_every_public_page_renders(): void
    {
        foreach (['/', '/solutions', '/products/crm', '/products/hrms', '/services/web-development', '/services/seo', '/pricing', '/about', '/contact', '/legal',
            '/privacy-policy', '/terms-and-conditions', '/refund-policy', '/cancellation-policy', '/shipping-and-delivery-policy', '/pricing-policy',
            '/cookie-policy', '/disclaimer', '/login', '/register', '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/products/seo')->assertNotFound();
        $this->get('/pricing')->assertSee('CRM Growth')->assertSee('₹3,999');
    }

    public function test_currency_switch_changes_displayed_prices(): void
    {
        $this->post('/currency', ['currency' => 'USD'])->assertRedirect();
        $this->get('/products/crm')->assertSee('$49')->assertDontSee('₹3,999');
    }

    public function test_customer_can_register(): void
    {
        $this->registerAndVerify([
            'name' => 'New Buyer', 'email' => 'buyer@example.com', 'phone' => '9000000000',
            'password' => 'Secret1234', 'password_confirmation' => 'Secret1234', 'terms' => '1',
        ])->assertRedirect('/dashboard');
        $this->assertNotNull(User::where('email', 'buyer@example.com')->first()->email_verified_at);
        $this->assertAuthenticated();
    }

    public function test_checkout_uses_server_prices_and_adds_tax(): void
    {
        $order = $this->placeOrder($this->customer(), 'crm-growth', ['price' => 1, 'total' => 1, 'subtotal' => 1], 'yearly');

        $this->assertSame('39990.00', $order->subtotal);
        $this->assertSame('7198.20', $order->tax);
        $this->assertSame('47188.20', $order->total);
        $this->assertSame('pending', $order->status);
        $this->assertMatchesRegularExpression('/^JX\d{7}$/', $order->number);
    }

    public function test_cart_only_uses_cycles_the_plan_offers(): void
    {
        $order = $this->placeOrder($this->customer(), 'website-starter', [], 'monthly');
        $this->assertSame('one_time', $order->cycle);
        $this->assertNull($order->fresh()->service_ends_at);
    }

    public function test_checkout_requires_login_and_terms(): void
    {
        $this->get('/cart/add/crm-growth')->assertRedirect('/cart');
        $this->get('/cart')->assertOk()->assertSee('CRM Growth')->assertSee('Sign in &amp; checkout', false);
        $this->get('/checkout')->assertRedirect('/login');
        $customer = $this->customer();
        $this->actingAs($customer)->get('/checkout')->assertOk()->assertSee('CRM Growth');
        $this->actingAs($customer)->post('/checkout', $this->billing(['terms' => null]))->assertSessionHasErrors('terms');
    }

    public function test_customers_cannot_see_each_others_orders(): void
    {
        $order = $this->placeOrder($this->customer());
        $other = User::create(['name' => 'Other', 'email' => 'other@example.com', 'password' => 'Password123']);
        $this->actingAs($other)->get('/orders/'.$order->number)->assertNotFound();
        $this->actingAs($other)->get('/orders/'.$order->number.'/invoice')->assertNotFound();
    }

    public function test_stripe_webhook_requires_valid_signature_and_matching_amount(): void
    {
        app(Settings::class)->set(['stripe_webhook_secret' => 'whsec_test']);
        $order = $this->placeOrder($this->customer());
        $send = function (int $amount, string $secret) use ($order) {
            $payload = json_encode(['type' => 'checkout.session.completed', 'data' => ['object' => [
                'id' => 'cs_test_1', 'client_reference_id' => $order->number, 'payment_status' => 'paid',
                'amount_total' => $amount, 'currency' => 'inr', 'payment_intent' => 'pi_123',
            ]]]);
            $t = time();
            $sig = 't='.$t.',v1='.hash_hmac('sha256', $t.'.'.$payload, $secret);

            return $this->call('POST', '/webhooks/stripe', [], [], [], ['HTTP_STRIPE_SIGNATURE' => $sig, 'CONTENT_TYPE' => 'application/json'], $payload);
        };

        $send(471882, 'wrong')->assertStatus(400);
        $send(100, 'whsec_test')->assertOk();
        $this->assertSame('pending', $order->fresh()->status);
        $send(471882, 'whsec_test')->assertOk();
        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame('pi_123', $order->fresh()->gateway_payment_id);
        $this->assertNotNull($order->fresh()->service_ends_at);
    }

    public function test_cashfree_webhook_requires_valid_signature(): void
    {
        app(Settings::class)->set(['cashfree_secret_key' => 'cf_secret']);
        $order = $this->placeOrder($this->customer());
        $order->update(['gateway' => 'cashfree', 'gateway_order_id' => $order->number.'-abc123']);
        $payload = json_encode(['type' => 'PAYMENT_SUCCESS_WEBHOOK', 'data' => [
            'order' => ['order_id' => $order->number.'-abc123', 'order_amount' => 4718.82, 'order_currency' => 'INR'],
            'payment' => ['cf_payment_id' => 998877, 'payment_status' => 'SUCCESS'],
        ]]);
        $ts = (string) (time() * 1000);
        $headers = fn ($secret) => ['HTTP_X_WEBHOOK_TIMESTAMP' => $ts, 'HTTP_X_WEBHOOK_SIGNATURE' => base64_encode(hash_hmac('sha256', $ts.$payload, $secret, true)), 'CONTENT_TYPE' => 'application/json'];

        $this->call('POST', '/webhooks/cashfree', [], [], [], $headers('bad'), $payload)->assertStatus(400);
        $this->assertSame('pending', $order->fresh()->status);
        $this->call('POST', '/webhooks/cashfree', [], [], [], $headers('cf_secret'), $payload)->assertOk();
        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame('998877', $order->fresh()->gateway_payment_id);
    }

    public function test_stripe_checkout_redirect_and_return_verification(): void
    {
        app(Settings::class)->set(['stripe_enabled' => '1', 'stripe_secret_key' => 'sk_test_x']);
        $user = $this->customer();
        $order = $this->placeOrder($user);
        Http::fake([
            'api.stripe.com/v1/checkout/sessions' => Http::response(['id' => 'cs_test_9', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_9']),
            'api.stripe.com/v1/checkout/sessions/cs_test_9' => Http::response(['id' => 'cs_test_9', 'client_reference_id' => $order->number, 'payment_status' => 'paid', 'amount_total' => 471882, 'currency' => 'inr', 'payment_intent' => 'pi_9']),
        ]);

        $this->actingAs($user)->post('/orders/'.$order->number.'/pay', ['gateway' => 'stripe'])->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_9');
        $this->actingAs($user)->get('/payments/stripe/return?order='.$order->number.'&session_id=cs_test_9')->assertRedirect('/orders/'.$order->number);
        $this->assertSame('paid', $order->fresh()->status);
        $this->actingAs($user)->get('/orders/'.$order->number.'/invoice')->assertOk()->assertSee('Tax Invoice');
    }

    public function test_cashfree_checkout_creates_gateway_order(): void
    {
        app(Settings::class)->set(['cashfree_enabled' => '1', 'cashfree_app_id' => 'app', 'cashfree_secret_key' => 'secret']);
        $user = $this->customer();
        $order = $this->placeOrder($user);
        Http::fake(['sandbox.cashfree.com/pg/orders' => Http::response(['payment_session_id' => 'session_abc', 'cf_order_id' => 1])]);

        $this->actingAs($user)->post('/orders/'.$order->number.'/pay', ['gateway' => 'cashfree'])->assertOk()->assertSee('session_abc');
        $this->assertStringStartsWith($order->number.'-', $order->fresh()->gateway_order_id);
        Http::assertSent(fn ($r) => $r['order_amount'] == 4718.82 && $r['order_currency'] === 'INR' && $r->hasHeader('x-api-version', '2023-08-01'));
    }

    private function enableRazorpay(): void
    {
        app(Settings::class)->set(['razorpay_enabled' => '1', 'razorpay_mode' => 'test', 'razorpay_key_id' => 'rzp_test_abc123',
            'razorpay_key_secret' => 'rzp_secret', 'razorpay_webhook_secret' => 'rzp_hook']);
    }

    public function test_razorpay_checkout_verifies_signature_and_amount_before_marking_paid(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $this->enableRazorpay();
        $user = $this->customer();
        $order = $this->placeOrder($user);
        $this->actingAs($user)->get('/orders/'.$order->number)->assertSee('Razorpay');

        Http::fake([
            'api.razorpay.com/v1/orders' => Http::response(['id' => 'order_RZP1', 'amount' => 471882, 'currency' => 'INR', 'status' => 'created']),
            'api.razorpay.com/v1/payments/pay_OK' => Http::response(['id' => 'pay_OK', 'order_id' => 'order_RZP1', 'amount' => 471882, 'currency' => 'INR', 'status' => 'captured']),
            'api.razorpay.com/v1/payments/pay_LOW' => Http::response(['id' => 'pay_LOW', 'order_id' => 'order_RZP1', 'amount' => 100, 'currency' => 'INR', 'status' => 'captured']),
        ]);
        $this->actingAs($user)->post('/orders/'.$order->number.'/pay', ['gateway' => 'razorpay'])
            ->assertOk()->assertSee('order_RZP1')->assertSee('rzp_test_abc123')->assertSee('checkout.razorpay.com', false);
        Http::assertSent(fn ($r) => str_ends_with($r->url(), '/v1/orders') && $r['amount'] === 471882 && $r['currency'] === 'INR' && $r['receipt'] === $order->number);
        $this->assertSame('order_RZP1', $order->fresh()->gateway_order_id);

        $sign = fn ($pay, $secret = 'rzp_secret') => hash_hmac('sha256', 'order_RZP1|'.$pay, $secret);
        $verify = fn ($pay, $sig) => $this->actingAs($user)->post('/payments/razorpay/verify', ['razorpay_order_id' => 'order_RZP1', 'razorpay_payment_id' => $pay, 'razorpay_signature' => $sig]);

        $verify('pay_OK', $sign('pay_OK', 'wrong'))->assertRedirect('/orders/'.$order->number);
        $this->assertSame('pending', $order->fresh()->status);
        $verify('pay_LOW', $sign('pay_LOW'))->assertRedirect();
        $this->assertSame('pending', $order->fresh()->status);
        $verify('pay_OK', $sign('pay_OK'))->assertRedirect('/orders/'.$order->number);
        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame('razorpay', $order->fresh()->gateway);
        $this->assertSame('pay_OK', $order->fresh()->gateway_payment_id);

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\Notice::class, fn ($m) => $m->hasTo('asha@example.com') && str_contains($m->subjectLine, (string) $order->fresh()->invoice_number));
    }

    public function test_razorpay_webhook_requires_valid_signature_and_matching_amount(): void
    {
        $this->enableRazorpay();
        $order = $this->placeOrder($this->customer());
        $order->update(['gateway' => 'razorpay', 'gateway_order_id' => 'order_RZP2']);
        $payload = fn ($amount) => json_encode(['event' => 'payment.captured', 'payload' => ['payment' => ['entity' => [
            'id' => 'pay_HOOK', 'order_id' => 'order_RZP2', 'amount' => $amount, 'currency' => 'INR', 'status' => 'captured',
        ]]]]);
        $send = fn ($body, $secret) => $this->call('POST', '/webhooks/razorpay', [], [], [], ['HTTP_X_RAZORPAY_SIGNATURE' => hash_hmac('sha256', $body, $secret), 'CONTENT_TYPE' => 'application/json'], $body);

        $send($payload(471882), 'bad')->assertStatus(400);
        $send($payload(500), 'rzp_hook')->assertOk();
        $this->assertSame('pending', $order->fresh()->status);
        $send($payload(471882), 'rzp_hook')->assertOk();
        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame('pay_HOOK', $order->fresh()->gateway_payment_id);
    }

    public function test_admin_sets_razorpay_and_smtp_from_settings(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $admin = $this->admin();
        $form = ['site_name' => 'JixPay Software', 'default_currency' => 'INR', 'tax_rate_inr' => 18, 'tax_rate_usd' => 0, 'tax_label' => 'GST',
            'stripe_mode' => 'test', 'cashfree_mode' => 'sandbox', 'support_email' => 'support@jixpay.example',
            'mail_host' => 'mail.jixpay.example', 'mail_port' => 465, 'mail_encryption' => 'ssl', 'mail_username' => 'support@jixpay.example',
            'mail_password' => 'MailPass#1', 'mail_from_address' => 'support@jixpay.example', 'mail_from_name' => 'JixPay Support'];

        // A live key with the mode left on test is refused.
        $this->actingAs($admin)->put(admin_url('settings'), $form + ['razorpay_enabled' => '1', 'razorpay_mode' => 'test', 'razorpay_key_id' => 'rzp_live_XYZ'])
            ->assertSessionHasErrors('razorpay_key_id');
        $this->actingAs($admin)->put(admin_url('settings'), $form + ['razorpay_enabled' => '1', 'razorpay_mode' => 'live', 'razorpay_key_id' => 'rzp_live_XYZ', 'razorpay_key_secret' => 'live_secret'])
            ->assertSessionHasNoErrors();
        $this->assertSame('live', setting('razorpay_mode'));
        $this->assertNotSame('live_secret', \App\Models\Setting::find('razorpay_key_secret')->value);
        $this->assertNotSame('MailPass#1', \App\Models\Setting::find('mail_password')->value);
        $this->actingAs($admin)->get(admin_url('settings'))->assertSee('Connected to mail.jixpay.example')->assertDontSee('MailPass#1')->assertDontSee('live_secret');
        $this->actingAs($admin)->get(admin_url())->assertSee('Razorpay');

        app(Settings::class)->applyMailConfig();
        $this->assertSame('smtp', config('mail.default'));
        $this->assertSame('smtps', config('mail.mailers.smtp.scheme'));
        $this->assertSame('mail.jixpay.example', config('mail.mailers.smtp.host'));
        $this->assertSame('MailPass#1', config('mail.mailers.smtp.password'));
        $this->assertSame('support@jixpay.example', config('mail.from.address'));
        $this->assertSame('JixPay Support', config('mail.from.name'));

        $this->actingAs($admin)->post(admin_url('settings/test-mail'), ['test_email' => 'owner@example.com'])->assertSessionHas('status');
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\Notice::class, fn ($m) => $m->hasTo('owner@example.com'));
    }

    public function test_emails_go_out_for_signup_enquiry_and_password_reset(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        app(Settings::class)->set(['support_email' => 'support@jixpay.example']);

        $this->registerAndVerify(['account_type' => 'personal', 'name' => 'Neha', 'email' => 'neha@example.com', 'phone' => '9833333333',
            'password' => 'Secret1234', 'password_confirmation' => 'Secret1234', 'terms' => '1'])->assertRedirect('/dashboard');
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\Notice::class, fn ($m) => $m->hasTo('neha@example.com') && str_starts_with($m->subjectLine, 'Welcome'));
        $this->post('/logout');

        $this->post('/contact', ['name' => 'Ravi', 'email' => 'ravi@example.com', 'interest' => 'SEO Services', 'message' => 'Need SEO help.', 'consent' => '1']);
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\Notice::class, fn ($m) => $m->hasTo('support@jixpay.example') && $m->hasReplyTo('ravi@example.com'));
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\Notice::class, fn ($m) => $m->hasTo('ravi@example.com'));

        $this->post('/forgot-password', ['email' => 'neha@example.com'])->assertRedirect('/reset-password');
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\Notice::class, fn ($m) => $m->hasTo('neha@example.com') && str_contains($m->subjectLine, 'password reset code') && strlen((string) $m->code) === 6);
        $html = (new \App\Mail\Notice('Subject', 'Heading', ['Line'], ['Order' => 'JX1'], 'Open', 'https://example.com'))->render();
        $this->assertStringContainsString('JixPay Software', $html);
    }

    public function test_admin_area_is_restricted(): void
    {
        $this->get('/admin')->assertNotFound();
        $this->get('/admin/login')->assertNotFound();
        $this->get(admin_url())->assertRedirect(admin_url('login'));
        $this->get(admin_url('login'))->assertOk()->assertSee('Administrator sign in');
        $this->actingAs($this->customer())->get(admin_url())->assertForbidden();
        $this->get('/robots.txt')->assertDontSee(admin_path());
    }

    public function test_admin_signs_in_on_admin_url_and_customers_cannot(): void
    {
        $this->admin();
        $this->post(admin_url('login'), ['email' => 'admin@example.com', 'password' => 'AdminPassword123'])->assertRedirect(admin_url());
        $this->post('/logout')->assertRedirect(admin_url('login'));

        $this->customer();
        $this->post(admin_url('login'), ['email' => 'asha@example.com', 'password' => 'Password123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_forgot_password_sends_code_and_resets_password(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $this->customer();
        $this->get('/login')->assertSee('Forgot password?');
        $this->get('/forgot-password')->assertOk();
        $this->get('/reset-password')->assertRedirect('/forgot-password');

        // Unknown emails get the same screen, so accounts cannot be probed, and no code works for them.
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertRedirect('/reset-password');
        $this->get('/reset-password')->assertOk()->assertSee('6-digit code');
        $this->post('/reset-password', ['code' => '123456', 'password' => 'NewPass2026', 'password_confirmation' => 'NewPass2026'])->assertSessionHasErrors('code');

        $this->post('/forgot-password', ['email' => 'asha@example.com'])->assertRedirect('/reset-password');
        $code = $this->lastCode('asha@example.com');
        $this->post('/reset-password', ['code' => '000000', 'password' => 'NewPass2026', 'password_confirmation' => 'NewPass2026'])->assertSessionHasErrors('code');
        $this->post('/reset-password', ['code' => $code, 'password' => 'NewPass2026', 'password_confirmation' => 'NewPass2026'])->assertRedirect('/login');
        $this->post('/login', ['email' => 'asha@example.com', 'password' => 'NewPass2026'])->assertRedirect('/dashboard');
        $this->post('/logout');

        // A used code cannot be replayed.
        $this->travel(2)->minutes();
        $this->post('/forgot-password', ['email' => 'asha@example.com'])->assertRedirect('/reset-password');
        $this->post('/reset-password', ['code' => $code, 'password' => 'Again2026x', 'password_confirmation' => 'Again2026x'])->assertSessionHasErrors('code');
    }

    public function test_admin_can_save_smtp_and_get_a_hello_email(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $admin = $this->admin();
        $form = ['site_name' => 'JixPay Software', 'default_currency' => 'INR', 'tax_rate_inr' => 18, 'tax_rate_usd' => 0, 'tax_label' => 'GST',
            'stripe_mode' => 'test', 'cashfree_mode' => 'sandbox', 'razorpay_mode' => 'test',
            'mail_host' => 'mail.jixpay.example', 'mail_port' => 465, 'mail_encryption' => 'ssl', 'mail_username' => 'support@jixpay.example', 'mail_password' => 'MailPass#1'];

        $this->actingAs($admin)->put(admin_url('settings'), $form + ['send_test' => '1'])->assertSessionHas('status');
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\Notice::class, fn ($m) => $m->hasTo('admin@example.com') && str_starts_with($m->subjectLine, 'Hello'));
        // With no "From" address saved, mail goes out from the SMTP mailbox itself.
        $this->assertSame('support@jixpay.example', config('mail.from.address'));
    }

    public function test_business_registration_requires_company_and_valid_gstin(): void
    {
        $base = ['name' => 'Raj Kumar', 'email' => 'raj@biz.example', 'phone' => '9811111111', 'password' => 'Secret1234', 'password_confirmation' => 'Secret1234', 'terms' => '1'];
        $this->post('/register', $base + ['account_type' => 'business', 'company' => ''])->assertSessionHasErrors('company');
        $this->post('/register', $base + ['account_type' => 'business', 'company' => 'Raj Traders', 'gstin' => ''])->assertSessionHasErrors('gstin'); // GSTIN is mandatory for business
        $this->post('/register', $base + ['account_type' => 'business', 'company' => 'Raj Traders', 'gstin' => 'BADGST'])->assertSessionHasErrors('gstin');
        $this->registerAndVerify($base + ['account_type' => 'business', 'company' => 'Raj Traders', 'gstin' => '27aapfu0939f1zv'])->assertRedirect('/dashboard');
        $user = User::where('email', 'raj@biz.example')->first();
        $this->assertSame('business', $user->account_type);
        $this->assertSame('27AAPFU0939F1ZV', $user->gstin);
        $this->get('/checkout/crm-growth')->assertRedirect('/cart');
        $this->get('/checkout')->assertSee('27AAPFU0939F1ZV');
    }

    public function test_personal_registration_ignores_business_fields(): void
    {
        $this->registerAndVerify(['account_type' => 'personal', 'name' => 'Meena', 'email' => 'meena@example.com', 'phone' => '9822222222',
            'company' => 'Ignored', 'gstin' => '', 'password' => 'Secret1234', 'password_confirmation' => 'Secret1234', 'terms' => '1'])->assertRedirect('/dashboard');
        $user = User::where('email', 'meena@example.com')->first();
        $this->assertSame('personal', $user->account_type);
        $this->assertNull($user->company);
    }

    public function test_orders_export_as_csv(): void
    {
        $admin = $this->admin();
        $order = $this->placeOrder($this->customer());
        $csv = $this->actingAs($admin)->get(admin_url('export/orders'))->assertOk()->streamedContent();
        $this->assertStringContainsString($order->number, $csv);
        $this->assertStringContainsString('Verma Traders', $csv);
    }

    public function test_admin_pages_render_and_prices_can_be_changed(): void
    {
        $admin = $this->admin();
        $order = $this->placeOrder($this->customer());
        Enquiry::create(['name' => 'Lead', 'email' => 'lead@example.com', 'message' => 'Please call me back']);
        $plan = Plan::where('slug', 'crm-growth')->first();

        foreach (['', 'plans', 'plans/create', 'plans/'.$plan->id.'/edit', 'categories', 'categories/create', 'export/orders', 'export/customers', 'export/enquiries',
            'orders', 'orders/'.$order->number, 'users', 'users/'.$order->user_id, 'users/'.$order->user_id.'/edit', 'users/create', 'enquiries',
            'enquiries/1', 'pages', 'pages/1/edit', 'settings'] as $url) {
            $this->actingAs($admin)->get(admin_url($url))->assertOk();
        }

        $this->actingAs($admin)->put(admin_url('plans/'.$plan->id), [
            'category_id' => $plan->category_id, 'name' => 'CRM Growth', 'slug' => 'crm-growth', 'billing' => 'subscription',
            'price_inr' => 4499, 'price_usd' => 55, 'yearly_price_inr' => 44990, 'yearly_price_usd' => 550,
            'features_text' => "Up to 10 users\nPriority support", 'is_active' => '1',
        ])->assertRedirect(admin_url('plans'));
        $this->get('/products/crm')->assertSee('₹4,499');
        $this->assertSame(['Up to 10 users', 'Priority support'], $plan->fresh()->features);

        $this->actingAs($admin)->put(admin_url('orders/'.$order->number), ['status' => 'paid', 'gateway_payment_id' => 'UTR123'])->assertRedirect();
        $this->assertSame('paid', $order->fresh()->status);
    }

    public function test_gateway_secrets_are_encrypted_and_kept_when_left_blank(): void
    {
        $admin = $this->admin();
        $form = ['site_name' => 'JixPay Software', 'default_currency' => 'INR', 'tax_rate_inr' => 18, 'tax_rate_usd' => 0, 'tax_label' => 'GST',
            'stripe_mode' => 'test', 'cashfree_mode' => 'sandbox', 'legal_name' => 'JixPay Technologies Pvt Ltd'];
        $this->actingAs($admin)->put(admin_url('settings'), $form + ['stripe_secret_key' => 'sk_test_secret'])->assertRedirect();
        $this->assertNotSame('sk_test_secret', \App\Models\Setting::find('stripe_secret_key')->value);
        $this->actingAs($admin)->put(admin_url('settings'), $form + ['stripe_secret_key' => ''])->assertRedirect();
        $this->assertSame('sk_test_secret', app(Settings::class)->get('stripe_secret_key'));
        $this->get('/privacy-policy')->assertSee('JixPay Technologies Pvt Ltd');
    }

    public function test_contact_form_stores_enquiry_and_ignores_bots(): void
    {
        $data = ['name' => 'Ravi', 'email' => 'ravi@example.com', 'interest' => 'SEO Services', 'message' => 'I need SEO for my clinic website.', 'consent' => '1'];
        $this->post('/contact', $data)->assertSessionHas('status');
        $this->post('/contact', $data + ['website' => 'http://spam.example'])->assertSessionHas('status');
        $this->assertSame(1, Enquiry::count());
    }

    public function test_unverified_user_must_enter_email_code_before_login(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $user = User::create(['name' => 'Ravi', 'email' => 'ravi@example.com', 'phone' => '9811111111', 'password' => 'Password123']);
        $this->post('/login', ['email' => 'ravi@example.com', 'password' => 'Password123'])->assertRedirect('/verify-email');
        $this->assertGuest();
        $this->get('/verify-email')->assertOk()->assertSee('Verify your email');
        $this->post('/verify-email', ['code' => '000000'])->assertSessionHasErrors('code');
        $this->post('/verify-email', ['code' => $this->lastCode('ravi@example.com')])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_two_factor_login_needs_emailed_code(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $user = $this->customer();
        $user->forceFill(['two_factor_enabled' => true])->save();
        $this->post('/login', ['email' => 'asha@example.com', 'password' => 'Password123'])->assertRedirect('/two-factor');
        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect('/login');
        $code = $this->lastCode('asha@example.com');
        for ($i = 0; $i < 5; $i++) {
            $this->post('/two-factor', ['code' => '111111']);
        }
        $this->post('/two-factor', ['code' => $code])->assertSessionHasErrors('code'); // locked after 5 wrong tries
        $this->travel(2)->minutes();
        $this->post('/two-factor/resend')->assertSessionHas('status');
        $this->post('/two-factor', ['code' => $this->lastCode('asha@example.com')])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_checkout_billing_details_are_optional(): void
    {
        $user = $this->customer();
        app(Settings::class)->set(['wallet_enabled' => '0']);
        $this->actingAs($user)->get('/cart/add/crm-growth')->assertRedirect('/cart');
        $this->actingAs($user)->post('/checkout', ['currency' => 'INR', 'terms' => '1'])->assertRedirect();
        $order = Order::latest('id')->firstOrFail();
        $this->assertSame('Asha Verma', $order->billing['name']);
        $this->assertSame('asha@example.com', $order->billing['email']);
        $this->assertArrayNotHasKey('address', $order->billing);
    }

    public function test_wallet_recharge_then_purchase_without_gst_and_invoice_numbers_follow_settings(): void
    {
        app(Settings::class)->set(['wallet_enabled' => '1', 'invoice_prefix' => 'TST/', 'invoice_next_number' => '501']);
        $user = $this->customer();

        // Recharge ₹50,000 → GST is charged on the recharge invoice.
        $this->actingAs($user)->post('/wallet/recharge', ['currency' => 'INR', 'amount' => 50000])->assertRedirect();
        $topup = Order::where('kind', 'wallet_topup')->latest('id')->firstOrFail();
        $this->assertSame('9000.00', $topup->tax);
        $topup->markPaid('razorpay', 'pay_test_1');
        $this->assertSame('TST/501', $topup->fresh()->invoice_number);
        $this->assertSame('50000.00', $user->fresh()->wallet_inr);

        // Buy a plan from the wallet → no GST, wallet debited by the plan price only.
        $this->actingAs($user)->get('/cart/add/crm-growth?cycle=yearly');
        $this->actingAs($user)->post('/checkout', ['currency' => 'INR', 'payment_method' => 'wallet', 'terms' => '1'])->assertRedirect()->assertSessionHasNoErrors();
        $order = Order::where('kind', 'plan')->latest('id')->firstOrFail();
        $this->assertSame('paid', $order->status);
        $this->assertSame('0.00', $order->tax);
        $this->assertSame('39990.00', $order->total);
        $this->assertSame('TST/502', $order->invoice_number);
        $this->assertSame('10010.00', $user->fresh()->wallet_inr);
        $this->actingAs($user)->get('/orders/'.$order->number.'/invoice')->assertOk()->assertSee('TST/502');
        $this->actingAs($user)->get('/invoices')->assertOk()->assertSee('TST/501')->assertSee('TST/502');
    }

    public function test_client_portal_pages_render_with_sidebar(): void
    {
        $user = $this->customer();
        $order = $this->placeOrder($user, 'crm-growth', [], 'yearly');
        $order->markPaid('razorpay', 'pay_x');
        foreach (['/dashboard', '/services', '/orders', '/orders?status=paid', '/invoices', '/wallet', '/profile', '/settings', '/support', '/orders/'.$order->number] as $url) {
            $this->actingAs($user)->get($url)->assertOk()->assertSee('Client portal')->assertSee('Settings &amp; security', false);
        }
        $this->actingAs($user)->get('/services')->assertSee('CRM Growth')->assertSee('Renew');
        $this->actingAs($user)->get('/dashboard')->assertSee($order->invoice_number);
    }

    public function test_customer_turns_on_two_factor_and_changes_password_in_settings(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $user = $this->customer();
        $this->actingAs($user)->put('/settings/two-factor', ['enable' => '1', 'current_password' => 'wrong'])->assertSessionHasErrors('current_password');
        $this->actingAs($user)->put('/settings/two-factor', ['enable' => '1', 'current_password' => 'Password123'])->assertRedirect('/settings#security');
        $this->assertTrue($user->fresh()->two_factor_enabled);
        $this->actingAs($user)->put('/settings/password', ['current_password' => 'Password123', 'password' => 'NewSecret2027', 'password_confirmation' => 'NewSecret2027'])->assertRedirect('/settings#security');
        $this->post('/logout');
        $this->post('/login', ['email' => 'asha@example.com', 'password' => 'NewSecret2027'])->assertRedirect('/two-factor');
    }

    public function test_admin_edits_user_email_and_security_flags(): void
    {
        $admin = $this->admin();
        $user = $this->customer();
        $this->actingAs($admin)->put(admin_url('users/'.$user->id), [
            'name' => 'Asha V', 'email' => 'asha.new@example.com', 'account_type' => 'personal',
            'is_active' => '1', 'two_factor_enabled' => '1', 'email_verified' => '1',
        ])->assertRedirect(admin_url('users/'.$user->id));
        $user->refresh();
        $this->assertSame('asha.new@example.com', $user->email);
        $this->assertTrue($user->two_factor_enabled);
        $this->assertNotNull($user->email_verified_at);
        $this->actingAs($admin)->get(admin_url('users/'.$user->id))->assertSee('asha.new@example.com');
    }

    public function test_invoice_management_plans_are_listed(): void
    {
        $this->get('/products/invoice-management')->assertOk()->assertSee('Invoice Starter')->assertSee('Custom Invoicing Software');
        $this->get('/refund-policy')->assertSee('Wallet balance');
    }
}
