<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Payments\CashfreeGateway;
use App\Services\Payments\RazorpayGateway;
use App\Services\Payments\StripeGateway;
use App\Support\Wallet;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class PaymentController extends Controller
{
    public function pay(Request $request, Order $order, StripeGateway $stripe, CashfreeGateway $cashfree, RazorpayGateway $razorpay)
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        if (! in_array($order->status, ['pending', 'failed'], true)) {
            return redirect('/orders/'.$order->number);
        }
        $gateway = $request->validate(['gateway' => 'required|in:stripe,cashfree,razorpay,wallet'])['gateway'];

        if ($gateway === 'wallet') {
            return $this->payFromWallet($request, $order);
        }

        try {
            if ($gateway === 'stripe' && $stripe->enabled()) {
                $session = $stripe->createCheckout($order);
                $order->update(['gateway' => 'stripe', 'gateway_order_id' => $session['id']]);

                return redirect()->away($session['url']);
            }
            if ($gateway === 'cashfree' && $cashfree->enabled()) {
                $created = $cashfree->createOrder($order);
                $order->update(['gateway' => 'cashfree', 'gateway_order_id' => $created['id']]);

                return view('checkout.cashfree', ['order' => $order, 'session' => $created['session'], 'mode' => $cashfree->mode()]);
            }
            if ($gateway === 'razorpay' && $razorpay->enabled()) {
                $created = $razorpay->createOrder($order);
                $order->update(['gateway' => 'razorpay', 'gateway_order_id' => $created['id']]);

                return view('checkout.razorpay', ['order' => $order, 'rzp' => $created, 'key' => $razorpay->keyId()]);
            }
        } catch (Throwable $e) {
            Log::warning('Payment start failed', ['order' => $order->number, 'error' => $e->getMessage()]);

            return back()->withErrors(['payment' => 'We could not start the payment. Please try again or choose another method.']);
        }

        return back()->withErrors(['payment' => 'This payment method is currently unavailable.']);
    }

    public function stripeReturn(Request $request, StripeGateway $stripe)
    {
        $order = Order::where('number', (string) $request->query('order'))->where('user_id', $request->user()->id)->firstOrFail();
        $sessionId = (string) $request->query('session_id');
        if ($order->status !== 'paid' && $sessionId === $order->gateway_order_id) {
            try {
                $session = $stripe->retrieveSession($sessionId);
                if ($stripe->sessionPaysOrder($session, $order)) {
                    $order->markPaid('stripe', $session['payment_intent'] ?? $sessionId);
                }
            } catch (Throwable $e) {
                Log::warning('Stripe verification failed', ['order' => $order->number, 'error' => $e->getMessage()]);
            }
        }

        return $this->afterPayment($order->refresh());
    }

    public function cashfreeReturn(Request $request, CashfreeGateway $cashfree)
    {
        $gatewayOrderId = (string) $request->query('order_id');
        $order = Order::where('gateway_order_id', $gatewayOrderId)->where('user_id', $request->user()->id)->firstOrFail();
        if ($order->status !== 'paid') {
            try {
                $remote = $cashfree->fetchOrder($gatewayOrderId);
                if (($remote['order_status'] ?? null) === 'PAID'
                    && CashfreeGateway::amountMatches($order, $remote['order_amount'] ?? 0, $remote['order_currency'] ?? null)) {
                    $order->markPaid('cashfree', $cashfree->successfulPaymentId($gatewayOrderId) ?? ($remote['cf_order_id'] ?? null));
                }
            } catch (Throwable $e) {
                Log::warning('Cashfree verification failed', ['order' => $order->number, 'error' => $e->getMessage()]);
            }
        }

        return $this->afterPayment($order->refresh());
    }

    /**
     * Wallet purchases carry no GST: GST was already charged when the wallet was recharged.
     * The order is re-priced to its pre-tax subtotal and paid from the balance in one transaction.
     */
    private function payFromWallet(Request $request, Order $order)
    {
        if (! Wallet::enabled() || $order->isTopup()) {
            return back()->withErrors(['payment' => 'Wallet payment is not available for this order.']);
        }
        try {
            DB::transaction(function () use ($request, $order) {
                $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                if (! in_array($locked->status, ['pending', 'failed'], true)) {
                    return;
                }
                $locked->forceFill(['tax_rate' => 0, 'tax' => 0, 'total' => $locked->subtotal])->save();
                $txn = Wallet::debit($request->user(), $locked->currency, (float) $locked->subtotal, 'purchase', $locked, $locked->item_name);
                $locked->markPaid('wallet', 'WAL-'.$txn->id);
            });
        } catch (RuntimeException $e) {
            return back()->withErrors(['payment' => 'Your wallet balance is too low for this order. Recharge your wallet or pay online.']);
        }

        return $this->afterPayment($order->refresh());
    }

    public function razorpayVerify(Request $request, RazorpayGateway $razorpay)
    {
        $data = $request->validate([
            'razorpay_order_id' => 'required|string|max:64',
            'razorpay_payment_id' => 'required|string|max:64',
            'razorpay_signature' => 'required|string|max:128',
        ]);
        $order = Order::where('gateway_order_id', $data['razorpay_order_id'])->where('user_id', $request->user()->id)->firstOrFail();
        if ($order->status !== 'paid'
            && RazorpayGateway::verifyPaymentSignature($data['razorpay_order_id'], $data['razorpay_payment_id'], $data['razorpay_signature'], (string) setting('razorpay_key_secret'))) {
            try {
                if ($razorpay->confirm($order, $data['razorpay_payment_id'])) {
                    $order->markPaid('razorpay', $data['razorpay_payment_id']);
                }
            } catch (Throwable $e) {
                Log::warning('Razorpay verification failed', ['order' => $order->number, 'error' => $e->getMessage()]);
            }
        }

        return $this->afterPayment($order->refresh());
    }

    private function afterPayment(Order $order)
    {
        return redirect('/orders/'.$order->number)->with(
            $order->status === 'paid' ? 'status' : 'warning',
            $order->status === 'paid'
                ? ($order->isTopup()
                    ? money($order->subtotal, $order->currency).' has been added to your wallet. Your invoice is ready.'
                    : 'Payment received — thank you! Your invoice is ready and our onboarding team will contact you shortly.')
                : 'We have not received confirmation of this payment yet. If money was debited, it will be confirmed automatically within a few minutes.'
        );
    }

    public function stripeWebhook(Request $request)
    {
        $payload = $request->getContent();
        if (! StripeGateway::verifySignature($payload, $request->header('Stripe-Signature'), (string) setting('stripe_webhook_secret'))) {
            return response('Invalid signature', 400);
        }
        $event = json_decode($payload, true);
        if (in_array($event['type'] ?? '', ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)) {
            $session = $event['data']['object'] ?? [];
            $order = Order::where('number', $session['client_reference_id'] ?? '')->first();
            if ($order && app(StripeGateway::class)->sessionPaysOrder($session, $order)) {
                $order->markPaid('stripe', $session['payment_intent'] ?? ($session['id'] ?? null));
            }
        }

        return response()->json(['received' => true]);
    }

    public function cashfreeWebhook(Request $request)
    {
        $payload = $request->getContent();
        if (! CashfreeGateway::verifySignature($payload, $request->header('x-webhook-signature'), $request->header('x-webhook-timestamp'), (string) setting('cashfree_secret_key'))) {
            return response('Invalid signature', 400);
        }
        $data = json_decode($payload, true)['data'] ?? [];
        if (($data['payment']['payment_status'] ?? null) === 'SUCCESS') {
            $order = Order::where('gateway_order_id', $data['order']['order_id'] ?? '')->first();
            if ($order && CashfreeGateway::amountMatches($order, $data['order']['order_amount'] ?? 0, $data['order']['order_currency'] ?? null)) {
                $order->markPaid('cashfree', isset($data['payment']['cf_payment_id']) ? (string) $data['payment']['cf_payment_id'] : null);
            }
        }

        return response()->json(['received' => true]);
    }

    public function razorpayWebhook(Request $request)
    {
        $payload = $request->getContent();
        if (! RazorpayGateway::verifyWebhookSignature($payload, $request->header('X-Razorpay-Signature'), (string) setting('razorpay_webhook_secret'))) {
            return response('Invalid signature', 400);
        }
        $event = json_decode($payload, true);
        if (in_array($event['event'] ?? '', ['payment.captured', 'order.paid'], true)) {
            $payment = $event['payload']['payment']['entity'] ?? [];
            $order = Order::where('gateway_order_id', $payment['order_id'] ?? '')->where('gateway', 'razorpay')->first();
            if ($order && ($payment['status'] ?? null) === 'captured'
                && RazorpayGateway::amountMatches($order, $payment['amount'] ?? 0, $payment['currency'] ?? null)) {
                $order->markPaid('razorpay', $payment['id'] ?? null);
            }
        }

        return response()->json(['received' => true]);
    }
}
