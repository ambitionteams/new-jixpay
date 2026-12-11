<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $currency = current_currency();
        $lines = Cart::lines($currency);

        return view('cart.index', [
            'lines' => $lines,
            'totals' => Cart::totals($lines, $currency),
            'currency' => $currency,
            'suggestions' => Plan::with('category')->where('is_active', true)->where('is_popular', true)
                ->whereNotIn('id', array_keys(Cart::raw()))->orderBy('sort')->take(3)->get()
                ->filter(fn ($p) => $p->category?->is_active),
        ]);
    }

    /** "Add to cart" buttons are plain links (they carry the monthly/yearly choice), so this is a GET. */
    public function add(Request $request, Plan $plan)
    {
        abort_unless($plan->is_active && $plan->category?->is_active, 404);
        Cart::add($plan, $request->query('cycle'));

        return redirect('/cart')->with('status', $plan->name.' added to your cart.');
    }

    public function update(Request $request, Plan $plan)
    {
        abort_unless(array_key_exists($plan->id, Cart::raw()), 404);
        $cycle = $request->validate(['cycle' => 'required|in:'.implode(',', $plan->cycles())])['cycle'];
        Cart::add($plan, $cycle);

        return redirect('/cart');
    }

    public function remove(Plan $plan)
    {
        Cart::remove($plan->id);

        return redirect('/cart')->with('status', $plan->name.' removed from your cart.');
    }
}
