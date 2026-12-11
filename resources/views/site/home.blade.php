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
<section class="hero">
    <div class="container hero-grid">
        <div class="reveal">
            <span class="eyebrow"><span class="dot"></span> Software &amp; services for growing businesses</span>
            <h1>Run sales, people and growth on <span class="text-gradient">software built for you</span></h1>
            <p class="lead">{{ setting('site_name') }} provides ready-made <strong>CRM</strong> and <strong>HRMS</strong> software, plus <strong>web development</strong> and <strong>SEO</strong> services — with clear prices, secure online payments and a real team that sets everything up for you.</p>
            <div class="hero-actions">
                <a href="{{ url('/pricing') }}" class="btn btn-primary btn-lg">Explore plans <x-icon name="arrow-right" class="icon icon-arrow" /></a>
                <a href="{{ url('/contact') }}" class="btn btn-outline btn-lg"><x-icon name="message" /> Talk to an expert</a>
            </div>
            <div class="checks-inline">
                <span><x-icon name="check-circle" /> No auto-debit</span>
                <span><x-icon name="check-circle" /> {{ setting('tax_label') }} invoices</span>
                <span><x-icon name="check-circle" /> Setup included</span>
            </div>
        </div>
        <div class="reveal">@include('partials.mockup', ['type' => 'crm'])</div>
    </div>
</section>

{{-- 2. Highlights strip --}}
<div class="container stats-overlap reveal">
    <div class="stats">
        <div><strong>4</strong><span>Solutions under one roof</span></div>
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
            <h2>Two ready-made products. Two expert services.</h2>
            <p>Buy software that works out of the box, or let our team build and grow your online presence. Every solution has published plans you can purchase online.</p>
        </div>
        <div class="grid grid-4">
            @foreach ($categories as $cat)
                <a href="{{ $cat->url() }}" class="card card-hover solution-card reveal" style="color:inherit">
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
</section>

{{-- 4. CRM spotlight --}}
@if ($crm)
<section class="section section-soft">
    <div class="container split">
        <div class="reveal">
            <span class="eyebrow"><span class="dot"></span> CRM software</span>
            <h2>Never lose a lead or miss a follow-up again</h2>
            <p class="lead">Capture enquiries from every channel, move deals through a visual pipeline and give your sales team one place to work.</p>
            <div class="grid grid-2" style="gap:20px;margin:1.8rem 0">
                @foreach ([['target', 'Lead capture', 'Web forms, imports and auto-assignment.'], ['kanban', 'Visual pipeline', 'Drag-and-drop deals and forecasts.'], ['calendar', 'Smart reminders', 'Daily agenda and overdue alerts.'], ['file', 'Quotes & invoices', 'Branded, GST-ready documents.']] as [$icon, $t, $d])
                    <div class="feature-row"><span class="tile"><x-icon :name="$icon" /></span><div><h3>{{ $t }}</h3><p>{{ $d }}</p></div></div>
                @endforeach
            </div>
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
            <h2>From attendance to payslips — without spreadsheets</h2>
            <p class="lead">Manage employee records, shifts, leave and payroll in one secure system, with a self-service portal your team will love.</p>
            <ul class="tick-list two" style="margin:1.8rem 0">
                @foreach (['Attendance & shift rosters', 'Leave rules & approvals', 'Payroll with PF / ESI / PT / TDS', 'One-click payslips', 'Employee self-service', 'HR analytics & exports'] as $item)
                    <li><span class="tick"><x-icon name="check" /></span> {{ $item }}</li>
                @endforeach
            </ul>
            <a href="{{ $hrms->url() }}" class="btn btn-primary">Explore HRMS <x-icon name="arrow-right" class="icon icon-arrow" /></a>
        </div>
        <div class="reveal">@include('partials.mockup', ['type' => 'hrms'])</div>
    </div>
</section>
@endif

{{-- 6. Services --}}
<section class="section section-soft">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> Expert services</span>
            <h2>Websites that convert. Rankings that last.</h2>
            <p>Fixed-price web development packages and transparent monthly SEO plans, delivered by an in-house team.</p>
        </div>
        <div class="grid grid-2">
            @foreach ($categories->where('type', 'service') as $cat)
                <div class="card highlight-card reveal" style="padding:36px">
                    <span class="tile"><x-icon :name="$cat->icon" /></span>
                    <h3 style="font-size:1.5rem;margin-top:1.2rem">{{ $cat->name }}</h3>
                    <p>{{ $cat->summary }}</p>
                    <ul class="tick-list" style="margin:1.4rem 0 1.8rem">
                        @foreach ($cat->activePlans->take(3) as $plan)
                            <li><span class="tick"><x-icon name="check" /></span> {{ $plan->name }} — {{ money($plan->priceFor($currency, $plan->cycles()[0]), $currency) }}{{ $plan->isSubscription() ? ' / month' : '' }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ $cat->url() }}" class="btn btn-white">View {{ strtolower($cat->name) }} <x-icon name="arrow-right" class="icon icon-arrow" /></a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 7. Why choose us --}}
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> Why {{ setting('site_name') }}</span>
            <h2>Built for trust, from the first click to the final invoice</h2>
            <p>We keep things simple, transparent and secure, so you can focus on your business.</p>
        </div>
        <div class="grid grid-3">
            @foreach ([
                ['tag', 'Transparent pricing', 'Every plan and package has a published price. Taxes are shown before you pay, with no hidden charges.'],
                ['refresh', 'No auto-debit', 'Plans are prepaid for the term you choose. We remind you before expiry, and you renew only if you want to.'],
                ['rocket', 'Setup done for you', 'We configure the software to your process, import your data and train your team.'],
                ['shield', 'Secure by design', 'HTTPS everywhere, encrypted credentials, role-based access and daily backups.'],
                ['headset', 'Real human support', 'Talk to people who know your setup, by email, phone and ticket during business hours.'],
                ['database', 'Your data, your control', 'Export your records at any time. We never sell or share your data.'],
            ] as $i => [$icon, $t, $d])
                <div class="value-card card-hover reveal"><span class="num">0{{ $i + 1 }}</span><span class="tile"><x-icon :name="$icon" /></span><h3>{{ $t }}</h3><p>{{ $d }}</p></div>
            @endforeach
        </div>
    </div>
</section>

{{-- 8. How it works --}}
<section class="section section-soft">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> How it works</span>
            <h2>From purchase to go-live in four simple steps</h2>
        </div>
        <div class="steps reveal">
            <div class="step"><h3>Choose a plan</h3><p>Compare plans and pay securely online in INR or USD.</p></div>
            <div class="step"><h3>Onboarding call</h3><p>We contact you within one business day to understand your needs.</p></div>
            <div class="step"><h3>Setup &amp; delivery</h3><p>We configure, build or optimise, and keep you updated.</p></div>
            <div class="step"><h3>Go live &amp; grow</h3><p>Training, launch and ongoing support throughout your plan.</p></div>
        </div>
    </div>
</section>

{{-- 9. Pricing --}}
<section class="section" id="plans">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> Pricing</span>
            <h2>Simple plans. Clear prices.</h2>
            <p>Pick a solution to see its plans. All prices are in {{ $currency === 'INR' ? 'Indian Rupees' : 'US Dollars' }}.</p>
        </div>
        <div class="reveal">@include('partials.pricing-tabs', ['categories' => $categories, 'scopeId' => 'home-pricing'])</div>
    </div>
</section>

{{-- 10. Industries --}}
<section class="section section-soft">
    <div class="container split">
        <div class="reveal">
            <span class="eyebrow"><span class="dot"></span> Industries</span>
            <h2>Configured for the way your industry works</h2>
            <p class="lead">Our software and services are flexible enough for many kinds of businesses. During onboarding we adapt fields, workflows and reports to your industry.</p>
            <a href="{{ url('/solutions') }}" class="btn btn-outline mt-1">See all solutions <x-icon name="arrow-right" class="icon icon-arrow" /></a>
        </div>
        <div class="grid grid-2 reveal" style="gap:16px">
            @foreach ([['building', 'Real estate'], ['graduation', 'Education'], ['heart', 'Healthcare'], ['cart', 'Retail & e-commerce'], ['factory', 'Manufacturing'], ['briefcase', 'Professional services'], ['plane', 'Travel & hospitality'], ['code', 'IT & startups']] as [$icon, $label])
                <div class="card card-hover feature-row" style="padding:18px;align-items:center"><span class="tile"><x-icon :name="$icon" /></span><strong style="color:var(--ink)">{{ $label }}</strong></div>
            @endforeach
        </div>
    </div>
</section>

{{-- 11. Transparency --}}
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> Buy with confidence</span>
            <h2>Clear policies, published upfront</h2>
            <p>Read exactly how payments, delivery, refunds and your data are handled before you buy.</p>
        </div>
        <div class="grid grid-4">
            @foreach ([['refresh', 'Refund Policy', '/refund-policy', 'Refund windows for each type of plan.'], ['truck', 'Delivery Policy', '/shipping-and-delivery-policy', 'Digital delivery timelines and process.'], ['lock', 'Privacy Policy', '/privacy-policy', 'How we collect, use and protect data.'], ['scale', 'Terms & Conditions', '/terms-and-conditions', 'The agreement for using our services.']] as [$icon, $t, $href, $d])
                <a href="{{ url($href) }}" class="card card-hover feature reveal" style="color:inherit"><span class="tile"><x-icon :name="$icon" /></span><div><h3>{{ $t }}</h3><p>{{ $d }}</p></div><span class="link-arrow">Read policy <x-icon name="arrow-right" /></span></a>
            @endforeach
        </div>
    </div>
</section>

{{-- 12. FAQ --}}
<section class="section section-soft">
    <div class="container">
        @include('partials.faq', ['faqs' => [
            ['What exactly am I buying?', 'You can buy ready-made CRM or HRMS software (hosted by us or self-hosted on your server), fixed-price web development packages, or monthly SEO plans. Each plan lists exactly what is included.'],
            ['How do I pay?', 'Pay online by UPI, debit or credit card, net banking or wallet through our secure payment partners. International customers can pay in USD by card.'],
            ['Will I be charged automatically every month?', 'No. All plans are prepaid for the term you select. We email a reminder before your plan expires, and you decide whether to renew.'],
            ['Do I get a GST invoice?', 'Yes. Every successful payment generates an invoice in your account. Add your GSTIN at checkout to have it printed on the invoice.'],
            ['How soon can we start?', 'Our onboarding team contacts you within one business day of payment. Software plans usually go live in 3–7 business days.'],
            ['Can I get a refund?', 'Yes, within the windows described in our Refund Policy. For example, first-time monthly software plans can be refunded within 7 days.'],
        ]])
    </div>
</section>

{{-- 13. CTA --}}
@include('partials.cta')
@endsection
