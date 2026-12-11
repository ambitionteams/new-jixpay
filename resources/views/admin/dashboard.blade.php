@extends('layouts.admin')
@section('title', 'Dashboard')
@section('actions')
    <a href="{{ admin_url('plans/create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" /> New plan</a>
@endsection

@php
    $rate = \App\Http\Controllers\Admin\DashboardController::USD_TO_INR;
    $max = max(1, $months->max(fn ($m) => $m['inr'] + $m['usd'] * $rate));
    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $statusColors = ['paid' => '#10a36b', 'pending' => '#e39b12', 'failed' => '#e2464f', 'cancelled' => '#94a3b8', 'refunded' => '#12b5e5'];
    $statusTotal = max(1, $statusCounts->sum());
    $acc = 0; $stops = [];
    foreach ($statusColors as $s => $c) { $n = $statusCounts[$s] ?? 0; if ($n) { $from = $acc; $acc += $n / $statusTotal * 100; $stops[] = "$c $from% $acc%"; } }
    $donut = $stops ? 'conic-gradient('.implode(', ', $stops).')' : 'conic-gradient(#e1e8f5 0 100%)';
    $catMax = max(1, $byCategory->max('value'));
    // Smooth area line for the revenue chart
    $pts = $months->values()->map(fn ($m, $i) => [round($i * (1000 / 11), 1), round(190 - ($m['inr'] + $m['usd'] * $rate) / $max * 170, 1)]);
    $line = $pts->map(fn ($p) => $p[0].','.$p[1])->implode(' ');
@endphp

@section('content')
{{-- Welcome banner --}}
<section class="welcome">
    <div>
        <span class="welcome-date"><x-icon name="calendar" /> {{ now()->format('l, d F Y') }}</span>
        <h2>{{ $greeting }}, {{ auth()->user()->name }} 👋</h2>
        <p>Today: <strong>{{ money($stats['today_inr'], 'INR') }}</strong>@if ($stats['today_usd'] > 0) + <strong>{{ money($stats['today_usd'], 'USD') }}</strong>@endif collected · {{ $stats['pending_orders'] }} orders awaiting payment · {{ $stats['new_enquiries'] }} new enquiries</p>
    </div>
    <div class="welcome-actions">
        <a href="{{ admin_url('orders?status=pending') }}" class="btn btn-white btn-sm"><x-icon name="receipt" /> Pending orders</a>
        <a href="{{ admin_url('export/orders') }}" class="btn btn-ghost-white btn-sm"><x-icon name="download" /> Export orders</a>
        <a href="{{ url('/') }}" target="_blank" class="btn btn-ghost-white btn-sm"><x-icon name="external" /> View website</a>
    </div>
</section>

{{-- KPIs --}}
<div class="admin-grid cols-4">
    <div class="kpi-card dark">
        <span class="tile"><x-icon name="trending" /></span>
        <div><div class="label">This month</div><div class="value">{{ money($stats['month_total'], 'INR') }}</div>
            <div class="sub">@if ($stats['growth'] !== null)<span class="trend {{ $stats['growth'] >= 0 ? 'up' : 'down' }}">{{ $stats['growth'] >= 0 ? '▲' : '▼' }} {{ abs($stats['growth']) }}%</span> vs last month @else Combined INR + USD @endif</div></div>
    </div>
    <div class="kpi-card">
        <span class="tile"><x-icon name="wallet" /></span>
        <div><div class="label">Total revenue</div><div class="value">{{ money($stats['revenue_inr'], 'INR') }}</div><div class="sub">+ {{ money($stats['revenue_usd'], 'USD') }} international</div></div>
    </div>
    <div class="kpi-card">
        <span class="tile"><x-icon name="receipt" /></span>
        <div><div class="label">Paid orders</div><div class="value">{{ $stats['paid_orders'] }}</div><div class="sub">{{ $stats['conversion'] }}% checkout conversion · avg {{ money($stats['avg_order'], 'INR') }}</div></div>
    </div>
    <div class="kpi-card">
        <span class="tile"><x-icon name="users" /></span>
        <div><div class="label">Customers</div><div class="value">{{ $stats['customers'] }}</div><div class="sub">+{{ $stats['new_customers'] }} this month · {{ $stats['business_customers'] }} business</div></div>
    </div>
</div>

<div class="admin-grid cols-4 mini-kpis">
    <a href="{{ admin_url('orders?status=paid') }}" class="mini-kpi"><x-icon name="refresh" /><div><strong>{{ $stats['active_subscriptions'] }}</strong><span>Active subscriptions</span></div></a>
    <a href="{{ admin_url('orders?status=pending') }}" class="mini-kpi"><x-icon name="clock" /><div><strong>{{ $stats['pending_orders'] }}</strong><span>Awaiting payment</span></div></a>
    <a href="{{ admin_url('enquiries?status=new') }}" class="mini-kpi"><x-icon name="inbox" /><div><strong>{{ $stats['new_enquiries'] }}</strong><span>New enquiries</span></div></a>
    <a href="{{ admin_url('plans') }}" class="mini-kpi"><x-icon name="tag" /><div><strong>{{ $stats['active_plans'] }}</strong><span>Live plans</span></div></a>
</div>

{{-- Revenue chart + status --}}
<div class="admin-grid main-side">
    <section class="panel">
        <div class="panel-head"><h2>Revenue — last 12 months</h2><span class="pill">INR + USD (≈ ₹{{ $rate }}/$)</span></div>
        <div class="panel-body">
            <div class="area-chart">
                <svg viewBox="0 0 1000 200" preserveAspectRatio="none" aria-hidden="true">
                    <defs><linearGradient id="rev" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#0b57f0" stop-opacity=".35"/><stop offset="1" stop-color="#0b57f0" stop-opacity="0"/></linearGradient></defs>
                    @foreach ([40, 90, 140, 190] as $y)<line x1="0" x2="1000" y1="{{ $y }}" y2="{{ $y }}" stroke="#e1e8f5" stroke-dasharray="4 6"/>@endforeach
                    <polygon points="0,200 {{ $line }} 1000,200" fill="url(#rev)"/>
                    <polyline points="{{ $line }}" fill="none" stroke="#0b57f0" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
                </svg>
                <div class="area-points">
                    @foreach ($months as $i => $m)
                        <div class="area-col" title="{{ $m['label'] }} {{ $m['year'] }}: {{ money($m['inr'], 'INR') }} + {{ money($m['usd'], 'USD') }} · {{ $m['count'] }} orders">
                            <span class="dot-pt" style="bottom: {{ round(($m['inr'] + $m['usd'] * $rate) / $max * 85) }}%"></span>
                            <small>{{ $m['label'] }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="chart-legend"><span><i style="background:#0b57f0"></i> Paid revenue</span><span class="muted small">Hover a month for exact amounts and order count</span></div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head"><h2>Orders by status</h2><a href="{{ admin_url('orders') }}" class="link-arrow small">All orders <x-icon name="arrow-right" /></a></div>
        <div class="panel-body donut-wrap">
            <div class="donut" style="background: {{ $donut }}"><div><strong>{{ $statusCounts->sum() }}</strong><span>orders</span></div></div>
            <ul class="legend">
                @foreach ($statusColors as $s => $c)
                    <li><i style="background: {{ $c }}"></i> {{ ucfirst($s) }} <strong>{{ $statusCounts[$s] ?? 0 }}</strong></li>
                @endforeach
            </ul>
        </div>
        <div class="panel-head" style="border-top:1px solid var(--line-2)"><h2>Payment gateways</h2><a href="{{ admin_url('settings') }}" class="link-arrow small">Configure <x-icon name="arrow-right" /></a></div>
        <div class="panel-body" style="display:grid;gap:10px">
            @foreach ($gateways as $name => $g)
                <div class="gw-row"><span class="gw-dot {{ $g['on'] ? 'on' : '' }}"></span><strong>{{ $name }}</strong><span class="pill {{ $g['on'] ? 'pill-green' : 'pill-gray' }}">{{ $g['on'] ? 'Active · '.ucfirst($g['mode']) : 'Not configured' }}</span></div>
            @endforeach
        </div>
    </section>
</div>

{{-- Category, renewals, wallets --}}
<div class="admin-grid cols-3">
    <section class="panel">
        <div class="panel-head"><h2>Revenue by solution</h2></div>
        <div class="panel-body" style="display:grid;gap:16px">
            @foreach ($byCategory as $c)
                <div>
                    <div class="bar-row"><span><x-icon :name="$c['icon']" /> {{ $c['name'] }}</span><strong>{{ money($c['value'], 'INR') }}</strong></div>
                    <div class="progress"><i style="width: {{ round($c['value'] / $catMax * 100) }}%"></i></div>
                    <div class="small muted" style="margin-top:4px">{{ $c['count'] }} paid orders</div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="panel">
        <div class="panel-head"><h2>Renewals due (15 days)</h2><span class="pill pill-amber">{{ $expiring->count() }}</span></div>
        <div class="panel-body" style="display:grid;gap:12px">
            @forelse ($expiring as $o)
                <a href="{{ admin_url('orders/'.$o->number) }}" class="renewal">
                    <span class="days">{{ max(0, (int) now()->diffInDays($o->service_ends_at, false)) }}<small>days</small></span>
                    <div><strong>{{ $o->user?->name }}</strong><span>{{ $o->item_name }}</span></div>
                </a>
            @empty
                <div class="empty-mini"><x-icon name="check-circle" /> No plans expiring in the next 15 days. Send renewal reminders from here when they appear.</div>
            @endforelse
        </div>
    </section>

    <section class="panel">
        <div class="panel-head"><h2>Customer wallets</h2><a href="{{ admin_url('users') }}" class="link-arrow small">Users <x-icon name="arrow-right" /></a></div>
        <div class="panel-body" style="display:grid;gap:14px">
            <div class="wallet-totals">
                <div><span>Held in wallets</span><strong>{{ money($wallet['inr'], 'INR') }}</strong>@if ($wallet['usd'] > 0)<small>+ {{ money($wallet['usd'], 'USD') }}</small>@endif</div>
                <div><span>Recharged this month</span><strong>{{ money($wallet['recharged'], 'INR') }}</strong></div>
            </div>
            @forelse ($wallet['recent'] as $t)
                <a href="{{ admin_url('users/'.$t->user_id) }}" class="renewal">
                    <span class="days {{ $t->type === 'credit' ? 'in' : 'out' }}">{{ $t->type === 'credit' ? '+' : '−' }}<small>{{ $t->currency }}</small></span>
                    <div><strong>{{ $t->user?->name }} · {{ money($t->amount, $t->currency) }}</strong><span>{{ $t->label() }} · {{ $t->created_at->format('d M, h:i A') }}</span></div>
                </a>
            @empty
                <div class="empty-mini"><x-icon name="wallet" /> No wallet activity yet. Customers recharge from My account → Wallet.</div>
            @endforelse
        </div>
    </section>
</div>

{{-- Recent activity --}}
<div class="admin-grid main-side">
    <section class="panel">
        <div class="panel-head"><h2>Recent orders</h2><div class="actions"><a href="{{ admin_url('export/orders') }}" class="btn btn-outline btn-sm"><x-icon name="download" /> CSV</a><a href="{{ admin_url('orders') }}" class="btn btn-outline btn-sm">View all</a></div></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Order</th><th>Customer</th><th>Item</th><th>Status</th><th class="num">Total</th></tr></thead>
                <tbody>
                @forelse ($recentOrders as $o)
                    <tr>
                        <td><a href="{{ admin_url('orders/'.$o->number) }}"><strong>{{ $o->number }}</strong></a><div class="small muted">{{ $o->created_at->diffForHumans() }}</div></td>
                        <td>{{ $o->user?->name }}<div class="small muted">{{ $o->user?->email }}</div></td>
                        <td>{{ $o->item_name }}<div class="small muted">{{ $o->cycleLabel() }}</div></td>
                        <td>@include('account._status', ['status' => $o->status])</td>
                        <td class="num"><strong style="color:var(--ink)">{{ money($o->total, $o->currency) }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">No orders yet. Orders appear here as soon as customers check out.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="admin-grid" style="align-content:start">
        <section class="panel">
            <div class="panel-head"><h2>Latest enquiries</h2><a href="{{ admin_url('enquiries') }}" class="link-arrow small">All <x-icon name="arrow-right" /></a></div>
            <div class="panel-body" style="display:grid;gap:14px">
                @forelse ($recentEnquiries as $e)
                    <a href="{{ admin_url('enquiries/'.$e->id) }}" class="feature-row" style="color:inherit;align-items:center">
                        <span class="tile" style="width:38px;height:38px"><x-icon name="message" /></span>
                        <div style="flex:1;min-width:0"><strong style="color:var(--ink);display:block">{{ $e->name }}</strong><span class="small muted">{{ $e->interest }} · {{ $e->created_at->diffForHumans() }}</span></div>
                        @if ($e->status === 'new')<span class="pill">New</span>@endif
                    </a>
                @empty
                    <p class="muted mb-0">No enquiries yet.</p>
                @endforelse
            </div>
        </section>
        <section class="panel">
            <div class="panel-head"><h2>New customers</h2><a href="{{ admin_url('users?role=customer') }}" class="link-arrow small">All <x-icon name="arrow-right" /></a></div>
            <div class="panel-body" style="display:grid;gap:12px">
                @forelse ($recentCustomers as $c)
                    <a href="{{ admin_url('users/'.$c->id) }}" class="feature-row" style="color:inherit;align-items:center">
                        <span class="avatar-initial">{{ strtoupper(mb_substr($c->name, 0, 1)) }}</span>
                        <div style="flex:1;min-width:0"><strong style="color:var(--ink);display:block">{{ $c->name }}</strong><span class="small muted">{{ $c->account_type === 'business' ? ($c->company ?: 'Business') : 'Personal' }} · {{ $c->orders_count }} orders</span></div>
                    </a>
                @empty
                    <p class="muted mb-0">No customers yet.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>

{{-- Top sellers + quick links --}}
<div class="admin-grid main-side">
    <section class="panel">
        <div class="panel-head"><h2>Top-selling plans</h2></div>
        <div class="panel-body" style="display:grid;gap:12px">
            @forelse ($topPlans as $i => $p)
                <div class="bar-row"><span><b class="rank">{{ $i + 1 }}</b> {{ $p->item_name }}</span><strong>{{ $p->sales }} sales</strong></div>
                <div class="progress"><i style="width: {{ round($p->sales / max(1, $topPlans->max('sales')) * 100) }}%"></i></div>
            @empty
                <p class="muted mb-0">Sales by plan will appear after the first paid order.</p>
            @endforelse
        </div>
    </section>
    <div class="quick-grid">
        @foreach ([['plans', 'tag', 'Edit prices'], ['pages', 'file', 'Edit policies'], ['settings', 'card', 'Gateways'], ['categories', 'layers', 'Categories'], ['export/customers', 'download', 'Export customers'], ['export/enquiries', 'inbox', 'Export enquiries']] as [$href, $icon, $t])
            <a href="{{ admin_url($href) }}" class="quick"><x-icon :name="$icon" /> {{ $t }}</a>
        @endforeach
    </div>
</div>
@endsection
