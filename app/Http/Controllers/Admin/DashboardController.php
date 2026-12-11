<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Plan;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Support\Settings;

class DashboardController extends Controller
{
    /** Approximate rate used only to combine INR and USD in charts. */
    public const USD_TO_INR = 85;

    public function __invoke(Settings $settings)
    {
        // Revenue = money actually received through gateways (wallet recharges included).
        // Orders paid from the wallet were already counted when the wallet was recharged.
        $paid = fn () => Order::where('status', 'paid')->where('gateway', '!=', 'wallet');
        $sales = fn () => Order::where('status', 'paid')->where('kind', 'plan');
        $sumInr = fn ($q) => (float) (clone $q)->where('currency', 'INR')->sum('total');
        $sumUsd = fn ($q) => (float) (clone $q)->where('currency', 'USD')->sum('total');

        $thisMonth = $paid()->where('paid_at', '>=', now()->startOfMonth());
        $lastMonth = $paid()->whereBetween('paid_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()]);
        $combined = fn ($q) => $sumInr($q) + $sumUsd($q) * self::USD_TO_INR;
        $thisMonthTotal = $combined($thisMonth);
        $lastMonthTotal = $combined($lastMonth);

        $months = collect(range(11, 0))->map(function ($ago) {
            $start = now()->startOfMonth()->subMonthsNoOverflow($ago);
            $orders = Order::where('status', 'paid')->where('gateway', '!=', 'wallet')->whereBetween('paid_at', [$start, $start->copy()->endOfMonth()])->get(['currency', 'total']);

            return [
                'label' => $start->format('M'),
                'year' => $start->format('Y'),
                'inr' => (float) $orders->where('currency', 'INR')->sum('total'),
                'usd' => (float) $orders->where('currency', 'USD')->sum('total'),
                'count' => $orders->count(),
            ];
        });

        $allOrders = Order::where('kind', 'plan')->count();
        $paidCount = $sales()->count();

        // Revenue split by category (via the plan purchased)
        $byCategory = Category::orderBy('sort')->get()->map(function ($cat) {
            $orders = Order::where('status', 'paid')->whereIn('plan_id', Plan::where('category_id', $cat->id)->pluck('id'))->get(['currency', 'subtotal']);

            return [
                'name' => $cat->name,
                'icon' => $cat->icon,
                'count' => $orders->count(),
                'value' => (float) $orders->where('currency', 'INR')->sum('subtotal') + (float) $orders->where('currency', 'USD')->sum('subtotal') * self::USD_TO_INR,
            ];
        });

        return view('admin.dashboard', [
            'stats' => [
                'revenue_inr' => $sumInr($paid()),
                'revenue_usd' => $sumUsd($paid()),
                'today_inr' => $sumInr($paid()->where('paid_at', '>=', now()->startOfDay())),
                'today_usd' => $sumUsd($paid()->where('paid_at', '>=', now()->startOfDay())),
                'month_total' => $thisMonthTotal,
                'growth' => $lastMonthTotal > 0 ? round(($thisMonthTotal - $lastMonthTotal) / $lastMonthTotal * 100) : null,
                'paid_orders' => $paidCount,
                'pending_orders' => Order::where('status', 'pending')->count(),
                'conversion' => $allOrders ? round($paidCount / $allOrders * 100) : 0,
                'avg_order' => $paidCount ? $combined($sales()) / $paidCount : 0,
                'active_subscriptions' => $sales()->whereNotNull('service_ends_at')->where('service_ends_at', '>', now())->count(),
                'customers' => User::where('is_admin', false)->count(),
                'new_customers' => User::where('is_admin', false)->where('created_at', '>=', now()->startOfMonth())->count(),
                'business_customers' => User::where('is_admin', false)->where('account_type', 'business')->count(),
                'new_enquiries' => Enquiry::where('status', 'new')->count(),
                'active_plans' => Plan::where('is_active', true)->count(),
            ],
            'months' => $months,
            'byCategory' => $byCategory,
            'statusCounts' => Order::where('kind', 'plan')->selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status'),
            'expiring' => Order::with('user')->where('status', 'paid')->whereBetween('service_ends_at', [now(), now()->addDays(15)])->orderBy('service_ends_at')->take(6)->get(),
            'recentOrders' => Order::with('user')->latest()->take(7)->get(),
            'recentEnquiries' => Enquiry::latest()->take(5)->get(),
            'recentCustomers' => User::where('is_admin', false)->withCount('orders')->latest()->take(5)->get(),
            'topPlans' => $sales()->selectRaw('item_name, COUNT(*) as sales')->groupBy('item_name')->orderByDesc('sales')->take(5)->get(),
            'gateways' => [
                'Razorpay' => ['on' => setting('razorpay_enabled') === '1' && setting('razorpay_key_id') !== '', 'mode' => setting('razorpay_mode')],
                'Cashfree' => ['on' => setting('cashfree_enabled') === '1' && setting('cashfree_app_id') !== '', 'mode' => setting('cashfree_mode')],
                'Stripe' => ['on' => setting('stripe_enabled') === '1' && setting('stripe_secret_key') !== '', 'mode' => setting('stripe_mode')],
            ],
            'wallet' => [
                'inr' => (float) User::sum('wallet_inr'),
                'usd' => (float) User::sum('wallet_usd'),
                'recharged' => (float) WalletTransaction::where('source', 'recharge')->where('currency', 'INR')->where('created_at', '>=', now()->startOfMonth())->sum('amount'),
                'recent' => WalletTransaction::with('user')->latest('id')->take(4)->get(),
            ],
        ]);
    }
}
