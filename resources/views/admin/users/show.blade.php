@extends('layouts.admin')
@section('title', $user->name)
@section('crumb', 'Users')
@section('actions')
    <a href="{{ admin_url('users/'.$user->id.'/edit') }}" class="btn btn-primary btn-sm"><x-icon name="edit" /> Edit user</a>
@endsection
@section('content')
<div class="admin-grid main-side">
    <div style="display:grid;gap:24px">
        <section class="panel">
            <div class="panel-head"><h2>Orders &amp; invoices</h2></div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Order</th><th>Item</th><th>Invoice</th><th>Status</th><th class="num">Total</th></tr></thead>
                    <tbody>
                    @forelse ($orders as $o)
                        <tr>
                            <td><a href="{{ admin_url('orders/'.$o->number) }}"><strong>{{ $o->number }}</strong></a><div class="small muted">{{ $o->created_at->format('d M Y') }}</div></td>
                            <td>{{ $o->item_name }}</td>
                            <td>@if ($o->invoice_number)<a href="{{ url('/orders/'.$o->number.'/invoice') }}" target="_blank">{{ $o->invoice_number }}</a>@else — @endif</td>
                            <td>@include('account._status', ['status' => $o->status])</td>
                            <td class="num">{{ money($o->total, $o->currency) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">No orders.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head"><h2>Wallet history</h2></div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Date</th><th>Details</th><th class="num">Amount</th><th class="num">Balance</th></tr></thead>
                    <tbody>
                    @forelse ($transactions as $t)
                        <tr>
                            <td>{{ $t->created_at->format('d M Y, h:i A') }}</td>
                            <td><strong>{{ $t->label() }}</strong><div class="small muted">{{ $t->note }}@if ($t->author) · by {{ $t->author->name }}@endif @if ($t->order)· <a href="{{ admin_url('orders/'.$t->order->number) }}">{{ $t->order->number }}</a>@endif</div></td>
                            <td class="num"><strong style="color:{{ $t->type === 'credit' ? '#0b774c' : '#b4232c' }}">{{ $t->type === 'credit' ? '+' : '−' }}{{ money($t->amount, $t->currency) }}</strong></td>
                            <td class="num">{{ money($t->balance_after, $t->currency) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">No wallet activity.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div style="display:grid;gap:24px;align-content:start">
        <section class="panel">
            <div class="panel-head"><h2>Profile</h2>@if (! $user->is_active)<span class="pill pill-red">Suspended</span>@elseif ($user->is_admin)<span class="pill">Admin</span>@else<span class="pill pill-green">Active</span>@endif</div>
            <div class="panel-body">
                <dl class="dl" style="grid-template-columns:100px 1fr">
                    <dt>Name</dt><dd>{{ $user->name }}</dd>
                    <dt>Email</dt><dd><a href="mailto:{{ $user->email }}">{{ $user->email }}</a></dd>
                    <dt>Phone</dt><dd>{{ $user->phone ?: '—' }}</dd>
                    <dt>Account</dt><dd>{{ ucfirst($user->account_type) }}</dd>
                    <dt>Company</dt><dd>{{ $user->company ?: '—' }}</dd>
                    <dt>GSTIN</dt><dd>{{ $user->gstin ?: '—' }}</dd>
                    <dt>Country</dt><dd>{{ config('countries.'.$user->country, $user->country ?: '—') }}</dd>
                    <dt>Joined</dt><dd>{{ $user->created_at->format('d M Y') }}</dd>
                    <dt>Email</dt><dd>{!! $user->email_verified_at ? '<span class="pill pill-green">Verified</span>' : '<span class="pill pill-amber">Not verified</span>' !!}</dd>
                    <dt>2-step</dt><dd>{!! $user->two_factor_enabled ? '<span class="pill pill-green">On</span>' : '<span class="pill pill-gray">Off</span>' !!}</dd>
                </dl>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head"><h2>Wallet</h2></div>
            <div class="panel-body" style="display:grid;gap:14px">
                <div class="wallet-totals">
                    <div><span>INR balance</span><strong>{{ money($user->wallet_inr, 'INR') }}</strong></div>
                    <div><span>USD balance</span><strong>{{ money($user->wallet_usd, 'USD') }}</strong></div>
                </div>
                <form method="POST" action="{{ admin_url('users/'.$user->id.'/wallet') }}" class="form-grid" style="grid-template-columns:1fr 1fr">
                    @csrf
                    <div class="field"><label for="type">Action</label><select id="type" name="type" class="input"><option value="credit">Add (credit)</option><option value="debit">Deduct (debit)</option></select></div>
                    <div class="field"><label for="currency">Currency</label><select id="currency" name="currency" class="input"><option>INR</option><option>USD</option></select></div>
                    <div class="field full"><label for="amount">Amount</label><input id="amount" type="number" step="0.01" min="1" name="amount" class="input" required></div>
                    <div class="field full"><label for="note">Reason (shown to the customer)</label><input id="note" name="note" class="input" required maxlength="190" placeholder="e.g. Bank transfer UTR 1234 / refund for JX2600012"></div>
                    <div class="field full"><button class="btn btn-outline btn-block" type="submit"><x-icon name="wallet" /> Record adjustment</button></div>
                </form>
                <p class="small muted mb-0">Manual credits do not create a tax invoice. For money received by bank transfer, prefer marking a wallet-recharge order as paid so an invoice is issued.</p>
            </div>
        </section>

        @if (! $user->is(auth()->user()))
            <form method="POST" action="{{ admin_url('users/'.$user->id) }}" onsubmit="return confirm('Delete this user permanently?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline btn-sm btn-block" style="color:#b4232c;border-color:#f6c7ca"><x-icon name="trash" /> Delete user</button>
            </form>
        @endif
    </div>
</div>
@endsection
