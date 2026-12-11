@extends('layouts.admin')
@section('title', 'Order '.$order->number)
@section('crumb', 'Orders')
@section('actions')<a href="{{ url('/orders/'.$order->number.'/invoice') }}" target="_blank" class="btn btn-outline btn-sm"><x-icon name="printer" /> Invoice</a>@endsection
@php $b = $order->billing; @endphp
@section('content')
<div class="admin-grid main-side">
    <div class="admin-grid">
        <section class="panel">
            <div class="panel-head"><h2>{{ $order->item_name }}</h2>@include('account._status', ['status' => $order->status])</div>
            <div class="panel-body">
                <dl class="dl">
                    <dt>Order number</dt><dd>{{ $order->number }} @if ($order->isTopup())<span class="pill">Wallet recharge</span>@endif</dd>
                    <dt>Invoice number</dt><dd>{{ $order->invoice_number ?: '— (issued on payment)' }}</dd>
                    <dt>Created</dt><dd>{{ $order->created_at->format('d M Y, h:i A') }}</dd>
                    <dt>Billing cycle</dt><dd>{{ $order->cycleLabel() }}</dd>
                    <dt>Subtotal</dt><dd>{{ money($order->subtotal, $order->currency) }}</dd>
                    <dt>{{ setting('tax_label') }} ({{ (float) $order->tax_rate }}%)</dt><dd>{{ money($order->tax, $order->currency) }}</dd>
                    <dt>Total</dt><dd style="font-size:1.2rem">{{ money($order->total, $order->currency) }}</dd>
                    <dt>Gateway</dt><dd>{{ $order->gateway ? ucfirst($order->gateway) : '—' }}</dd>
                    <dt>Gateway order ID</dt><dd><span class="code">{{ $order->gateway_order_id ?: '—' }}</span></dd>
                    <dt>Payment ID</dt><dd><span class="code">{{ $order->gateway_payment_id ?: '—' }}</span></dd>
                    <dt>Paid at</dt><dd>{{ $order->paid_at?->format('d M Y, h:i A') ?? '—' }}</dd>
                    <dt>Service ends</dt><dd>{{ $order->service_ends_at?->format('d M Y') ?? ($order->cycle === 'one_time' ? 'One-time' : '—') }}</dd>
                </dl>
            </div>
        </section>
        @if ($order->items->isNotEmpty())
        <section class="panel">
            <div class="panel-head"><h2>Items</h2><span class="small muted">{{ $order->items->count() }} {{ \Illuminate\Support\Str::plural('plan', $order->items->count()) }}</span></div>
            <div class="table-wrap"><table class="table">
                <thead><tr><th>Plan</th><th>Billing</th><th>Valid until</th><th class="num">Amount</th></tr></thead>
                <tbody>@foreach ($order->items as $item)<tr><td><strong style="color:var(--ink)">{{ $item->name }}</strong></td><td>{{ $item->cycleLabel() }}</td><td>{{ $item->service_ends_at?->format('d M Y') ?? ($item->cycle === 'one_time' ? 'One-time' : '—') }}</td><td class="num">{{ money($item->amount, $order->currency) }}</td></tr>@endforeach</tbody>
            </table></div>
        </section>
        @endif
        <section class="panel">
            <div class="panel-head"><h2>Billing details</h2></div>
            <div class="panel-body">
                <dl class="dl">
                    <dt>Name</dt><dd>{{ $b['name'] ?? '' }}</dd>
                    <dt>Company</dt><dd>{{ $b['company'] ?? '—' }}</dd>
                    <dt>Email</dt><dd><a href="mailto:{{ $b['email'] ?? '' }}">{{ $b['email'] ?? '' }}</a></dd>
                    <dt>Phone</dt><dd>{{ $b['phone'] ?? '' }}</dd>
                    <dt>Address</dt><dd>{{ $b['address'] ?? '' }}, {{ $b['city'] ?? '' }}, {{ $b['state'] ?? '' }} {{ $b['postal_code'] ?? '' }}, {{ config('countries.'.($b['country'] ?? ''), $b['country'] ?? '') }}</dd>
                    <dt>GSTIN</dt><dd>{{ $b['gstin'] ?? '' ?: '—' }}</dd>
                </dl>
            </div>
        </section>
    </div>
    <div class="admin-grid" style="align-content:start">
        <form method="POST" action="{{ admin_url('orders/'.$order->number) }}" class="panel">
            @csrf @method('PUT')
            <div class="panel-head"><h2>Update order</h2></div>
            <div class="panel-body" style="display:grid;gap:16px">
                <div class="field"><label for="status">Status</label><select id="status" name="status" class="input">@foreach (\App\Models\Order::STATUSES as $s)<option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>@endforeach</select><div class="hint">Mark as paid only after confirming the money in your gateway dashboard or bank account.</div></div>
                <div class="field"><label for="gateway_payment_id">Payment reference</label><input id="gateway_payment_id" name="gateway_payment_id" class="input" value="{{ $order->gateway_payment_id }}" placeholder="UTR / transaction ID"></div>
                <div class="field"><label for="admin_notes">Internal notes</label><textarea id="admin_notes" name="admin_notes" class="input" rows="5">{{ $order->admin_notes }}</textarea></div>
                <button class="btn btn-primary btn-block">Save</button>
            </div>
        </form>
        <section class="panel">
            <div class="panel-head"><h2>Customer</h2></div>
            <div class="panel-body">
                <div class="feature-row" style="align-items:center"><span class="tile"><x-icon name="user" /></span><div><strong style="color:var(--ink)">{{ $order->user?->name }}</strong><div class="small muted">{{ $order->user?->email }}</div></div></div>
                @if ($order->user)<a href="{{ admin_url('users/'.$order->user->id) }}" class="btn btn-outline btn-sm btn-block mt-1">View customer</a>@endif
            </div>
        </section>
    </div>
</div>
@endsection
