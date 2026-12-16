@extends('layouts.site')
@section('description', 'Ready-made CRM and HRMS software plus web development and SEO services. Transparent prices in INR and USD, secure online payments and fast onboarding.')

@php
    $currency = current_currency();
    $fromPrice = fn ($cat) => $cat->activePlans->map(fn ($p) => $p->priceFor($currency, $p->cycles()[0]))->filter()->min();
    $crm = $categories->firstWhere('slug', 'crm');
    $hrms = $categories->firstWhere('slug', 'hrms');
@endphp

@section('content')
{{-- 1. Hero --}}
<section class="hero-v2">
    <div class="hv-bg" aria-hidden="true"><span class="hv-glow a"></span><span class="hv-glow b"></span></div>
    <div class="container hv-inner">
        <div class="hv-copy reveal">
            <a href="{{ url('/solutions') }}" class="hv-badge">
                <span class="hv-badge-tag">{{ $categories->count() }} solutions</span>
                <span class="hv-badge-text">Software &amp; services for growing businesses</span>
                <x-icon name="arrow-right" />
            </a>
            <h1>Run sales, HR and growth on <span class="hv-gradient">software built for you</span></h1>
            <p class="lead">Ready-made <strong>CRM</strong> &amp; <strong>HRMS</strong> software plus <strong>web</strong> and <strong>SEO</strong> services — clear prices, set up for you.</p>
            <div class="hv-actions">
                <a href="{{ url('/pricing') }}" class="btn btn-white btn-lg">Explore plans <x-icon name="arrow-right" class="icon icon-arrow" /></a>
                <a href="{{ url('/contact') }}" class="btn btn-ghost-white btn-lg"><x-icon name="message" /> Talk to an expert</a>
            </div>
            <div class="hv-checks">
                <span><x-icon name="check-circle" /> No auto-debit</span>
                <span><x-icon name="check-circle" /> {{ setting('tax_label') }} invoices</span>
                <span><x-icon name="check-circle" /> Setup included</span>
            </div>
        </div>

        <div class="hv-showcase reveal">
            @include('partials.mockup', ['type' => 'crm', 'noFloat' => true])
            <div class="hv-float l">
                <span class="tile tile-solid"><x-icon name="wallet" /></span>
                <div><b>Payroll processed</b><small>246 payslips emailed · HRMS</small></div>
            </div>
            <div class="hv-float r">
                <div class="hv-float-head"><span class="tile"><x-icon name="trending" /></span><div><b>+34% organic clicks</b><small>SEO · last 6 months</small></div></div>
                <div class="hv-bars"><i style="height:30%"></i><i style="height:42%"></i><i style="height:50%"></i><i style="height:64%"></i><i style="height:78%"></i><i style="height:100%"></i></div>
            </div>
            <div class="hv-float t">
                <span class="tile"><x-icon name="shield" /></span>
                <div><b>Secure &amp; backed up</b><small>SSL · daily backups</small></div>
            </div>
        </div>
    </div>
</section>

{{-- 2. Highlights strip --}}
<div class="container hv-stats reveal">
    <div class="stats">
        <div><strong>{{ $categories->count() }}</strong><span>Solutions under one roof</span></div>
        <div><strong>3–7 days</strong><span>Typical software go-live</span></div>
        <div><strong>₹ / $</strong><span>Pay in INR or USD</span></div>
        <div><strong>1 day</strong><span>Response to every enquiry</span></div>
    </div>
</div>

{{-- 3. Solutions --}}
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> What we offer</span>
            <h2>Ready-made software. Expert services.</h2>
            <p>Every solution has published plans you can buy online.</p>
        </div>
        <div class="cards-slider reveal" data-slider data-slider-disable>
            <div class="slider-nav">
                <button type="button" class="nav-arrow" data-slide="-1" aria-label="Previous solutions"><x-icon name="arrow-left" /></button>
                <button type="button" class="nav-arrow" data-slide="1" aria-label="Next solutions"><x-icon name="arrow-right" /></button>
            </div>
            <div class="cards-track" data-slider-track>
                @foreach ($categories as $cat)
                    <a href="{{ $cat->url() }}" class="card card-hover solution-card" style="color:inherit">
                        <span class="pill tag">{{ $cat->type === 'product' ? 'Software' : 'Service' }}</span>
                        <span class="tile tile-solid"><x-icon :name="$cat->icon" /></span>
                        <h3>{{ $cat->name }}</h3>
                        <p>{{ $cat->summary }}</p>
                        @if ($from = $fromPrice($cat))
                            <div class="price-from">Starting at <strong>{{ money($from, $currency) }}</strong></div>
                        @endif
                        <span class="link-arrow">Learn more <x-icon name="arrow-right" /></span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 4. CRM spotlight --}}
@if ($crm)
<section class="section section-soft">
    <div class="container split">
        <div class="reveal">
            <span class="eyebrow"><span class="dot"></span> CRM software</span>
            <h2>Never lose a lead or miss a follow-up</h2>
            <p class="lead">Capture enquiries, track deals in a visual pipeline and keep your sales team in one place.</p>
            <ul class="tick-list two" style="margin:1.6rem 0">
                @foreach (['Lead capture & auto-assign', 'Drag-and-drop pipeline', 'Smart follow-up reminders', 'GST-ready quotes & invoices'] as $item)
                    <li><span class="tick"><x-icon name="check" /></span> {{ $item }}</li>
                @endforeach
            </ul>
            <a href="{{ $crm->url() }}" class="btn btn-primary">Explore CRM <x-icon name="arrow-right" class="icon icon-arrow" /></a>
        </div>
        <div class="reveal">@include('partials.mockup', ['type' => 'crm', 'noFloat' => true])</div>
    </div>
</section>
@endif

{{-- 5. HRMS spotlight --}}
@if ($hrms)
<section class="section">
    <div class="container split reverse">
        <div class="reveal">
            <span class="eyebrow"><span class="dot"></span> HRMS &amp; payroll</span>
            <h2>From attendance to payslips — no spreadsheets</h2>
            <p class="lead">Employee records, shifts, leave and payroll in one secure system.</p>
            <ul class="tick-list two" style="margin:1.6rem 0">
                @foreach (['Attendance & shifts', 'Leave approvals', 'Payroll with PF / ESI / TDS', 'Employee self-service'] as $item)
                    <li><span class="tick"><x-icon name="check" /></span> {{ $item }}</li>
                @endforeach
            </ul>
            <a href="{{ $hrms->url() }}" class="btn btn-primary">Explore HRMS <x-icon name="arrow-right" class="icon icon-arrow" /></a>
        </div>
        <div class="reveal">@include('partials.mockup', ['type' => 'hrms'])</div>
    </div>
</section>
@endif

{{-- 6. How it works --}}
<section class="section section-soft">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> How it works</span>
            <h2>Purchase to go-live in four steps</h2>
        </div>
        <div class="steps reveal">
            <div class="step"><h3>Choose a plan</h3><p>Pay securely online in INR or USD.</p></div>
            <div class="step"><h3>Onboarding call</h3><p>We call you within one business day.</p></div>
            <div class="step"><h3>Setup &amp; delivery</h3><p>We configure, build or optimise for you.</p></div>
            <div class="step"><h3>Go live &amp; grow</h3><p>Training and support throughout your plan.</p></div>
        </div>
    </div>
</section>

{{-- 7. Pricing --}}
<section class="section" id="plans">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> Pricing</span>
            <h2>Simple plans. Clear prices.</h2>
            <p>Pick a solution to see its plans. Prices in {{ $currency === 'INR' ? 'Indian Rupees' : 'US Dollars' }}.</p>
        </div>
        <div class="reveal">@include('partials.pricing-tabs', ['categories' => $categories, 'scopeId' => 'home-pricing'])</div>
    </div>
</section>

{{-- 8. FAQ --}}
<section class="section section-soft">
    <div class="container">
        @include('partials.faq', ['faqs' => [
            ['What exactly am I buying?', 'Ready-made CRM or HRMS software (hosted by us or on your server), fixed-price web development packages, or monthly SEO plans. Each plan lists exactly what is included.'],
            ['Will I be charged automatically every month?', 'No. All plans are prepaid for the term you select. We remind you before expiry and you decide whether to renew.'],
            ['Do I get a GST invoice?', 'Yes. Every payment generates an invoice in your account. Add your GSTIN at checkout to have it printed on it.'],
            ['How soon can we start?', 'We contact you within one business day of payment. Software plans usually go live in 3–7 business days.'],
        ]])
    </div>
</section>

{{-- 9. CTA --}}
@include('partials.cta')
@endsection
