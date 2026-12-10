<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class Store extends Controller
{
    public function catalog()
    {
        return view('shop.catalog', ['plans' => DB::table('plans')->orderBy('id')->get()]);
    }

    public function register(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:120', 'email' => 'required|email|max:254|unique:users', 'password' => ['required', 'confirmed', Password::min(12)]]);
        Auth::login(User::create($data));
        $request->session()->regenerate();

        return redirect()->intended(session('cart') ? '/cart' : '/account');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (! Auth::attempt($data)) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'Check your email and password.']);
        }
        $request->session()->regenerate();

        return redirect()->intended(session('cart') ? '/cart' : '/account');
    }

    public function cart(Request $request)
    {
        $ids = $request->session()->get('cart', []);
        $currency = session('currency', 'USD');
        $plans = DB::table('plans')->whereIn('id', $ids)->get();

        return view('shop.cart', compact('plans', 'currency'));
    }

    public function changeCart(Request $request)
    {
        $data = $request->validate(['plan' => 'required|integer|exists:plans,id', 'action' => 'required|in:add,remove']);
        $cart = array_diff(session('cart', []), [$data['plan']]);
        if ($data['action'] === 'add') {
            $cart[] = $data['plan'];
        }
        session(['cart' => array_values($cart), 'checkout_key' => (string) Str::uuid()]);

        return redirect('/cart');
    }

    public function checkout(Request $request)
    {
        $billing = $request->validate([
            'type' => 'required|in:personal,business', 'country' => 'required|alpha|size:2',
            'name' => 'required|string|max:150', 'address' => 'required|string|max:500',
            'gstin' => [Rule::requiredIf($request->type === 'business' && strtoupper($request->country ?? '') === 'IN'), 'nullable', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/'],
        ]);
        $currency = session('currency', 'USD');
        $key = session('checkout_key');
        $ids = session('cart', []);
        abort_unless($key && count($ids), 422, 'Your cart is empty.');
        $id = DB::transaction(function () use ($billing, $currency, $key, $ids) {
            DB::table('users')->where('id', Auth::id())->lockForUpdate()->first();
            $existing = DB::table('orders')->where('checkout_key', $key)->where('user_id', Auth::id())->value('id');
            if ($existing) {
                return $existing;
            }
            $plans = DB::table('plans')->whereIn('id', $ids)->lockForUpdate()->get();
            abort_unless(count($ids) === $plans->count(), 409, 'Catalog changed. Review your cart.');
            $items = $plans->map(fn ($plan) => ['name' => $plan->name, 'period' => $plan->period, 'amount' => $plan->$currency]);

            return DB::table('orders')->insertGetId(['user_id' => Auth::id(), 'checkout_key' => $key, 'currency' => $currency, 'items' => json_encode($items), 'total' => $items->sum('amount'), 'billing' => json_encode($billing), 'created_at' => now(), 'updated_at' => now()]);
        });
        session()->forget(['cart', 'checkout_key']);

        return redirect('/orders/'.$id);
    }
}
