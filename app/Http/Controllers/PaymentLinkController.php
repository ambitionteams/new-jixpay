<?php

namespace App\Http\Controllers;

use App\Services\Payments\RazorpayGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Public payment links from the old JixPay site: jixpay.com/go (any amount)
 * and jixpay.com/{plan} (fixed-price JixChat plans). No login needed.
 * Uses the Razorpay keys saved in Admin → Settings.
 */
class PaymentLinkController extends Controller
{
    public const PLANS = [
        'lite' => ['name' => 'Lite Plan',   'amount' => 599],
        'plus' => ['name' => 'Plus Plan',   'amount' => 1099],
        'super' => ['name' => 'Super Plan',  'amount' => 3499],
        'max' => ['name' => 'Max Plan',    'amount' => 14999],
        'ultra' => ['name' => 'Ultra Plan',  'amount' => 29999],
        'orbit' => ['name' => 'Orbit Plan',  'amount' => 599],
        'nova' => ['name' => 'Nova Plan',   'amount' => 1099],
        'nebula' => ['name' => 'Nebula Plan', 'amount' => 2999],
        'galaxy' => ['name' => 'Galaxy Plan', 'amount' => 14999],
        'cosmos' => ['name' => 'Cosmos Plan', 'amount' => 29999],
    ];

    public function go()
    {
        return view('paylink.go');
    }

    public function showPlan(string $plan)
    {
        $slug = strtolower($plan);
        abort_unless(isset(self::PLANS[$slug]), 404);

        return view('paylink.plan', [
            'slug' => $slug,
            'plan' => self::PLANS[$slug]['name'],
            'amount' => self::PLANS[$slug]['amount'],
        ]);
    }

    public function createOrder(Request $request, RazorpayGateway $razorpay)
    {
        if ($request->filled('plan')) {
            $slug = strtolower((string) $request->input('plan'));
            if (! isset(self::PLANS[$slug])) {
                return response()->json(['error' => 'Invalid plan selected'], 400);
            }
            $email = $request->validate(['email' => 'required|email:rfc|max:191'])['email'];
            $amount = self::PLANS[$slug]['amount'];
            $notes = ['plan' => self::PLANS[$slug]['name'], 'email' => $email];
        } else {
            $amount = (float) $request->input('amount');
            if ($amount < 1 || $amount > 500000) {
                return response()->json(['error' => 'Enter a valid amount'], 400);
            }
            $notes = array_filter(['note' => mb_substr((string) $request->input('note'), 0, 250)]);
        }

        if (! $razorpay->enabled()) {
            return response()->json(['error' => 'Online payment is not available right now. Please try again later.'], 503);
        }

        try {
            $order = $razorpay->createAmountOrder((int) round($amount * 100), 'link_'.time(), $notes);
        } catch (Throwable $e) {
            Log::warning('Payment link order failed', ['error' => $e->getMessage()]);

            return response()->json(['error' => 'Could not start the payment. Please try again.'], 502);
        }

        return response()->json([
            'id' => $order['id'],
            'amount' => $order['amount'],
            'key' => $razorpay->keyId(),
        ]);
    }
}
