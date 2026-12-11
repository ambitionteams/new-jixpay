<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Wallet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use RuntimeException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->withCount('orders')
            ->withSum(['orders as paid_inr' => fn ($q) => $q->where('status', 'paid')->where('currency', 'INR')->where('gateway', '!=', 'wallet')], 'total')
            ->withSum(['orders as paid_usd' => fn ($q) => $q->where('status', 'paid')->where('currency', 'USD')->where('gateway', '!=', 'wallet')], 'total')
            ->when($request->query('q'), fn ($q, $t) => $q->where(fn ($w) => $w->where('name', 'like', "%$t%")->orWhere('email', 'like', "%$t%")
                ->orWhere('company', 'like', "%$t%")->orWhere('phone', 'like', "%$t%")->orWhere('gstin', 'like', "%$t%")))
            ->when($request->query('role') === 'admin', fn ($q) => $q->where('is_admin', true))
            ->when($request->query('role') === 'customer', fn ($q) => $q->where('is_admin', false))
            ->when($request->query('role') === 'business', fn ($q) => $q->where('account_type', 'business'))
            ->when($request->query('role') === 'suspended', fn ($q) => $q->where('is_active', false))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'counts' => [
                'all' => User::count(),
                'customer' => User::where('is_admin', false)->count(),
                'business' => User::where('account_type', 'business')->count(),
                'admin' => User::where('is_admin', true)->count(),
                'suspended' => User::where('is_active', false)->count(),
            ],
        ]);
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User(['account_type' => 'personal', 'country' => 'IN'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, null);
        $user = new User;
        $this->fill($user, $data, $request);
        $user->save();

        return redirect(admin_url('users/'.$user->id))->with('status', 'User '.$user->email.' created.');
    }

    public function show(User $user)
    {
        return view('admin.users.show', [
            'user' => $user,
            'orders' => $user->orders()->latest()->get(),
            'transactions' => $user->walletTransactions()->with(['order', 'author'])->latest('id')->take(25)->get(),
        ]);
    }

    public function edit(User $user)
    {
        return view('admin.users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validated($request, $user);
        $self = $user->is($request->user());
        if ($self && (! $request->boolean('is_admin') || ! $request->boolean('is_active'))) {
            return back()->withInput()->withErrors(['is_admin' => 'You cannot remove your own admin access or suspend yourself.']);
        }
        $this->fill($user, $data, $request);
        $user->save();

        return redirect(admin_url('users/'.$user->id))->with('status', 'User updated.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }
        if ($user->orders()->where('status', 'paid')->exists() || (float) $user->wallet_inr > 0 || (float) $user->wallet_usd > 0) {
            return back()->withErrors(['user' => 'This user has paid orders or wallet balance, so the record is kept for accounting. Suspend the account instead.']);
        }
        $email = $user->email;
        $user->orders()->delete();
        $user->delete();

        return redirect(admin_url('users'))->with('status', 'User '.$email.' deleted.');
    }

    /** Manual credit / debit, e.g. a bank transfer received or a refund to wallet. */
    public function wallet(Request $request, User $user)
    {
        $data = $request->validate([
            'type' => 'required|in:credit,debit',
            'currency' => 'required|in:INR,USD',
            'amount' => 'required|numeric|min:1|max:10000000',
            'note' => 'required|string|max:190',
        ]);
        try {
            $method = $data['type'] === 'credit' ? 'credit' : 'debit';
            Wallet::$method($user, $data['currency'], (float) $data['amount'], 'admin', null, $data['note'], $request->user()->id);
        } catch (RuntimeException $e) {
            return back()->withErrors(['amount' => $e->getMessage()]);
        }

        return back()->with('status', ucfirst($data['type']).' of '.money($data['amount'], $data['currency']).' recorded. New balance: '.money(Wallet::balance($user->fresh(), $data['currency']), $data['currency']).'.');
    }

    private function validated(Request $request, ?User $user): array
    {
        $request->merge(['gstin' => strtoupper(trim((string) $request->input('gstin'))) ?: null, 'email' => strtolower(trim((string) $request->input('email')))]);

        return $request->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone' => 'nullable|string|max:30',
            'account_type' => 'required|in:personal,business',
            'company' => [Rule::requiredIf($request->input('account_type') === 'business'), 'nullable', 'string', 'max:150'],
            'gstin' => ['nullable', 'string', 'size:15', 'regex:'.AuthController::GSTIN],
            'country' => 'nullable|string|size:2',
            'password' => [$user ? 'nullable' : 'required', Password::min(8)->letters()->numbers()],
        ], ['gstin.regex' => 'Enter a valid 15-character GSTIN or leave it blank.']);
    }

    private function fill(User $user, array $data, Request $request): void
    {
        if ($data['account_type'] !== 'business') {
            $data['company'] = $data['gstin'] = null;
        }
        $user->fill(collect($data)->only(['name', 'email', 'phone', 'account_type', 'company', 'gstin', 'country'])->all());
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->forceFill([
            'is_admin' => $request->boolean('is_admin'),
            'is_active' => $request->boolean('is_active'),
            'two_factor_enabled' => $request->boolean('two_factor_enabled'),
            // Users created or edited by an admin count as verified unless the box is unticked.
            'email_verified_at' => $request->boolean('email_verified', true) ? ($user->email_verified_at ?? now()) : null,
        ]);
    }
}
