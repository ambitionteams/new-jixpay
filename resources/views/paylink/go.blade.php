<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>JixPay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    @include('paylink.style')
    <style>
        .logo { width: 85px; padding: 10px; box-sizing: border-box; }
        .logo svg { width: 100%; height: 100%; }
    </style>
</head>
<body>

<div class="header"></div>

<div class="card">
    <div class="logo"><x-brand-mark /></div>

    <p>Paying</p>
    <h2>JixPay</h2>

    <div class="amount" id="amountDisplay">&#8377;0</div>

    <input type="number" id="amount" placeholder="Enter amount" oninput="updateAmount()" inputmode="decimal" min="1">
    <input type="text" id="note" placeholder="Add a note" maxlength="250">

    <button type="button" onclick="payNow()" id="payBtn">Pay &#8377;0</button>

    @include('paylink.badges')
</div>

<script>
function updateAmount() {
    var amount = document.getElementById('amount').value || 0;
    document.getElementById('amountDisplay').innerText = '₹' + amount;
    document.getElementById('payBtn').innerText = 'Pay ₹' + amount;
}

function payNow() {
    var amount = document.getElementById('amount').value;
    var note = document.getElementById('note').value.trim();
    if (!amount || amount <= 0) {
        alert('Enter valid amount');
        return;
    }

    var btn = document.getElementById('payBtn');
    btn.disabled = true;
    btn.innerText = 'Processing...';
    function reset() { btn.disabled = false; updateAmount(); }

    fetch(@json(url('/payment/create-order')), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': @json(csrf_token())
        },
        body: JSON.stringify({ amount: amount, note: note })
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
            name: 'JixPay',
            description: note || 'Payment',
            order_id: data.id,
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
