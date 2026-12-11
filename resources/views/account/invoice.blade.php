@php $b = $order->billing; $seller = setting('legal_name') ?: setting('site_name'); @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Invoice {{ $order->invoice_number ?: $order->number }} — {{ setting('site_name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: "Inter", system-ui, sans-serif; color: #3b4767; background: #eef4ff; font-size: 14px; line-height: 1.6; }
        .sheet { width: min(860px, 100% - 24px); margin: 28px auto; background: #fff; border-radius: 18px; box-shadow: 0 20px 50px -20px rgba(23, 56, 160, .3); overflow: hidden; }
        .band { background: linear-gradient(135deg, #0846c4, #0b57f0 50%, #12a8e8); color: #fff; padding: 34px 40px; display: flex; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
        .band h1 { margin: 0; font-size: 28px; letter-spacing: -.02em; }
        .band .brand { font-weight: 800; font-size: 20px; }
        .band small { opacity: .85; display: block; }
        .body { padding: 34px 40px; }
        .cols { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; margin-bottom: 28px; }
        h4 { margin: 0 0 6px; font-size: 11px; letter-spacing: .14em; text-transform: uppercase; color: #6b7594; }
        strong { color: #0e1a3a; }
        table { width: 100%; border-collapse: collapse; margin: 8px 0 18px; }
        th { text-align: left; font-size: 11px; letter-spacing: .1em; text-transform: uppercase; color: #6b7594; background: #f6f9ff; padding: 12px 14px; }
        td { padding: 14px; border-bottom: 1px solid #eef2fa; vertical-align: top; }
        .num { text-align: right; white-space: nowrap; }
        .totals { margin-left: auto; width: min(320px, 100%); }
        .totals div { display: flex; justify-content: space-between; padding: 7px 0; }
        .totals .grand { border-top: 2px solid #0e1a3a; margin-top: 6px; padding-top: 12px; font-size: 18px; font-weight: 800; color: #0e1a3a; }
        .stamp { display: inline-block; padding: 6px 14px; border-radius: 999px; font-weight: 800; font-size: 12px; letter-spacing: .1em; text-transform: uppercase; background: #e6f7ef; color: #0c7a4f; }
        .stamp.pending { background: #fdf4df; color: #94620a; }
        .foot { border-top: 1px dashed #e3e9f6; padding-top: 18px; margin-top: 24px; font-size: 12px; color: #6b7594; }
        .actions { width: min(860px, 100% - 24px); margin: 0 auto 28px; display: flex; gap: 10px; justify-content: flex-end; }
        .btn { font: 700 14px "Inter", sans-serif; padding: 11px 18px; border-radius: 999px; border: 0; cursor: pointer; text-decoration: none; background: #2256e6; color: #fff; }
        .btn.alt { background: #fff; color: #1a43c9; border: 1.5px solid #bfd5ff; }
        @media (max-width: 600px) { .cols { grid-template-columns: 1fr; } .band, .body { padding: 24px; } }
        @media print { body { background: #fff; } .sheet { box-shadow: none; margin: 0; width: 100%; border-radius: 0; } .actions { display: none; } .band { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
    </style>
</head>
<body>
<div class="sheet">
    <div class="band">
        <div><div class="brand">{{ setting('site_name') }}</div><small>{{ setting('tagline') }}</small></div>
        <div style="text-align:right"><h1>{{ $order->status === 'paid' ? 'Tax Invoice' : 'Proforma Invoice' }}</h1><small>Invoice No. {{ $order->invoice_number ?: '—' }}</small><small>Order {{ $order->number }}</small></div>
    </div>
    <div class="body">
        <div class="cols">
            <div>
                <h4>From</h4>
                <strong>{{ $seller }}</strong><br>
                @if (setting('address')){!! nl2br(e(setting('address'))) !!}<br>@endif
                @if (setting('gstin'))GSTIN: {{ setting('gstin') }}<br>@endif
                {{ setting('support_email') }}@if (setting('support_phone')) · {{ setting('support_phone') }}@endif
            </div>
            <div>
                <h4>Bill to</h4>
                <strong>{{ $b['company'] ?? '' ?: ($b['name'] ?? '') }}</strong><br>
                @if (! empty($b['company'])){{ $b['name'] }}<br>@endif
                @if (! empty($b['address'])){{ $b['address'] }}<br>{{ $b['city'] ?? '' }}, {{ $b['state'] ?? '' }} {{ $b['postal_code'] ?? '' }}, @endif{{ config('countries.'.($b['country'] ?? ''), $b['country'] ?? '') }}<br>
                @if (! empty($b['gstin']))GSTIN: {{ $b['gstin'] }}<br>@endif
                {{ $b['email'] ?? '' }}
            </div>
        </div>
        <div class="cols">
            <div><h4>Invoice date</h4>{{ ($order->paid_at ?? $order->created_at)->format('d M Y') }}</div>
            <div><h4>Status</h4><span class="stamp {{ $order->status === 'paid' ? '' : 'pending' }}">{{ $order->status === 'paid' ? 'Paid' : ucfirst($order->status) }}</span>@if ($order->gateway_payment_id) <span style="font-size:12px">· Ref {{ $order->gateway_payment_id }}</span>@endif</div>
        </div>
        <table>
            <thead><tr><th>Description</th><th>Period</th><th class="num">Qty</th><th class="num">Amount ({{ $order->currency }})</th></tr></thead>
            <tbody>
            @if ($order->isTopup())
                <tr>
                    <td><strong>Wallet recharge</strong><br><span style="font-size:12px">Advance for IT / software services (SAC 9983), usable only on {{ setting('site_name') }}</span></td>
                    <td>—</td><td class="num">1</td>
                    <td class="num">{{ money($order->subtotal, $order->currency) }}</td>
                </tr>
            @else
                @forelse ($order->items as $item)
                    <tr>
                        <td><strong>{{ $item->name }}</strong><br><span style="font-size:12px">SAC 9983 — IT design &amp; development / software services</span></td>
                        <td>{{ $item->cycleLabel() }}@if ($order->paid_at && $item->service_ends_at)<br><span style="font-size:12px">{{ $order->paid_at->format('d M Y') }} – {{ $item->service_ends_at->format('d M Y') }}</span>@endif</td>
                        <td class="num">1</td>
                        <td class="num">{{ money($item->amount, $order->currency) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td><strong>{{ $order->item_name }}</strong><br><span style="font-size:12px">SAC 9983 — IT design &amp; development / software services</span></td>
                        <td>{{ $order->cycleLabel() }}</td><td class="num">1</td>
                        <td class="num">{{ money($order->subtotal, $order->currency) }}</td>
                    </tr>
                @endforelse
            @endif
            </tbody>
        </table>
        <div class="totals">
            <div><span>Subtotal</span><span>{{ money($order->subtotal, $order->currency) }}</span></div>
            <div><span>{{ setting('tax_label') }} @ {{ (float) $order->tax_rate }}%</span><span>{{ money($order->tax, $order->currency) }}</span></div>
            <div class="grand"><span>Total</span><span>{{ money($order->total, $order->currency) }}</span></div>
        </div>
        <div class="foot">
            @if ($order->gateway === 'wallet')<p style="margin:0 0 8px"><strong>Paid from prepaid wallet balance.</strong> {{ setting('tax_label') }} on this amount was charged on the wallet recharge invoice(s), so no {{ setting('tax_label') }} is charged again here.</p>@endif
            @if ($order->isTopup())<p style="margin:0 0 8px"><strong>{{ money($order->subtotal, $order->currency) }} credited to the customer's wallet.</strong> Purchases made with this balance will not attract {{ setting('tax_label') }} again.</p>@endif
            This is a computer-generated invoice and does not require a signature. Payments are subject to our Terms &amp; Conditions and Refund Policy at {{ url('/') }}. For billing questions, contact {{ setting('support_email') ?: url('/contact') }}.
        </div>
    </div>
</div>
<div class="actions">
    <a href="{{ auth()->user()->is_admin ? admin_url('orders/'.$order->number) : url('/orders/'.$order->number) }}" class="btn alt">Back</a>
    <button class="btn" onclick="window.print()">Print / Save as PDF</button>
</div>
@if (request()->boolean('print'))<script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 300); });</script>@endif
</body>
</html>
