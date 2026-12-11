@extends('layouts.admin')
@section('title', 'Plans & Pricing')
@section('crumb', 'Catalogue')
@section('actions')<a href="{{ admin_url('plans/create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" /> New plan</a>@endsection
@section('content')
<div class="filters">
    <div class="seg-links">
        <a href="{{ admin_url('plans') }}" class="{{ request('category') ? '' : 'active' }}">All</a>
        @foreach ($categories as $c)<a href="{{ admin_url('plans?category='.$c->id) }}" class="{{ (int) request('category') === $c->id ? 'active' : '' }}">{{ $c->name }}</a>@endforeach
    </div>
</div>
<section class="panel">
    <div class="panel-head"><h2>{{ $plans->count() }} plans</h2><span class="small muted">Prices shown are what customers pay before tax. Changes apply instantly to the website.</span></div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Plan</th><th>Category</th><th>Billing</th><th>Monthly / one-time</th><th>Yearly</th><th>Status</th><th class="num">Actions</th></tr></thead>
            <tbody>
            @forelse ($plans as $p)
                <tr>
                    <td><strong style="color:var(--ink)">{{ $p->name }}</strong> @if ($p->is_popular)<span class="pill">Popular</span>@endif<div class="small muted">/{{ $p->slug }}</div></td>
                    <td>{{ $p->category->name }}</td>
                    <td>{{ $p->isSubscription() ? 'Subscription' : 'One-time' }}</td>
                    <td class="price-cell"><strong>{{ money($p->price_inr, 'INR') }}</strong><span>{{ money($p->price_usd, 'USD') }}</span></td>
                    <td class="price-cell">@if ($p->yearly_price_inr)<strong>{{ money($p->yearly_price_inr, 'INR') }}</strong><span>{{ money($p->yearly_price_usd, 'USD') }} · save {{ $p->yearlySaving() }}%</span>@else<span>—</span>@endif</td>
                    <td>
                        <form method="POST" action="{{ admin_url('plans/'.$p->id.'/toggle') }}">@csrf @method('PATCH')<button class="pill {{ $p->is_active ? 'pill-green' : 'pill-gray' }}" style="border:0;cursor:pointer" title="Click to {{ $p->is_active ? 'hide' : 'show' }}">{{ $p->is_active ? 'Visible' : 'Hidden' }}</button></form>
                    </td>
                    <td class="num"><span class="actions">
                        <a href="{{ url('/checkout/'.$p->slug) }}" class="icon-btn" title="Preview checkout" target="_blank"><x-icon name="eye" /></a>
                        <a href="{{ admin_url('plans/'.$p->id.'/edit') }}" class="icon-btn" title="Edit"><x-icon name="edit" /></a>
                        <form method="POST" action="{{ admin_url('plans/'.$p->id) }}" data-confirm="Delete {{ $p->name }}? Existing orders keep their details.">@csrf @method('DELETE')<button class="icon-btn danger" title="Delete"><x-icon name="trash" /></button></form>
                    </span></td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">No plans yet. <a href="{{ admin_url('plans/create') }}">Create the first plan</a>.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
