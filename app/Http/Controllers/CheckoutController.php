<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Plan;
use App\Services\Payments\CashfreeGateway;
use App\Services\Payments\RazorpayGateway;
use App\Services\Payments\StripeGateway;
use App\Support\Cart;
use App\Support\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    /** Gateways available to customers right now, keyed by id. */
    public function gateways(): array
    {
        $list = [];
        if (app(RazorpayGateway::class)->enabled()) {
            $list['razorpay'] = ['name' => 'Razorpay', 'note' => 'UPI, cards, net banking, wallets & EMI'];
        }
        if (app(CashfreeGateway::class)->enabled()) {
            $list['cashfree'] = ['name' => 'Cashfree', 'note' => 'UPI, cards, net banking & wallets'];
        }
        if (app(StripeGateway::class)->enabled()) {
            $list['stripe'] = ['name' => 'Stripe', 'note' => 'International credit & debit cards'];
        }

        return $list;
    }

    /** Old "buy now" links (/checkout/{plan}?cycle=…) still work: they put the plan in the cart. */
    public function buyNow(Request $request, Plan $plan)
    {
        abort_unless($plan->is_active && $plan->category?->is_active, 404);
        Cart::add($plan, $request->query('cycle'));

        return redirect('/cart');
    }

    public function show(Request $request)
    {
        $currency = current_currency();
        $lines = Cart::lines($currency);
        if ($lines->isEmpty()) {
            return redirect('/cart');
        }
        $user = $request->user();

        return view('checkout.show', [
            'lines' => $lines,
            'totals' => Cart::totals($lines, $currency),
            'currency' => $currency,
            'gateways' => $this->gateways(),
            'razorpayPending' => ! app(RazorpayGateway::class)->enabled(),
            'wallet' => Wallet::enabled() ? Wallet::balance($user, $currency) : null,
            'user' => $user,
            'last' => $user->orders()->latest('id')->first()?->billing ?? [],
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['gstin' => strtoupper(trim((string) $request->input('gstin'))) ?: null]);
        $currency = $request->input('currency') === 'USD' ? 'USD' : 'INR';
        $methods = array_keys($this->gateways());
        if (Wallet::enabled()) {
            $methods[] = 'wallet';
        }
        $data = $request->validate([
            'currency' => 'required|in:INR,USD',
            // Billing details are optional: anything left blank falls back to the account profile.
            'name' => 'nullable|string|max:120',
            'email' => 'nullable|email|max:190',
            'phone' => 'nullable|string|min:8|max:30',
            'company' => 'nullable|string|max:150',
            'gstin' => ['nullable', 'string', 'regex:'.AuthController::GSTIN],
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|size:2',
            'payment_method' => [$methods ? 'required' : 'nullable', Rule::in($methods)],
            'terms' => 'accepted',
        ], [
            'gstin.regex' => 'Enter a valid 15-character GSTIN or leave it blank.',
            'payment_method.required' => 'Choose how you would like to pay.',
            'terms.accepted' => 'Please accept the Terms, Refund Policy and Privacy Policy to continue.',
        ]);

        // Prices come from the database at this moment, never from the browser.
        $lines = Cart::lines($currency);
        if ($lines->isEmpty()) {
            return redirect('/cart')->withErrors(['cart' => 'Your cart is empty.']);
        }
        $totals = Cart::totals($lines, $currency);
        $user = $request->user();
        $billing = collect($data)->except(['currency', 'terms', 'payment_method'])->filter(fn ($v) => filled($v))->all();
        $billing += array_filter([
            'name' => $user->name, 'email' => $user->email, 'phone' => $user->phone,
            'company' => $user->company, 'gstin' => $user->gstin,
            'country' => $user->country ?: ($currency === 'INR' ? 'IN' : null),
        ], fn ($v) => filled($v));
        $single = $lines->count() === 1 ? $lines->first() : null;
        $names = $lines->pluck('plan.name');

        $order = DB::transaction(function () use ($request, $lines, $totals, $billing, $currency, $single, $names) {
            $order = Order::create([
                'number' => 'TMP-'.uniqid(),
                'kind' => 'plan',
                'status' => 'pending',
                'user_id' => $request->user()->id,
                'plan_id' => $single ? $single['plan']->id : null,
                'item_name' => $single ? $single['name'] : $names->take(2)->implode(' + ').($names->count() > 2 ? ' + '.($names->count() - 2).' more' : ''),
                'cycle' => $single ? $single['cycle'] : 'mixed',
                'currency' => $currency,
                'subtotal' => $totals['subtotal'],
                'tax_rate' => $totals['rate'],
                'tax' => $totals['tax'],
                'total' => $totals['total'],
                'billing' => $billing,
            ]);
            foreach ($lines as $line) {
                $order->items()->create(['plan_id' => $line['plan']->id, 'name' => $line['name'], 'cycle' => $line['cycle'], 'amount' => $line['price']]);
            }
            $order->update(['number' => 'JX'.now()->format('y').str_pad((string) $order->id, 5, '0', STR_PAD_LEFT)]);

            return $order->refresh();
        });

        Cart::clear();
        $user->fill(['phone' => $user->phone ?: ($data['phone'] ?? null), 'company' => $data['company'] ?? $user->company])->save();

        if (empty($data['payment_method'])) {
            return redirect('/orders/'.$order->number)->with('status', 'Order placed. Our team will contact you with payment instructions.');
        }
        // Go straight to payment. If anything fails there, the customer lands on the order page to retry.
        $request->merge(['gateway' => $data['payment_method']]);
        $request->headers->set('referer', url('/orders/'.$order->number));

        return App::call([app(PaymentController::class), 'pay'], ['order' => $order]);
    }
}
