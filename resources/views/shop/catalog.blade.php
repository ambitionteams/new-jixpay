@extends('shop.layout')
@section('body')
<h1>Software & digital services</h1><p>Choose a service and billing period to build your order.</p><section class="grid">@forelse($plans as $plan)<article><small>{{ $plan->period }}</small><h2>{{ $plan->name }}</h2><p>{{ $plan->description }}</p><p>{{ session('currency','USD') }} {{ number_format($plan->{session('currency','USD')}/100,2) }}</p><form method="post" action="/cart">@csrf<input type="hidden" name="plan" value="{{ $plan->id }}"><button name="action" value="add">Add to cart</button></form></article>@empty<p>Packages are being prepared. <a href="/contact">Contact JixPay</a> for availability.</p>@endforelse</section>
@endsection
