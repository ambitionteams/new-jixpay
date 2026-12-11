@extends('shop.layout')
@section('title',$track['title'])
@section('body')
<a href="/services">← All services</a>
<section class="track-head {{ $track['theme'] }}"><p class="kicker">{{ $track['title'] }}</p><h1>{{ $track['headline'] }}</h1><p class="lead">{{ $track['summary'] }}</p></section>
@if(isset($track['name']))
<div class="product-buy">@include('shop.product-art')<div><p class="kicker">{{ $track['title'] }} package</p><h2>{{ $track['name'] }}</h2>@if($plan)<p class="price">{{ session('currency','USD') }} {{ number_format($plan->{session('currency','USD')}/100,2) }} <small>· {{ $plan->period }}</small></p><form method="post" action="/cart">@csrf<input type="hidden" name="plan" value="{{ $plan->id }}"><button name="action" value="add">Add to cart</button></form>@else<a href="/pricing">View available packages →</a>@endif</div></div>
@endif
<div class="detail"><section><h2>When it fits</h2><p>{{ $track['fit'] ?? $track['summary'] }}</p></section><section><h2>Scope to discuss</h2><ul>@foreach($track['scope'] as $item)<li>{{ $item }}</li>@endforeach</ul></section><section><h2>What to bring</h2><p>{{ $track['inputs'] }}</p></section><section><h2>Review together</h2><p>{{ $track['review'] }}</p></section><section><h2>At handover</h2><p>{{ $track['handoff'] }}</p></section><section><h2>Start a brief</h2><p>Share your priorities and target date with the studio.</p><a href="/contact">Contact JixPay →</a></section></div>
@endsection
