@extends('shop.layout')
@section('body')
<h1>Order #{{ $order->id }}</h1><p>{{ ucfirst($order->status) }} · {{ $order->created_at }}</p><article><h2>Billing statement</h2>@foreach(json_decode($order->billing,true) as $value)<div>{{ $value }}</div>@endforeach<hr>@foreach(json_decode($order->items) as $item)<p>{{ $item->name }} · {{ $item->period }} · {{ $order->currency }} {{ number_format($item->amount/100,2) }}</p>@endforeach<strong>Total {{ $order->currency }} {{ number_format($order->total/100,2) }}</strong></article>
@if($order->status==='pending') @foreach(['stripe','dodo'] as $provider)
@if(DB::table('settings')->where('name',$provider.'_test_key')->exists())
<form method="post" action="/orders/{{ $order->id }}/pay/{{ $provider }}">@csrf<button>Test checkout with {{ ucfirst($provider) }}</button></form>
@endif @endforeach @endif
@if($order->status==='pending' && DB::table('credits')->where('user_id',auth()->id())->where('currency',$order->currency)->sum('amount') >= $order->total)
<form method="post" action="/orders/{{ $order->id }}/credits">@csrf<button>Pay with service credits</button></form>
@endif
@if(DB::table('invoices')->where('order_id',$order->id)->exists())<a href="/invoices/{{ $order->id }}">View printable invoice</a>@endif
@endsection
