@extends('layouts.app')
@section('title', 'Orders')
@section('crumb', 'Overview')
@php $tabs = ['' => 'All', 'paid' => 'Paid', 'pending' => 'Pending', 'failed' => 'Failed', 'cancelled' => 'Cancelled', 'refunded' => 'Refunded']; @endphp
@section('content')
<div class="seg-links fade-up">
    @foreach ($tabs as $key => $label)
        @continue($key !== '' && empty($counts[$key]) && $status !== $key)
        <a href="{{ url('/orders'.($key ? '?status='.$key : '')) }}" class="{{ (string) $status === $key ? 'active' : '' }}">{{ $label }}<span>{{ $key ? ($counts[$key] ?? 0) : $counts->sum() }}</span></a>
    @endforeach
</div>
<div class="panel fade-up" style="--d:.08s">
    @include('account._orders-table', ['orders' => $orders])
</div>
{{ $orders->links() }}
@endsection
