<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class TestPayments extends Controller
{
    private function key(string $provider): string
    {
        abort_unless(in_array($provider, ['stripe', 'dodo'], true), 404);
        $cipher = DB::table('settings')->where('name', $provider.'_test_key')->value('value');
        abort_unless($cipher, 503, 'Configure the test provider first.');
        $key = Crypt::decryptString($cipher);
        abort_if($provider === 'stripe' && ! str_starts_with($key, 'sk_test_'), 503);

        return $key;
    }

    public function start(int $id, string $provider)
    {
        $order = DB::table('orders')->where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        abort_unless($order->status === 'pending', 409);
        $key = $this->key($provider);
        $return = url('/orders/'.$id.'/verify/'.$provider);
        if ($provider === 'stripe') {
            $result = Http::asForm()->withBasicAuth($key, '')->withHeaders(['Idempotency-Key' => 'order-'.$order->checkout_key])->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'payment', 'success_url' => $return.'?session_id={CHECKOUT_SESSION_ID}', 'cancel_url' => url('/orders/'.$id),
                'metadata' => ['order_key' => $order->checkout_key],
                'line_items' => [['quantity' => 1, 'price_data' => ['currency' => strtolower($order->currency), 'unit_amount' => $order->total, 'product_data' => ['name' => 'JixPay order #'.$id]]]],
            ]);
            abort_unless($result->successful() && $result->json('livemode') === false, 502, 'Stripe test checkout unavailable.');
            $url = $result->json('url');
        } else {
            $product = config('services.dodo.products.'.$order->currency);
            abort_unless($product, 503, 'Configure a test pay-what-you-want product for this currency.');
            $result = Http::withToken($key)->post('https://test.dodopayments.com/checkouts', [
                'product_cart' => [['product_id' => $product, 'quantity' => 1, 'amount' => $order->total]],
                'billing_currency' => $order->currency, 'return_url' => $return, 'metadata' => ['order_key' => $order->checkout_key],
            ]);
            abort_unless($result->successful(), 502, 'Dodo test checkout unavailable.');
            $url = $result->json('checkout_url');
        }
        abort_unless(is_string($url) && parse_url($url, PHP_URL_SCHEME) === 'https', 502);

        return redirect()->away($url);
    }

    public function verify(Request $request, int $id, string $provider)
    {
        $order = DB::table('orders')->where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $key = $this->key($provider);
        if ($provider === 'stripe') {
            $session = $request->validate(['session_id' => 'required|string|regex:/^cs_test_[a-zA-Z0-9]+$/'])['session_id'];
            $result = Http::withBasicAuth($key, '')->get('https://api.stripe.com/v1/checkout/sessions/'.$session);
            $paid = $result->json('livemode') === false && $result->json('payment_status') === 'paid';
            $amount = $result->json('amount_total');
        } else {
            $payment = $request->validate(['payment_id' => 'required|string|regex:/^[a-zA-Z0-9_]+$/'])['payment_id'];
            $result = Http::withToken($key)->get('https://test.dodopayments.com/payments/'.$payment);
            $paid = $result->json('status') === 'succeeded';
            $amount = $result->json('total_amount');
        }
        abort_unless($result->successful() && $paid && $result->json('metadata.order_key') === $order->checkout_key && $amount === (int) $order->total && strtoupper($result->json('currency', '')) === $order->currency, 409, 'Test payment could not be confirmed.');
        DB::table('orders')->where('id', $id)->where('status', 'pending')->update(['status' => 'test-paid', 'updated_at' => now()]);

        return redirect('/orders/'.$id);
    }
}
