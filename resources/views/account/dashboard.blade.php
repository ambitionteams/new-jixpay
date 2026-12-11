@extends('layouts.app')
@section('title', 'Dashboard')
@section('crumb', 'Overview')
@php
    $me = auth()->user();
    $hour = (int) now()->format('G');
    $greet = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $first = explode(' ', trim($me->name))[0];
    $pending = $orders->whereIn('status', ['pending', 'failed']);
    $next = $active->whereNotNull('service_ends_at')->sortBy('service_ends_at')->first();
    $state = fn ($i) => ! $i->service_ends_at ? 'lifetime' : ($i->service_ends_at->isPast() ? 'expired' : ($i->service_ends_at->lte(now()->addDays(15)) ? 'expiring' : 'active'));
    $stateText = ['active' => 'Active', 'expiring' => 'Renews soon', 'expired' => 'Expired', 'lifetime' => 'Lifetime'];
@endphp
@section('actions')
    <a href="{{ url('/pricing') }}" class="btn btn-primary btn-sm app-hide-sm"><x-icon name="plus" /> New service</a>
@endsection
@section('content')
<div class="app-hero fade-up">
    <div>
        <h2>{{ $greet }}, {{ $first }} 👋</h2>
        <p>{{ $active->count() ? 'You have '.$active->count().' active '.\Illuminate\Support\Str::plural('service', $active->count()).'.' : 'Welcome to your client portal.' }}
            @if ($pending->count()) {{ $pending->count() }} {{ \Illuminate\Support\Str::plural('order', $pending->count()) }} {{ $pending->count() > 1 ? 'are' : 'is' }} awaiting payment. @endif</p>
    </div>
    <div class="app-hero-actions">
        <a href="{{ url('/pricing') }}" class="btn btn-white btn-sm"><x-icon name="plus" /> Buy a plan</a>
        <a href="{{ url('/invoices') }}" class="btn btn-glass btn-sm"><x-icon name="download" /> Invoices</a>
    </div>
</div>

<div class="admin-grid cols-4">
    <a href="{{ url('/services') }}" class="stat fade-up" style="--d:.05s">
        <div class="stat-top"><span>Active services</span><x-icon name="layers" /></div>
        <strong>{{ $active->count() }}</strong>
        <small>{{ $services->count() }} purchased in total</small>
    </a>
    @if (\App\Support\Wallet::enabled())
        <a href="{{ url('/wallet') }}" class="stat fade-up" style="--d:.1s">
            <div class="stat-top"><span>Wallet balance</span><x-icon name="wallet" class="icon green" /></div>
            <strong>{{ money($me->wallet_inr, 'INR') }}</strong>
            <small>{{ $me->wallet_usd > 0 ? '+ '.money($me->wallet_usd, 'USD').' · ' : '' }}No {{ setting('tax_label') }} on wallet purchases</small>
        </a>
    @else
        <a href="{{ url('/orders') }}" class="stat fade-up" style="--d:.1s">
            <div class="stat-top"><span>Total orders</span><x-icon name="receipt" class="icon green" /></div>
            <strong>{{ $orders->count() }}</strong><small>All time</small>
        </a>
    @endif
    <a href="{{ url('/orders?status=pending') }}" class="stat fade-up" style="--d:.15s">
        <div class="stat-top"><span>Awaiting payment</span><x-icon name="clock" class="icon amber" /></div>
        <strong>{{ $pending->count() }}</strong>
        <small>{{ $pending->count() ? money($pending->first()->total, $pending->first()->currency).' due on '.$pending->first()->number : 'Nothing due — all clear' }}</small>
    </a>
    <a href="{{ url('/services') }}" class="stat fade-up" style="--d:.2s">
        <div class="stat-top"><span>Next renewal</span><x-icon name="calendar" class="icon violet" /></div>
        <strong>{{ $next ? $next->service_ends_at->format('d M Y') : '—' }}</strong>
        <small>{{ $next ? $next->name.' · in '.max(0, (int) now()->diffInDays($next->service_ends_at)).' days' : 'No upcoming renewals' }}</small>
    </a>
</div>

<div class="admin-grid main-side">
    <div class="panel fade-up" style="--d:.25s">
        <div class="panel-head"><h2>My services</h2><a href="{{ url('/services') }}" class="small" style="font-weight:600">View all →</a></div>
        @forelse ($services->take(5) as $i)
            @include('account._service', ['i' => $i, 's' => $state($i), 'stateText' => $stateText])
        @empty
            <div class="app-empty"><span class="tile"><x-icon name="layers" /></span><strong>No services yet</strong>Pick a CRM, HRMS, website or SEO plan to get started.<br><a href="{{ url('/pricing') }}" class="btn btn-primary btn-sm mt-1">Browse plans</a></div>
        @endforelse
    </div>

    <div style="display:grid;gap:24px;align-content:start">
        <div class="panel fade-up" style="--d:.3s">
            <div class="panel-head"><h2>Quick actions</h2></div>
            <div class="panel-body quick-grid">
                <a href="{{ url('/pricing') }}" class="quick"><x-icon name="plus" /> Buy a plan</a>
                @if (\App\Support\Wallet::enabled())<a href="{{ url('/wallet') }}" class="quick"><x-icon name="wallet" /> Add money</a>@endif
                <a href="{{ url('/invoices') }}" class="quick"><x-icon name="download" /> Invoices</a>
                <a href="{{ url('/support') }}" class="quick"><x-icon name="headset" /> Get help</a>
            </div>
        </div>
        <div class="panel fade-up" style="--d:.35s">
            <div class="panel-head"><h2>Account security</h2><a href="{{ url('/settings') }}#security" class="small" style="font-weight:600">Manage</a></div>
            <div class="sec-row"><span class="tile"><x-icon name="mail" /></span><div><strong>Email</strong><span>{{ $me->email }}</span></div><span class="on-badge on">Verified</span></div>
            <div class="sec-row"><span class="tile"><x-icon name="shield" /></span><div><strong>2-step sign-in</strong><span>Email code at every sign-in</span></div><span class="on-badge {{ $me->two_factor_enabled ? 'on' : 'off' }}">{{ $me->two_factor_enabled ? 'On' : 'Off' }}</span></div>
        </div>
    </div>
</div>

<div class="panel fade-up" style="--d:.4s">
    <div class="panel-head"><h2>Recent orders</h2><a href="{{ url('/orders') }}" class="small" style="font-weight:600">All orders →</a></div>
    @include('account._orders-table', ['orders' => $orders->take(6)])
</div>
@endsection
