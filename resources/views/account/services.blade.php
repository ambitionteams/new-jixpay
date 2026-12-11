@extends('layouts.app')
@section('title', 'My services')
@section('crumb', 'Overview')
@php $stateText = ['active' => 'Active', 'expiring' => 'Renews soon', 'expired' => 'Expired', 'lifetime' => 'Lifetime']; @endphp
@section('actions')<a href="{{ url('/pricing') }}" class="btn btn-primary btn-sm"><x-icon name="plus" /> Add a service</a>@endsection
@section('content')
<div class="seg-links fade-up">
    <a href="{{ url('/services') }}" class="{{ $filter === 'all' ? 'active' : '' }}">All<span>{{ $total }}</span></a>
    <a href="{{ url('/services?show=active') }}" class="{{ $filter === 'active' ? 'active' : '' }}">Active<span>{{ ($counts['active'] ?? 0) + ($counts['expiring'] ?? 0) + ($counts['lifetime'] ?? 0) }}</span></a>
    <a href="{{ url('/services?show=expiring') }}" class="{{ $filter === 'expiring' ? 'active' : '' }}">Renewing soon<span>{{ $counts['expiring'] ?? 0 }}</span></a>
    <a href="{{ url('/services?show=expired') }}" class="{{ $filter === 'expired' ? 'active' : '' }}">Expired<span>{{ $counts['expired'] ?? 0 }}</span></a>
</div>
<div class="panel fade-up" style="--d:.08s">
    @forelse ($items as $i)
        @include('account._service', ['i' => $i, 's' => $state($i), 'stateText' => $stateText])
    @empty
        <div class="app-empty"><span class="tile"><x-icon name="layers" /></span><strong>Nothing here</strong>{{ $total ? 'No services match this filter.' : 'Plans you buy appear here with their validity and renewal date.' }}<br><a href="{{ url('/pricing') }}" class="btn btn-primary btn-sm mt-1">Browse plans</a></div>
    @endforelse
</div>
<p class="small muted fade-up" style="--d:.12s;margin:0">Plans are prepaid — there is no auto-debit. Renew any time before the end date and the new period is added to your account. Need setup help? <a href="{{ url('/support') }}">Contact support</a>.</p>
@endsection
