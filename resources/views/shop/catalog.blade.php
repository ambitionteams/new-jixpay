@extends('shop.layout')
@section('body')
@section('title','Packages & pricing')
<p class="kicker">Service pricing</p><h1>Find your <em>scope.</em></h1><p class="lead">Compare service periods in your selected currency. Your cart shows the total before you place an order.</p>
@include('shop.packages')
<section class="band"><h2>Understand the service period</h2><div class="detail">
<section><h3>One-time</h3><p>A defined piece of work with a specific handover. Agree on the deliverables before ordering.</p></section>
<section><h3>Monthly</h3><p>Work scoped to a month. The term on the order identifies the period purchased.</p></section>
<section><h3>Annual</h3><p>A twelve-month service term. Confirm the review schedule and included work with the team.</p></section>
</div></section>
<section class="split band"><h2>Billing questions?</h2><div><p>Select USD, INR or EUR before checkout. Indian business billing requires a GSTIN. Current checkout supports unpaid orders and configured test payments.</p><a href="/contact">Ask about billing →</a></div></section>
@endsection
