<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Support\Mailer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $orders = $user->orders()->latest()->get();
        $services = $this->serviceItems($user);

        return view('account.dashboard', [
            'orders' => $orders,
            'services' => $services,
            'active' => $services->filter(fn ($i) => ! $i->service_ends_at || $i->service_ends_at->isFuture()),
            'spent' => $orders->where('status', 'paid')->where('gateway', '!=', 'wallet')->groupBy('currency')->map->sum('total'),
        ]);
    }

    /** Every plan the customer has paid for, newest first. */
    private function serviceItems($user)
    {
        return OrderItem::with(['order', 'plan.category'])
            ->whereHas('order', fn ($q) => $q->where('user_id', $user->id)->where('status', 'paid')->where('kind', 'plan'))
            ->latest('id')->get();
    }

    public function services(Request $request)
    {
        $items = $this->serviceItems($request->user());
        $filter = $request->query('show', 'all');
        $state = fn ($i) => ! $i->service_ends_at ? 'lifetime' : ($i->service_ends_at->isPast() ? 'expired' : ($i->service_ends_at->lte(now()->addDays(15)) ? 'expiring' : 'active'));
        $counts = $items->groupBy($state)->map->count();

        return view('account.services', [
            'items' => $filter === 'all' ? $items : $items->filter(fn ($i) => $filter === 'active' ? $state($i) !== 'expired' : $state($i) === $filter),
            'state' => $state,
            'filter' => $filter,
            'counts' => $counts,
            'total' => $items->count(),
        ]);
    }

    public function orders(Request $request)
    {
        $status = $request->query('status');
        $base = $request->user()->orders();

        return view('account.orders', [
            'orders' => (clone $base)->when($status, fn ($q) => $q->where('status', $status))->latest()->paginate(15)->withQueryString(),
            'status' => $status,
            'counts' => (clone $base)->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function settings(Request $request)
    {
        return view('account.settings', ['user' => $request->user()]);
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(8)->letters()->numbers()],
        ], ['password.different' => 'Choose a new password that is different from the current one.']);
        $request->user()->forceFill(['password' => $data['password']])->save();
        Mailer::send($request->user()->email, new \App\Mail\Notice(
            subjectLine: 'Your '.setting('site_name').' password was changed',
            heading: 'Password changed',
            lines: ['The password for your account was changed on '.now()->format('d M Y, h:i A').'.', 'If this was not you, reset your password right away and contact support.'],
            actionText: 'Reset password', actionUrl: url('/forgot-password'),
        ));

        return redirect('/settings#security')->with('status', 'Your password has been changed.');
    }

    public function twoFactor(Request $request)
    {
        $request->validate(['current_password' => 'required|current_password'], ['current_password.current_password' => 'The password is incorrect.']);
        $user = $request->user();
        $on = $request->boolean('enable');
        $user->forceFill(['two_factor_enabled' => $on])->save();
        Mailer::send($user->email, new \App\Mail\Notice(
            subjectLine: '2-step sign-in turned '.($on ? 'on' : 'off'),
            heading: '2-step sign-in is now '.($on ? 'ON' : 'OFF'),
            lines: [$on ? 'From now on we will email you a 6-digit code every time you sign in.' : 'You will no longer be asked for an email code when signing in. We recommend keeping it on.',
                'If you did not make this change, reset your password and contact support.'],
        ));

        return redirect('/settings#security')->with('status', '2-step sign-in has been turned '.($on ? 'on. You will need an email code at your next sign-in.' : 'off.'));
    }

    public function support(Request $request)
    {
        return view('account.support', [
            'user' => $request->user(),
            'recent' => $request->user()->orders()->latest()->take(10)->get(['number', 'item_name']),
        ]);
    }

    public function order(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return view('account.order', [
            'order' => $order,
            'gateways' => app(CheckoutController::class)->gateways(),
            'walletBalance' => \App\Support\Wallet::balance($request->user(), $order->currency),
        ]);
    }

    public function invoice(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->is_admin, 404);

        return view('account.invoice', compact('order'));
    }

    public function invoices(Request $request)
    {
        return view('account.invoices', [
            'invoices' => $request->user()->orders()->whereNotNull('invoice_number')->orderByDesc('paid_at')->paginate(20),
        ]);
    }

    public function profile(Request $request)
    {
        return view('account.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $request->merge(['gstin' => strtoupper(trim((string) $request->input('gstin'))) ?: null]);
        $business = $request->input('account_type') === 'business';
        $data = $request->validate([
            'account_type' => 'required|in:personal,business',
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'company' => [\Illuminate\Validation\Rule::requiredIf($business), 'nullable', 'string', 'max:150'],
            'gstin' => [\Illuminate\Validation\Rule::requiredIf($business), 'nullable', 'string', 'size:15', 'regex:'.AuthController::GSTIN],
        ], ['gstin.required' => 'GSTIN is required for a business account. Not GST-registered? Choose Personal.', 'gstin.regex' => 'Enter a valid 15-character GSTIN (e.g. 22AAAAA0000A1Z5).', 'company.required' => 'Please enter your registered business name.']);
        if (! $business) {
            $data['company'] = $data['gstin'] = null;
        }
        $user->fill(collect($data)->only(['account_type', 'name', 'phone', 'company', 'gstin'])->all());
        $user->save();

        return back()->with('status', 'Profile updated.');
    }
}
