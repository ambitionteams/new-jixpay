@extends('layouts.site')
@section('title', 'Complete your payment')
@section('noindex', '1')
@section('content')
<section class="hero" style="min-height:60vh;display:grid;place-items:center">
    <div class="container center" style="max-width:560px">
        <span class="tile tile-solid" style="margin:0 auto 1.2rem;width:64px;height:64px"><x-icon name="lock" /></span>
        <h1 style="font-size:2rem">Opening secure payment…</h1>
        <p class="lead">You are paying <strong>{{ money($order->total, $order->currency) }}</strong> for order <strong>{{ $order->number }}</strong>. Please don’t close this window.</p>
        <button id="pay-now" class="btn btn-primary btn-lg" type="button">Pay now with Razorpay <x-icon name="arrow-right" class="icon icon-arrow" /></button>
        <p id="pay-note" class="small muted mt-1"><a href="{{ url('/orders/'.$order->number) }}">Back to order</a></p>
        <form id="rzp-verify" method="POST" action="{{ url('/payments/razorpay/verify') }}" hidden>
            @csrf
            <input type="hidden" name="razorpay_order_id">
            <input type="hidden" name="razorpay_payment_id">
            <input type="hidden" name="razorpay_signature">
        </form>
    </div>
</section>
@endsection
@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
    var form = document.getElementById('rzp-verify');
    var options = {
        key: @json($key),
        amount: @json($rzp['amount']),
        currency: @json($rzp['currency']),
        order_id: @json($rzp['id']),
        name: @json(setting('site_name')),
        description: @json($order->item_name.' · '.$order->cycleLabel()),
        prefill: {
            name: @json($order->billing['name'] ?? ''),
            email: @json($order->billing['email'] ?? ''),
            contact: @json($order->billing['phone'] ?? '')
        },
        notes: { order_number: @json($order->number) },
        theme: { color: '#0b57f0' },
        handler: function (r) {
            form.razorpay_order_id.value = r.razorpay_order_id;
            form.razorpay_payment_id.value = r.razorpay_payment_id;
            form.razorpay_signature.value = r.razorpay_signature;
            document.getElementById('pay-note').textContent = 'Confirming your payment…';
            form.submit();
        }
    };
    var start = function () {
        if (typeof Razorpay === 'undefined') { return; }
        var rzp = new Razorpay(options);
        rzp.on('payment.failed', function () {
            document.getElementById('pay-note').innerHTML = 'The payment did not go through. You can try again, or <a href="{{ url('/orders/'.$order->number) }}">choose another method</a>.';
        });
        rzp.open();
    };
    document.getElementById('pay-now').addEventListener('click', start);
    window.addEventListener('load', start);
})();
</script>
@endpush
