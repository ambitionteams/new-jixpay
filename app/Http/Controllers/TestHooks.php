<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class TestHooks extends Controller
{
    public function __invoke(Request $request, string $provider)
    {
        abort_unless(in_array($provider, ['stripe', 'dodo'], true), 404);
        $cipher = DB::table('settings')->where('name', $provider.'_webhook_secret')->value('value');
        abort_unless($cipher, 503);
        $secret = Crypt::decryptString($cipher);
        $body = $request->getContent();
        if ($provider === 'stripe') {
            $header = explode(',', (string) $request->header('Stripe-Signature'));
            $parts = [];
            foreach ($header as $pair) {
                [$field,$value] = array_pad(explode('=', $pair, 2), 2, '');
                $parts[$field][] = $value;
            }
            $timestamp = $parts['t'][0] ?? '';
            $expected = hash_hmac('sha256', $timestamp.'.'.$body, $secret);
            $signed = collect($parts['v1'] ?? [])->contains(fn ($signature) => hash_equals($expected, $signature));
            $event = $request->input('type');
            $data = $request->input('data.object', []);
            $complete = in_array($event, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true) && $request->input('livemode') === false && ($data['payment_status'] ?? '') === 'paid';
            $amount = $data['amount_total'] ?? null;
        } else {
            $timestamp = (string) $request->header('webhook-timestamp');
            $message = $request->header('webhook-id').'.'.$timestamp.'.'.$body;
            $bytes = base64_decode(preg_replace('/^whsec_/', '', $secret), true);
            abort_unless($bytes, 503);
            $expected = 'v1,'.base64_encode(hash_hmac('sha256', $message, $bytes, true));
            $signed = collect(explode(' ', (string) $request->header('webhook-signature')))->contains(fn ($signature) => hash_equals($expected, $signature));
            $data = $request->input('data', []);
            $complete = $request->input('type') === 'payment.succeeded' && ($data['status'] ?? '') === 'succeeded';
            $amount = $data['total_amount'] ?? null;
        }
        abort_unless($signed && ctype_digit($timestamp) && abs(time() - (int) $timestamp) <= 300, 400);
        if ($complete && is_int($amount) && is_string(data_get($data, 'metadata.order_key'))) {
            DB::table('orders')->where('checkout_key', data_get($data, 'metadata.order_key'))->where('currency', strtoupper($data['currency'] ?? ''))->where('total', $amount)->where('status', 'pending')->update(['status' => 'test-paid', 'updated_at' => now()]);
        }

        return response()->noContent();
    }
}
