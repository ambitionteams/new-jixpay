@extends('layouts.site')
@section('title', 'Solutions — CRM, HRMS, Web Development & SEO')
@section('description', 'Explore our ready-made CRM and HRMS software and our web development and SEO services. Compare features and choose the right solution.')

@php $currency = current_currency(); @endphp

@section('content')
{{-- 1. Hero --}}
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a> <x-icon name="chevron-right" /> <span>Solutions</span></nav>
        <span class="eyebrow eyebrow-light"><span class="dot"></span> Our solutions</span>
        <h1>Software and services that work together</h1>
        <p class="lead">Use our ready-made software to run your operations, and our expert services to win customers online. Buy one, or combine them as you grow.</p>
        <div class="hero-actions"><a href="{{ url('/pricing') }}" class="btn btn-white btn-lg">Compare pricing <x-icon name="arrow-right" class="icon icon-arrow" /></a><a href="{{ url('/contact') }}" class="btn btn-ghost-white btn-lg">Get a recommendation</a></div>
    </div>
</section>

{{-- 2. Products --}}
<section class="section">
    <div class="container">
        <div class="section-head left reveal">
            <span class="eyebrow"><span class="dot"></span> Software products</span>
            <h2>Ready-made, configured for you</h2>
            <p>Proven software you can start using in days, hosted securely by us or installed on your own server.</p>
        </div>
        <div class="grid grid-2">
            @foreach ($categories->where('type', 'product') as $cat)
                @php $c = config('catalog.'.$cat->slug, config('catalog._default')); @endphp
                <div class="card card-hover reveal" style="padding:34px">
                    <div class="feature-row" style="align-items:center;margin-bottom:1.2rem"><span class="tile tile-solid"><x-icon :name="$cat->icon" /></span><div><h3 style="font-size:1.4rem;margin:0">{{ $cat->name }}</h3><span class="muted small">{{ $cat->tagline }}</span></div></div>
                    <p class="muted">{{ $cat->summary }}</p>
                    <div class="chips" style="margin:1.2rem 0 1.6rem">@foreach (array_slice($c['modules'], 0, 8) as $m)<span class="chip">{{ $m }}</span>@endforeach</div>
                    <div style="display:flex;gap:.8rem;flex-wrap:wrap"><a href="{{ $cat->url() }}" class="btn btn-primary">Explore {{ $cat->name }} <x-icon name="arrow-right" class="icon icon-arrow" /></a><a href="{{ $cat->url() }}#plans" class="btn btn-outline">See plans</a></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. Services --}}
<section class="section section-soft">
    <div class="container">
        <div class="section-head left reveal">
            <span class="eyebrow"><span class="dot"></span> Professional services</span>
            <h2>Expert teams, fixed prices</h2>
            <p>Websites, stores, web apps and search engine optimisation, delivered with a defined scope and timeline.</p>
        </div>
        <div class="grid grid-2">
            @foreach ($categories->where('type', 'service') as $cat)
                <div class="card card-hover reveal" style="padding:34px">
                    <div class="feature-row" style="align-items:center;margin-bottom:1.2rem"><span class="tile tile-solid"><x-icon :name="$cat->icon" /></span><div><h3 style="font-size:1.4rem;margin:0">{{ $cat->name }}</h3><span class="muted small">{{ $cat->tagline }}</span></div></div>
                    <p class="muted">{{ $cat->summary }}</p>
                    <ul class="tick-list" style="margin:1.2rem 0 1.6rem">
                        @foreach ($cat->activePlans as $plan)
                            <li><span class="tick"><x-icon name="check" /></span> <span>{{ $plan->name }} <span class="muted" style="font-weight:500">— {{ money($plan->priceFor($currency, $plan->cycles()[0]), $currency) }}{{ $plan->isSubscription() ? '/mo' : '' }}</span></span></li>
                        @endforeach
                    </ul>
                    <a href="{{ $cat->url() }}" class="btn btn-primary">Explore {{ $cat->name }} <x-icon name="arrow-right" class="icon icon-arrow" /></a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. Better together --}}
<section class="section">
    <div class="container split">
        <div class="reveal">
            <span class="eyebrow"><span class="dot"></span> Better together</span>
            <h2>One partner for your entire digital stack</h2>
            <p class="lead">When your website, CRM and SEO come from one team, leads flow straight from search to sale without manual copying.</p>
            <ul class="tick-list mt-1">
                <li><span class="tick"><x-icon name="check" /></span> Website enquiry forms feed directly into the CRM</li>
                <li><span class="tick"><x-icon name="check" /></span> SEO reports show which pages bring real leads</li>
                <li><span class="tick"><x-icon name="check" /></span> One support contact for everything</li>
                <li><span class="tick"><x-icon name="check" /></span> A single account with all invoices in one place</li>
            </ul>
        </div>
        <div class="grid grid-2 reveal" style="gap:16px">
            @foreach ([['search', 'Found on Google', 'SEO brings qualified visitors'], ['globe', 'Website converts', 'Clear pages turn visits into enquiries'], ['target', 'CRM follows up', 'Every lead is assigned and tracked'], ['users', 'HRMS scales the team', 'Hire and pay your growing team']] as $i => [$icon, $t, $d])
                <div class="card {{ $i === 2 ? 'highlight-card' : '' }}" style="padding:22px"><span class="tile"><x-icon :name="$icon" /></span><h3 style="font-size:1rem;margin-top:1rem">{{ $t }}</h3><p class="small {{ $i === 2 ? '' : 'muted' }}">{{ $d }}</p></div>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. How to choose --}}
<section class="section section-soft">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> Quick guide</span>
            <h2>How to choose the right solution</h2>
        </div>
        <div class="grid grid-4">
            @foreach ([['target', 'Losing track of leads?', 'Start with CRM Growth for your sales team.', '/products/crm'], ['users', 'HR on spreadsheets?', 'HRMS Starter covers up to 25 employees.', '/products/hrms'], ['globe', 'No website or an old one?', 'A Business Website is a strong foundation.', '/services/web-development'], ['search', 'Website gets no traffic?', 'Local or Growth SEO brings visitors.', '/services/seo']] as [$icon, $q, $a, $href])
                <a href="{{ url($href) }}" class="card card-hover feature reveal" style="color:inherit"><span class="tile"><x-icon :name="$icon" /></span><h3>{{ $q }}</h3><p>{{ $a }}</p><span class="link-arrow">Learn more <x-icon name="arrow-right" /></span></a>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. Process --}}
<section class="section">
    <div class="container">
        <div class="section-head reveal"><span class="eyebrow"><span class="dot"></span> Our process</span><h2>The same reliable process for every project</h2></div>
        <div class="steps reveal">
            <div class="step"><h3>Understand</h3><p>We learn your goals, users and current workflow.</p></div>
            <div class="step"><h3>Plan</h3><p>Scope, timeline and responsibilities are agreed in writing.</p></div>
            <div class="step"><h3>Deliver</h3><p>We configure, build or optimise with regular updates.</p></div>
            <div class="step"><h3>Support</h3><p>Training, documentation and ongoing help.</p></div>
        </div>
    </div>
</section>

{{-- 7. FAQ --}}
<section class="section section-soft">
    <div class="container">
        @include('partials.faq', ['faqs' => [
            ['Can I buy more than one solution?', 'Yes. Each plan is purchased separately, and all your orders and invoices appear together in your account.'],
            ['Do the products work with my existing website?', 'Yes. The CRM can capture leads from any website through a web form or the API.'],
            ['Is the software hosted in the cloud?', 'Hosted plans run on secure cloud servers managed by us. Self-hosted licences can be installed on your own server.'],
            ['Can you migrate data from our current tools?', 'Yes. Data import from Excel/CSV is included in onboarding for CRM and HRMS plans.'],
            ['Do you work with international clients?', 'Yes. International customers can pay in USD by card, and we work remotely across time zones.'],
            ['How do I get support?', 'Email or raise a ticket during business hours. Enterprise plans include a dedicated account manager.'],
        ]])
    </div>
</section>

{{-- 8. CTA --}}
@include('partials.cta')
@endsection
