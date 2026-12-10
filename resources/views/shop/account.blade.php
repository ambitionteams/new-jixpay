@extends('shop.layout')
@section('body')
<h1>Your account</h1><h2>Orders</h2>@forelse($orders as $order)<p><a href="/orders/{{ $order->id }}">Order #{{ $order->id }}</a> · {{ $order->status }} · {{ $order->currency }} {{ number_format($order->total/100,2) }}</p>@empty<p>No orders yet.</p>@endforelse<h2>Service credits</h2>@forelse($balances as $balance)<p>{{ $balance->currency }} {{ number_format($balance->balance/100,2) }}</p>@empty<p>No service credits.</p>@endforelse @if(auth()->user()->admin)<a href="/admin">Administration</a>@endif<form method="post" action="/logout">@csrf<button>Sign out</button></form>
@endsection
