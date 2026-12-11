@extends('layouts.admin')
@section('title', 'Users')
@section('actions')
    <a href="{{ admin_url('export/customers') }}" class="btn btn-outline btn-sm"><x-icon name="download" /> Export CSV</a>
    <a href="{{ admin_url('users/create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" /> Add user</a>
@endsection
@section('content')
<div class="seg-links">
    @foreach (['' => ['All', $counts['all']], 'customer' => ['Customers', $counts['customer']], 'business' => ['Business', $counts['business']], 'admin' => ['Admins', $counts['admin']], 'suspended' => ['Suspended', $counts['suspended']]] as $key => [$label, $n])
        <a href="{{ admin_url('users'.($key ? '?role='.$key : '')) }}" class="{{ request('role', '') === $key ? 'active' : '' }}">{{ $label }} <span>{{ $n }}</span></a>
    @endforeach
</div>
<form class="filters" method="GET">
    @if (request('role'))<input type="hidden" name="role" value="{{ request('role') }}">@endif
    <input name="q" value="{{ request('q') }}" class="input" placeholder="Search name, email, phone, company or GSTIN"><button class="btn btn-outline btn-sm"><x-icon name="search" /> Search</button>
</form>
<section class="panel">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>User</th><th>Account</th><th>Phone</th><th>Joined</th><th class="num">Orders</th><th class="num">Paid</th><th class="num">Wallet</th><th></th></tr></thead>
            <tbody>
            @forelse ($users as $u)
                <tr>
                    <td><a href="{{ admin_url('users/'.$u->id) }}"><strong style="color:var(--ink)">{{ $u->name }}</strong></a>
                        @if ($u->is_admin)<span class="pill">Admin</span>@endif @if (! $u->is_active)<span class="pill pill-red">Suspended</span>@endif
                        <div class="small muted">{{ $u->email }}</div></td>
                    <td>@if ($u->account_type === 'business')<span class="pill">Business</span> {{ $u->company }}@if ($u->gstin)<div class="small muted">{{ $u->gstin }}</div>@endif @else<span class="pill pill-gray">Personal</span>@endif</td>
                    <td>{{ $u->phone ?: '—' }}</td>
                    <td>{{ $u->created_at->format('d M Y') }}</td>
                    <td class="num">{{ $u->orders_count }}</td>
                    <td class="num">{{ money($u->paid_inr ?? 0, 'INR') }}@if ($u->paid_usd > 0)<div class="small muted">{{ money($u->paid_usd, 'USD') }}</div>@endif</td>
                    <td class="num">{{ money($u->wallet_inr, 'INR') }}@if ($u->wallet_usd > 0)<div class="small muted">{{ money($u->wallet_usd, 'USD') }}</div>@endif</td>
                    <td class="num" style="white-space:nowrap"><a href="{{ admin_url('users/'.$u->id.'/edit') }}" class="icon-btn" title="Edit"><x-icon name="edit" /></a><a href="{{ admin_url('users/'.$u->id) }}" class="icon-btn" title="Open"><x-icon name="arrow-right" /></a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="empty">No users found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
{{ $users->links() }}
@endsection
