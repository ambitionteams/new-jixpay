<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(Wallet::enabled(), 404);
        $user = $request->user();

        return view('account.wallet', [
            'user' => $user,
            'currency' => current_currency(),
            'transactions' => $user->walletTransactions()->with('order')->latest('id')->paginate(15),
            'taxRate' => fn ($c) => (float) setting($c === 'INR' ? 'tax_rate_inr' : 'tax_rate_usd', 0),
        ]);
    }

    /** A recharge is an ordinary order (kind wallet_topup) paid through a gateway, with GST and a tax invoice. */
    public function recharge(Request $request)
    {
        abort_unless(Wallet::enabled(), 404);
        $currency = $request->input('currency') === 'USD' ? 'USD' : 'INR';
        $min = (float) setting('wallet_min_'.strtolower($currency));
        $max = (float) setting('wallet_max_'.strtolower($currency));
        $amount = (float) $request->validate([
            'currency' => 'required|in:INR,USD',
            'amount' => "required|numeric|min:$min|max:$max",
        ], [
            'amount.min' => 'The minimum recharge is '.money($min, $currency).'.',
            'amount.max' => 'The maximum recharge is '.money($max, $currency).'.',
        ])['amount'];
        $amount = round($amount, 2);

        $user = $request->user();
        $rate = (float) setting($currency === 'INR' ? 'tax_rate_inr' : 'tax_rate_usd', 0);
        $tax = round($amount * $rate / 100, 2);
        // Bill to the details used on the customer's last order, falling back to the profile.
        $billing = $user->orders()->latest('id')->value('billing');
        $billing = is_array($billing) ? $billing : (json_decode((string) $billing, true) ?: []);
        $billing = array_merge($billing, array_filter([
            'name' => $user->name, 'email' => $user->email, 'phone' => $user->phone,
            'company' => $user->isBusiness() ? $user->company : null, 'gstin' => $user->isBusiness() ? $user->gstin : null,
        ]));
        $billing['country'] ??= $user->country ?: ($currency === 'INR' ? 'IN' : null);

        $order = DB::transaction(function () use ($user, $currency, $amount, $rate, $tax, $billing) {
            $order = Order::create([
                'number' => 'TMP-'.uniqid(),
                'kind' => 'wallet_topup',
                'user_id' => $user->id,
                'item_name' => 'Wallet recharge',
                'cycle' => 'one_time',
                'currency' => $currency,
                'subtotal' => $amount,
                'tax_rate' => $rate,
                'tax' => $tax,
                'total' => $amount + $tax,
                'billing' => $billing,
            ]);
            $order->update(['number' => 'JX'.now()->format('y').str_pad((string) $order->id, 5, '0', STR_PAD_LEFT)]);

            return $order;
        });

        return redirect('/orders/'.$order->number)->with('status', 'Choose a payment method to add '.money($amount, $currency).' to your wallet.');
    }
}
