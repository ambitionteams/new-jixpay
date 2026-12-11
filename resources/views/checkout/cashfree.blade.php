@extends('layouts.site')
@section('title', 'Redirecting to payment')
@section('noindex', '1')
@section('content')
<section class="hero" style="min-height:60vh;display:grid;place-items:center">
    <div class="container center" style="max-width:560px">
        <span class="tile tile-solid" style="margin:0 auto 1.2rem;width:64px;height:64px"><x-icon name="lock" /></span>
        <h1 style="font-size:2rem">Opening secure payment…</h1>
        <p class="lead">You are paying <strong>{{ money($order->total, $order->currency) }}</strong> for order <strong>{{ $order->number }}</strong>. Please don’t close this window.</p>
        <button id="pay-now" class="btn btn-primary btn-lg">Pay now with Cashfree <x-icon name="arrow-right" class="icon icon-arrow" /></button>
        <p class="small muted mt-1"><a href="{{ url('/orders/'.$order->number) }}">Back to order</a></p>
    </div>
</section>
@endsection
@push('scripts')
<script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
<script>
(function () {
    var start = function () {
        if (typeof Cashfree === 'undefined') { return; }
        Cashfree({ mode: @json($mode) }).checkout({ paymentSessionId: @json($session), redirectTarget: '_self' });
    };
    document.getElementById('pay-now').addEventListener('click', start);
    window.addEventListener('load', start);
})();
</script>
@endpush
