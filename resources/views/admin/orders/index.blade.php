@extends('layouts.admin')
@section('title', 'Orders')
@section('actions')<a href="{{ admin_url('export/orders') }}" class="btn btn-outline btn-sm"><x-icon name="download" /> Export CSV</a>@endsection
@section('content')
<div class="filters" style="justify-content:space-between">
    <div class="seg-links">
        <a href="{{ admin_url('orders') }}" class="{{ request('status') ? '' : 'active' }}">All<span>{{ $counts->sum() }}</span></a>
        @foreach (\App\Models\Order::STATUSES as $s)<a href="{{ admin_url('orders?status='.$s) }}" class="{{ request('status') === $s ? 'active' : '' }}">{{ ucfirst($s) }}<span>{{ $counts[$s] ?? 0 }}</span></a>@endforeach
    </div>
    <form class="filters" method="GET">@if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif<input name="q" value="{{ request('q') }}" class="input" placeholder="Search order, plan, customer…"><button class="btn btn-outline btn-sm"><x-icon name="search" /> Search</button></form>
</div>
<section class="panel">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Order</th><th>Customer</th><th>Item</th><th>Invoice</th><th>Gateway</th><th>Status</th><th class="num">Total</th><th></th></tr></thead>
            <tbody>
            @forelse ($orders as $o)
                <tr>
                    <td><strong style="color:var(--ink)">{{ $o->number }}</strong><div class="small muted">{{ $o->created_at->format('d M Y, h:i A') }}</div></td>
                    <td>{{ $o->user?->name }}<div class="small muted">{{ $o->user?->email }}</div></td>
                    <td>{{ $o->item_name }}<div class="small muted">{{ $o->cycleLabel() }}</div></td>
                    <td>{{ $o->invoice_number ?: '—' }}</td>
                    <td>{{ $o->gateway ? ucfirst($o->gateway) : '—' }}</td>
                    <td>@include('account._status', ['status' => $o->status])</td>
                    <td class="num"><strong style="color:var(--ink)">{{ money($o->total, $o->currency) }}</strong></td>
                    <td class="num"><a href="{{ admin_url('orders/'.$o->number) }}" class="icon-btn" title="Open"><x-icon name="arrow-right" /></a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="empty">No orders found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
{{ $orders->links() }}
@endsection
