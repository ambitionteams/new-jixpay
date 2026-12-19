<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>JixChat - {{ $plan }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    @include('paylink.style')
    <style>
        .card { margin-bottom: 40px; }
        .logo { width: 95px; padding: 8px; box-sizing: border-box; }
        .logo svg { width: 100%; height: auto; }
        .powered-by { margin: 8px 0 4px; font-size: 13px; color: #666; }
        .amount { margin: 18px 0; }
        input[readonly] { background: #f8fafc; color: #334155; font-weight: 600; cursor: not-allowed; }
    </style>
</head>
<body>

<div class="header"></div>

<div class="card">
    <div class="logo">
        <svg viewBox="0 0 130 36" xmlns="http://www.w3.org/2000/svg" aria-label="JixChat">
            <rect x="2" y="3" width="30" height="30" rx="6" fill="#0d6efd"/>
            <polygon points="18,6 28,6 23,15" fill="#4ade80"/>
            <path d="M21 12v11c0 3.5-2.5 5.5-6 5.5-2.5 0-4.5-1.1-5.5-3l2.6-1.8c.5 1 1.4 1.6 2.6 1.6 1.7 0 2.7-1 2.7-2.8V12H21z" fill="#ffffff"/>
            <text x="38" y="25" font-family="Arial, sans-serif" font-weight="700" font-size="22" fill="#111827" letter-spacing="-0.5">JixChat</text>
        </svg>
    </div>

    <p class="powered-by">Powered by</p>
    <h2>JixPay</h2>

    <div class="amount">&#8377;{{ number_format($amount) }}</div>

    <input type="text" id="note" value="{{ $plan }}" readonly>
    <input type="email" id="email" placeholder="Enter your email address" required>

    <button type="button" onclick="payNow()" id="payBtn">Pay &#8377;{{ number_format($amount) }}</button>

    @include('paylink.badges')
</div>

<script>
var PLAN = @json(['slug' => $slug, 'name' => $plan, 'label' => 'Pay ₹'.number_format($amount)]);

function payNow() {
    var emailInput = document.getElementById('email');
    var email = emailInput.value.trim();
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        alert('Please enter a valid email address');
        emailInput.focus();
        return;
    }

    var btn = document.getElementById('payBtn');
    btn.disabled = true;
    btn.innerText = 'Processing...';
    function reset() { btn.disabled = false; btn.innerText = PLAN.label; }

    fetch(@json(url('/payment/create-order')), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': @json(csrf_token())
        },
        body: JSON.stringify({ plan: PLAN.slug, email: email })
    })
    .then(function (res) { return res.json(); })
    .then(function (data) {
        reset();
        if (data.error || data.message) {
            alert(data.error || data.message);
            return;
        }
        new Razorpay({
            key: data.key,
            amount: data.amount,
            currency: 'INR',
            name: 'JixChat',
            description: PLAN.name,
            order_id: data.id,
            prefill: { email: email },
            notes: { plan: PLAN.name, email: email },
            handler: function () {
                alert('Payment Successful ✅');
                window.location.reload();
            }
        }).open();
    })
    .catch(function () {
        reset();
        alert('Something went wrong. Please try again.');
    });
}
</script>

</body>
</html>
