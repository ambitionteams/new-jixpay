<?php

namespace App\Services\Payments;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Razorpay Standard Checkout (Orders API v1 + checkout.js).
 * Test or live mode is decided by the key pair: rzp_test_… or rzp_live_….
 */
class RazorpayGateway
{
    private const API = 'https://api.razorpay.com/v1';

    public function enabled(): bool
    {
        return setting('razorpay_enabled') === '1' && setting('razorpay_key_id') !== '' && setting('razorpay_key_secret') !== '';
    }

    public function mode(): string
    {
        return setting('razorpay_mode') === 'live' ? 'live' : 'test';
    }

    public function keyId(): string
    {
        return (string) setting('razorpay_key_id');
    }

    private function client()
    {
        return Http::baseUrl(self::API)->acceptJson()->asJson()->timeout(20)
            ->withBasicAuth($this->keyId(), (string) setting('razorpay_key_secret'));
    }

    /** Creates a Razorpay order for the exact order total, in minor units (paise / cents). */
    public function createOrder(Order $order): array
    {
        $response = $this->client()->post('/orders', [
            'amount' => StripeGateway::minor($order->total),
            'currency' => $order->currency,
            'receipt' => $order->number,
            'notes' => ['order_number' => $order->number, 'plan' => mb_substr($order->item_name.' ('.$order->cycleLabel().')', 0, 250)],
        ]);
        if (! $response->successful() || ! $response->json('id')) {
            throw new RuntimeException('Razorpay: '.($response->json('error.description') ?? 'unable to start checkout'));
        }

        return $response->json();
    }

    /** Creates a Razorpay order for a plain INR amount (the public /go and plan payment links). */
    public function createAmountOrder(int $paise, string $receipt, array $notes = []): array
    {
        $response = $this->client()->post('/orders', [
            'amount' => $paise,
            'currency' => 'INR',
            'receipt' => mb_substr($receipt, 0, 40),
            'notes' => (object) $notes,
        ]);
        if (! $response->successful() || ! $response->json('id')) {
            throw new RuntimeException('Razorpay: '.($response->json('error.description') ?? 'unable to start checkout'));
        }

        return $response->json();
    }

    public function fetchPayment(string $paymentId): array
    {
        $response = $this->client()->get('/payments/'.rawurlencode($paymentId));
        if (! $response->successful()) {
            throw new RuntimeException('Razorpay: unable to verify the payment');
        }

        return $response->json();
    }

    /**
     * Confirms a payment belongs to this order and is for the right amount, capturing it
     * if the account is not set to auto-capture. Returns true when the money is captured.
     */
    public function confirm(Order $order, string $paymentId): bool
    {
        $payment = $this->fetchPayment($paymentId);
        if (($payment['order_id'] ?? null) !== $order->gateway_order_id || ! self::amountMatches($order, $payment['amount'] ?? 0, $payment['currency'] ?? null)) {
            return false;
        }
        if (($payment['status'] ?? null) === 'authorized') {
            $captured = $this->client()->post('/payments/'.rawurlencode($paymentId).'/capture', [
                'amount' => StripeGateway::minor($order->total),
                'currency' => $order->currency,
            ]);
            $payment['status'] = $captured->successful() ? ($captured->json('status') ?? 'authorized') : 'authorized';
        }

        return ($payment['status'] ?? null) === 'captured';
    }

    /** $amount is in minor units, as Razorpay reports it. */
    public static function amountMatches(Order $order, mixed $amount, ?string $currency): bool
    {
        return StripeGateway::minor($order->total) === (int) $amount && strtoupper((string) $currency) === $order->currency;
    }

    /** Checkout handler signature: hex HMAC-SHA256 of "order_id|payment_id" with the key secret. */
    public static function verifyPaymentSignature(string $orderId, string $paymentId, ?string $signature, string $secret): bool
    {
        if (! $signature || $secret === '') {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $orderId.'|'.$paymentId, $secret), $signature);
    }

    /** Webhook header X-Razorpay-Signature: hex HMAC-SHA256 of the raw body with the webhook secret. */
    public static function verifyWebhookSignature(string $payload, ?string $signature, string $secret): bool
    {
        if (! $signature || $secret === '') {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $payload, $secret), $signature);
    }
}
