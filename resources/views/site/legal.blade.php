@extends('layouts.site')
@section('title', 'Legal & Policies')
@section('description', 'Privacy Policy, Terms & Conditions, Refund, Cancellation, Shipping & Delivery and other policies of '.setting('site_name').'.')

@php
    $icons = ['privacy-policy' => 'lock', 'terms-and-conditions' => 'scale', 'refund-policy' => 'refresh', 'cancellation-policy' => 'x', 'shipping-and-delivery-policy' => 'truck', 'pricing-policy' => 'tag', 'cookie-policy' => 'cookie', 'disclaimer' => 'info'];
@endphp

@section('content')
{{-- 1. Hero --}}
<section class="page-hero center">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a> <x-icon name="chevron-right" /> <span>Legal</span></nav>
        <span class="eyebrow eyebrow-light"><span class="dot"></span> Legal center</span>
        <h1>Policies &amp; legal information</h1>
        <p class="lead">Everything about how we sell, deliver, refund and protect your data — written clearly and published openly.</p>
    </div>
</section>

{{-- 2. Policy grid --}}
<section class="section">
    <div class="container">
        <div class="grid grid-4">
            @foreach ($pages as $p)
                <a href="{{ url('/'.$p->slug) }}" class="card card-hover feature reveal" style="color:inherit">
                    <span class="tile tile-solid"><x-icon :name="$icons[$p->slug] ?? 'file'" /></span>
                    <h3>{{ $p->title }}</h3>
                    <p>{{ $p->summary }}</p>
                    <span class="small muted">Updated {{ $p->updated_at?->format('d M Y') }}</span>
                    <span class="link-arrow">Read <x-icon name="arrow-right" /></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. Key points --}}
<section class="section section-soft">
    <div class="container">
        <div class="section-head reveal"><span class="eyebrow"><span class="dot"></span> At a glance</span><h2>The key points, in plain language</h2></div>
        <div class="grid grid-3">
            @foreach ([
                ['refresh', 'No automatic charges', 'Every plan is prepaid. Nothing renews or is debited without you choosing to pay again.'],
                ['receipt', 'Refund windows', '7 days for first-time monthly software plans, 14 days for yearly plans. Other rules are in the Refund Policy.'],
                ['truck', 'Digital delivery only', 'No physical goods. Software access and project deliverables are delivered online and by email.'],
                ['lock', 'Card data never stored', 'Payments are processed by PCI-DSS compliant partners. We never see your card or UPI PIN.'],
                ['database', 'Your data is yours', 'Export at any time. Deleted within 30 days after your service ends, unless the law requires otherwise.'],
                ['message', 'Easy to reach', 'Questions about any policy? Email us and we respond within one business day.'],
            ] as [$icon, $t, $d])
                <div class="card feature-row reveal"><span class="tile"><x-icon :name="$icon" /></span><div><h3>{{ $t }}</h3><p>{{ $d }}</p></div></div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. Business information --}}
<section class="section">
    <div class="container-sm">
        <div class="section-head reveal"><span class="eyebrow"><span class="dot"></span> Merchant information</span><h2>Who you are buying from</h2></div>
        <div class="info-grid reveal">
            <div><small>Legal entity</small><span>{{ setting('legal_name') ?: setting('site_name') }}</span></div>
            <div><small>Trading name</small><span>{{ setting('site_name') }}</span></div>
            <div><small>Registered address</small><span>{{ setting('address') ?: '—' }}</span></div>
            <div><small>GSTIN</small><span>{{ setting('gstin') ?: '—' }}</span></div>
            <div><small>Support email</small><span>{{ setting('support_email') ?: '—' }}</span></div>
            <div><small>Support phone</small><span>{{ setting('support_phone') ?: '—' }}</span></div>
        </div>
    </div>
</section>

{{-- 5. Payment security --}}
<section class="section section-soft">
    <div class="container split">
        <div class="reveal">
            <span class="eyebrow"><span class="dot"></span> Payment security</span>
            <h2>Safe, verified online payments</h2>
            <p class="lead">Checkout happens on the secure, hosted page of our payment partner. We receive only a confirmation that the payment succeeded, and every confirmation is cryptographically verified before an order is marked as paid.</p>
        </div>
        <ul class="tick-list reveal">
            <li><span class="tick"><x-icon name="check" /></span> HTTPS encryption on every page</li>
            <li><span class="tick"><x-icon name="check" /></span> Hosted, PCI-DSS compliant payment pages</li>
            <li><span class="tick"><x-icon name="check" /></span> Signed payment notifications verified on our server</li>
            <li><span class="tick"><x-icon name="check" /></span> Prices calculated on the server, never trusted from the browser</li>
            <li><span class="tick"><x-icon name="check" /></span> Instant invoice for every successful payment</li>
        </ul>
    </div>
</section>

{{-- 6. Contact --}}
@include('partials.cta', ['eyebrow' => 'Questions?', 'title' => 'Need help understanding a policy?', 'text' => 'Our team is happy to explain anything before you buy.'])
@endsection
