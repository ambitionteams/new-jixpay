@extends('shop.layout')
@section('title',$track['title'])
@section('body')
<a href="/services">← All services</a>
<section class="track-head {{ $track['theme'] }}"><p class="kicker">{{ $track['title'] }}</p><h1>{{ $track['headline'] }}</h1><p class="lead">{{ $track['summary'] }}</p></section>
<div class="detail"><section><h2>When it fits</h2><p>{{ $track['fit'] }}</p></section><section><h2>Scope to discuss</h2><ul>@foreach($track['scope'] as $item)<li>{{ $item }}</li>@endforeach</ul></section><section><h2>What to bring</h2><p>{{ $track['inputs'] }}</p></section><section><h2>Review together</h2><p>{{ $track['review'] }}</p></section><section><h2>At handover</h2><p>{{ $track['handoff'] }}</p></section><section><h2>Start a brief</h2><p>Share your priorities and target date with the studio.</p><a href="/contact">Contact JixPay →</a></section></div>
@endsection
