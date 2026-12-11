<?php

namespace App\Services\Payments;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Stripe Checkout (hosted payment page) through the REST API.
 * Card details never touch this server.
 */
class StripeGateway
{
    private const API = 'https://api.stripe.com/v1';

    public function enabled(): bool
    {
        return setting('stripe_enabled') === '1' && setting('stripe_secret_key') !== '';
    }

    public function createCheckout(Order $order): array
    {
        $billing = $order->billing;
        $response = Http::asForm()->withToken(setting('stripe_secret_key'))
            ->withHeaders(['Idempotency-Key' => $order->number.'-'.$order->updated_at?->timestamp])
            ->post(self::API.'/checkout/sessions', [
                'mode' => 'payment',
                'client_reference_id' => $order->number,
                'customer_email' => $billing['email'] ?? null,
                'billing_address_collection' => 'required',
                'line_items' => [[
                    'quantity' => 1,
                    'price_data' => [
                        'currency' => strtolower($order->currency),
                        'unit_amount' => self::minor($order->total),
                        'product_data' => [
                            'name' => $order->item_name,
                            'description' => $order->cycleLabel().' plan — order '.$order->number,
                        ],
                    ],
                ]],
                'payment_intent_data' => ['description' => setting('site_name').' order '.$order->number],
                'metadata' => ['order_number' => $order->number],
                'success_url' => url('/payments/stripe/return').'?order='.$order->number.'&session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => url('/orders/'.$order->number).'?payment=cancelled',
            ]);

        if (! $response->successful() || ! $response->json('url')) {
            throw new RuntimeException('Stripe: '.($response->json('error.message') ?? 'unable to start checkout'));
        }

        return ['id' => $response->json('id'), 'url' => $response->json('url')];
    }

    public function retrieveSession(string $sessionId): array
    {
        $response = Http::withToken(setting('stripe_secret_key'))->get(self::API.'/checkout/sessions/'.urlencode($sessionId));
        if (! $response->successful()) {
            throw new RuntimeException('Stripe: unable to verify the checkout session');
        }

        return $response->json();
    }

    /** True when a Checkout Session object proves full payment of this order. */
    public function sessionPaysOrder(array $session, Order $order): bool
    {
        return ($session['payment_status'] ?? null) === 'paid'
            && ($session['client_reference_id'] ?? null) === $order->number
            && (int) ($session['amount_total'] ?? -1) === self::minor($order->total)
            && strtoupper($session['currency'] ?? '') === $order->currency;
    }

    /** Verifies the Stripe-Signature header (v1 scheme, HMAC-SHA256 of "timestamp.payload"). */
    public static function verifySignature(string $payload, ?string $header, string $secret, int $tolerance = 300): bool
    {
        if (! $header || $secret === '') {
            return false;
        }
        $timestamp = null;
        $signatures = [];
        foreach (explode(',', $header) as $part) {
            [$k, $v] = array_pad(explode('=', trim($part), 2), 2, null);
            if ($k === 't') {
                $timestamp = (int) $v;
            } elseif ($k === 'v1') {
                $signatures[] = $v;
            }
        }
        if (! $timestamp || ! $signatures || abs(time() - $timestamp) > $tolerance) {
            return false;
        }
        $expected = hash_hmac('sha256', $timestamp.'.'.$payload, $secret);
        foreach ($signatures as $signature) {
            if (hash_equals($expected, (string) $signature)) {
                return true;
            }
        }

        return false;
    }

    public static function minor(float|string $amount): int
    {
        return (int) round((float) $amount * 100);
    }
}
