<?php

namespace App\Support;

use App\Models\Plan;
use Illuminate\Support\Collection;

/**
 * Session cart: one line per plan, each with its billing cycle.
 * Prices are never stored; they are always read from the plan in the current currency.
 */
class Cart
{
    private const KEY = 'cart';

    /** @return array<int, string> plan id => cycle */
    public static function raw(): array
    {
        return (array) session(self::KEY, []);
    }

    public static function count(): int
    {
        return count(self::raw());
    }

    public static function add(Plan $plan, ?string $cycle): void
    {
        $cart = self::raw();
        $cart[$plan->id] = in_array($cycle, $plan->cycles(), true) ? $cycle : $plan->cycles()[0];
        session([self::KEY => $cart]);
    }

    public static function remove(int $planId): void
    {
        $cart = self::raw();
        unset($cart[$planId]);
        session([self::KEY => $cart]);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    /**
     * Lines priced in $currency. Plans that were removed or deactivated drop out.
     *
     * @return Collection<int, array{plan: Plan, cycle: string, price: float, name: string}>
     */
    public static function lines(string $currency): Collection
    {
        $cart = self::raw();
        if (! $cart) {
            return collect();
        }
        $plans = Plan::with('category')->whereIn('id', array_keys($cart))->where('is_active', true)->get()
            ->filter(fn ($p) => $p->category?->is_active)->keyBy('id');

        return collect($cart)->map(function ($cycle, $id) use ($plans, $currency) {
            $plan = $plans->get($id);
            $price = $plan?->priceFor($currency, $cycle);
            if (! $plan || $price === null) {
                return null;
            }

            return ['plan' => $plan, 'cycle' => $cycle, 'price' => (float) $price, 'name' => $plan->category->name.' — '.$plan->name];
        })->filter()->values();
    }

    /** @return array{subtotal: float, rate: float, tax: float, total: float} */
    public static function totals(Collection $lines, string $currency): array
    {
        $subtotal = round($lines->sum('price'), 2);
        $rate = (float) setting($currency === 'INR' ? 'tax_rate_inr' : 'tax_rate_usd', 0);
        $tax = round($subtotal * $rate / 100, 2);

        return ['subtotal' => $subtotal, 'rate' => $rate, 'tax' => $tax, 'total' => round($subtotal + $tax, 2)];
    }
}
