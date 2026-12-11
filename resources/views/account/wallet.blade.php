@extends('layouts.app')
@section('title', 'Wallet')
@section('crumb', 'Billing')
@php
    $rate = $taxRate($currency);
    $min = (float) setting('wallet_min_'.strtolower($currency));
    $presets = $currency === 'INR' ? [1000, 2500, 5000, 10000] : [25, 50, 100, 250];
@endphp
@section('content')
        <div class="wallet-hero fade-up">
            <div class="wallet-balance">
                <span class="tile"><x-icon name="wallet" /></span>
                <div><small>Available balance</small><strong>{{ money($user->wallet_inr, 'INR') }}</strong>
                    @if ($user->wallet_usd > 0 || $currency === 'USD')<span>+ {{ money($user->wallet_usd, 'USD') }}</span>@endif</div>
            </div>
            <ul class="wallet-points">
                <li><x-icon name="check" /> {{ setting('tax_label') }} is charged once, on the recharge invoice</li>
                <li><x-icon name="check" /> Pay for any plan at checkout with one click</li>
                <li><x-icon name="check" /> Usable only on {{ setting('site_name') }}; not transferable or withdrawable as cash</li>
            </ul>
        </div>

        <div class="admin-grid main-side">
            <div class="panel fade-up" style="--d:.08s">
                <div class="panel-head"><h2>Wallet history</h2></div>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>Date</th><th>Details</th><th class="num">Amount</th><th class="num">Balance</th></tr></thead>
                        <tbody>
                        @forelse ($transactions as $t)
                            <tr>
                                <td>{{ $t->created_at->format('d M Y') }}<div class="small muted">{{ $t->created_at->format('h:i A') }}</div></td>
                                <td><strong style="color:var(--ink)">{{ $t->label() }}</strong>
                                    <div class="small muted">@if ($t->order)<a href="{{ url('/orders/'.$t->order->number) }}">{{ $t->order->invoice_number ?: $t->order->number }}</a>@endif {{ $t->source === 'purchase' ? $t->note : ($t->source === 'admin' ? $t->note : '') }}</div></td>
                                <td class="num"><strong style="color:{{ $t->type === 'credit' ? '#0b774c' : 'var(--ink)' }}">{{ $t->type === 'credit' ? '+' : '−' }}{{ money($t->amount, $t->currency) }}</strong></td>
                                <td class="num">{{ money($t->balance_after, $t->currency) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty">No wallet activity yet. Your recharges and purchases will appear here.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $transactions->links() }}
            </div>

            <aside class="fade-up" style="--d:.12s">
                <form method="POST" action="{{ url('/wallet/recharge') }}" class="card co-summary" data-recharge data-rate="{{ $rate }}" data-locale="{{ $currency === 'INR' ? 'en-IN' : 'en-US' }}" data-symbol="{{ $currency === 'INR' ? '₹' : '$' }}">
                    @csrf
                    <input type="hidden" name="currency" value="{{ $currency }}">
                    <h3>Recharge wallet</h3>
                    @error('amount')<div class="alert alert-error"><x-icon name="alert" /> <span>{{ $message }}</span></div>@enderror
                    <div class="preset-row">
                        @foreach ($presets as $p)<button type="button" class="chip" data-preset="{{ $p }}">{{ money($p, $currency) }}</button>@endforeach
                    </div>
                    <div class="field"><label for="amount">Amount to add ({{ $currency }})</label><input id="amount" type="number" name="amount" min="{{ $min }}" step="1" value="{{ old('amount', $presets[1]) }}" class="input" required></div>
                    <div class="summary-row"><span>Wallet credit</span><span data-r="credit">—</span></div>
                    <div class="summary-row"><span>{{ setting('tax_label') }} ({{ $rate }}%)</span><span data-r="tax">—</span></div>
                    <div class="summary-row total"><span>You pay</span><span data-r="total">—</span></div>
                    <button class="btn btn-primary btn-lg btn-block mt-1" type="submit"><x-icon name="lock" /> Continue to payment</button>
                    <p class="small muted mt-1 mb-0">Minimum {{ money($min, $currency) }}. You get a tax invoice for every recharge. Switch currency at the top right to recharge in {{ $currency === 'INR' ? 'USD' : 'INR' }}.</p>
                </form>
            </aside>
        </div>
@endsection
@push('scripts')
<script>
(function () {
    var f = document.querySelector('[data-recharge]');
    if (!f) return;
    var rate = parseFloat(f.dataset.rate) || 0, input = f.querySelector('#amount');
    var fmt = function (v) { return f.dataset.symbol + v.toLocaleString(f.dataset.locale, { minimumFractionDigits: v % 1 ? 2 : 0, maximumFractionDigits: 2 }); };
    var upd = function () {
        var a = Math.max(0, parseFloat(input.value) || 0), t = Math.round(a * rate) / 100;
        f.querySelector('[data-r="credit"]').textContent = fmt(a);
        f.querySelector('[data-r="tax"]').textContent = fmt(t);
        f.querySelector('[data-r="total"]').textContent = fmt(a + t);
    };
    f.querySelectorAll('[data-preset]').forEach(function (b) { b.addEventListener('click', function () { input.value = b.dataset.preset; upd(); }); });
    input.addEventListener('input', upd);
    upd();
})();
</script>
@endpush
