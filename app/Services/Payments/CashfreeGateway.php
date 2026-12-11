<?php

namespace App\Services\Payments;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Cashfree Payment Gateway (PG API version 2023-08-01) with the hosted JS checkout.
 */
class CashfreeGateway
{
    private const VERSION = '2023-08-01';

    public function enabled(): bool
    {
        return setting('cashfree_enabled') === '1' && setting('cashfree_app_id') !== '' && setting('cashfree_secret_key') !== '';
    }

    public function mode(): string
    {
        return setting('cashfree_mode') === 'production' ? 'production' : 'sandbox';
    }

    private function client()
    {
        $base = $this->mode() === 'production' ? 'https://api.cashfree.com/pg' : 'https://sandbox.cashfree.com/pg';

        return Http::baseUrl($base)->acceptJson()->withHeaders([
            'x-client-id' => setting('cashfree_app_id'),
            'x-client-secret' => setting('cashfree_secret_key'),
            'x-api-version' => self::VERSION,
        ]);
    }

    /** Creates a gateway order and returns its payment_session_id. */
    public function createOrder(Order $order): array
    {
        $billing = $order->billing;
        // A fresh gateway id per attempt: Cashfree rejects re-use of an order_id.
        $gatewayOrderId = $order->number.'-'.Str::lower(Str::random(6));
        $phone = substr(preg_replace('/\D/', '', $billing['phone'] ?? ''), -10);

        $response = $this->client()->post('/orders', [
            'order_id' => $gatewayOrderId,
            'order_amount' => round((float) $order->total, 2),
            'order_currency' => $order->currency,
            'order_note' => $order->item_name.' ('.$order->cycleLabel().')',
            'customer_details' => [
                'customer_id' => 'cust_'.$order->user_id,
                'customer_name' => $billing['name'] ?? '',
                'customer_email' => $billing['email'] ?? '',
                'customer_phone' => $phone,
            ],
            'order_meta' => [
                'return_url' => url('/payments/cashfree/return').'?order_id={order_id}',
                'notify_url' => url('/webhooks/cashfree'),
            ],
        ]);

        if (! $response->successful() || ! $response->json('payment_session_id')) {
            throw new RuntimeException('Cashfree: '.($response->json('message') ?? 'unable to start checkout'));
        }

        return ['id' => $gatewayOrderId, 'session' => $response->json('payment_session_id')];
    }

    public function fetchOrder(string $gatewayOrderId): array
    {
        $response = $this->client()->get('/orders/'.urlencode($gatewayOrderId));
        if (! $response->successful()) {
            throw new RuntimeException('Cashfree: unable to verify the order');
        }

        return $response->json();
    }

    public function successfulPaymentId(string $gatewayOrderId): ?string
    {
        $payments = $this->client()->get('/orders/'.urlencode($gatewayOrderId).'/payments')->json();
        foreach ((array) $payments as $payment) {
            if (($payment['payment_status'] ?? null) === 'SUCCESS') {
                return (string) $payment['cf_payment_id'];
            }
        }

        return null;
    }

    public static function amountMatches(Order $order, mixed $amount, ?string $currency): bool
    {
        return StripeGateway::minor($order->total) === StripeGateway::minor((float) $amount) && strtoupper((string) $currency) === $order->currency;
    }

    /** x-webhook-signature = base64(HMAC-SHA256(timestamp + raw body, secret key)). */
    public static function verifySignature(string $payload, ?string $signature, ?string $timestamp, string $secret): bool
    {
        if (! $signature || ! $timestamp || $secret === '') {
            return false;
        }
        $expected = base64_encode(hash_hmac('sha256', $timestamp.$payload, $secret, true));

        return hash_equals($expected, $signature);
    }
}
