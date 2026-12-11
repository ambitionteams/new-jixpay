@extends('layouts.site')
@section('title', $category->name.' — Plans & Pricing')
@section('description', $category->summary)

@php
    $currency = current_currency();
    $c = $content;
    $hasYearly = $category->activePlans->contains(fn ($p) => in_array('yearly', $p->cycles(), true));
    $others = \App\Models\Category::active()->where('id', '!=', $category->id)->get();
@endphp

@section('content')
{{-- 1. Hero --}}
<section class="hero">
    <div class="container hero-grid">
        <div class="reveal">
            <nav class="breadcrumb" style="color:var(--muted)" aria-label="Breadcrumb"><a href="{{ url('/') }}" style="color:var(--muted)">Home</a> <x-icon name="chevron-right" /> <a href="{{ url('/solutions') }}" style="color:var(--muted)">Solutions</a> <x-icon name="chevron-right" /> <span>{{ $category->name }}</span></nav>
            <span class="eyebrow"><span class="dot"></span> {{ $c['eyebrow'] }}</span>
            <h1>{{ $c['title'] }} <span class="text-gradient">{{ $c['highlight'] }}</span></h1>
            <p class="lead">{{ $c['intro'] }}</p>
            <div class="hero-actions">
                <a href="#plans" class="btn btn-primary btn-lg">See plans &amp; pricing <x-icon name="arrow-right" class="icon icon-arrow" /></a>
                <a href="{{ url('/contact') }}?interest={{ urlencode($category->name) }}" class="btn btn-outline btn-lg">Request a demo</a>
            </div>
            @if ($c['bullets'])
                <ul class="checks">@foreach ($c['bullets'] as $b)<li><x-icon name="check-circle" /> {{ $b }}</li>@endforeach</ul>
            @endif
        </div>
        <div class="reveal">@include('partials.mockup', ['type' => $c['mockup']])</div>
    </div>
</section>

{{-- 2. Facts --}}
@if ($c['facts'])
<div class="container stats-overlap reveal">
    <div class="stats">@foreach ($c['facts'] as [$v, $l])<div><strong>{{ $v }}</strong><span>{{ $l }}</span></div>@endforeach</div>
</div>
@endif

{{-- 3. Features --}}
@if ($c['features'])
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> Features</span>
            <h2>{{ $c['features_title'] }}</h2>
            <p>{{ $category->summary }}</p>
        </div>
        <div class="grid grid-3">
            @foreach ($c['features'] as [$icon, $title, $text])
                <div class="card card-hover feature reveal"><span class="tile"><x-icon :name="$icon" /></span><h3>{{ $title }}</h3><p class="mb-0">{{ $text }}</p></div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 4. Modules & what's included --}}
@if ($c['modules'] || $c['included'])
<section class="section section-soft">
    <div class="container split">
        <div class="reveal">
            <span class="eyebrow"><span class="dot"></span> {{ $category->type === 'product' ? 'Modules' : 'Technologies & deliverables' }}</span>
            <h2>{{ $category->type === 'product' ? 'Everything included in one platform' : 'Modern tools, proven methods' }}</h2>
            <p class="lead">{{ $category->type === 'product' ? 'Switch modules on or off to match your process. Your plan decides the number of users and the support level, not which essential features you get.' : 'We use reliable, well-supported technologies and practices, so your project is easy to maintain and grow.' }}</p>
            <div class="chips mt-1">@foreach ($c['modules'] as $m)<span class="chip"><x-icon name="check" /> {{ $m }}</span>@endforeach</div>
        </div>
        <div class="side-panel reveal">
            <h3>Included with every plan</h3>
            <p>No hidden extras: each {{ strtolower($category->name) }} plan comes with:</p>
            <ul class="tick-list mt-1">@foreach ($c['included'] as $item)<li><span class="tick"><x-icon name="check" /></span> {{ $item }}</li>@endforeach</ul>
        </div>
    </div>
</section>
@endif

{{-- 5. Process --}}
@if ($c['steps'])
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> How it works</span>
            <h2>{{ $category->type === 'product' ? 'Live in days, not months' : 'A clear process from start to finish' }}</h2>
            <p>You always know what happens next and when.</p>
        </div>
        <div class="steps reveal">@foreach ($c['steps'] as [$t, $d])<div class="step"><h3>{{ $t }}</h3><p>{{ $d }}</p></div>@endforeach</div>
    </div>
</section>
@endif

{{-- 6. Pricing --}}
<section class="section section-soft" id="plans">
    <div class="container" id="cat-pricing">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> Pricing</span>
            <h2>{{ $category->name }} plans</h2>
            <p>Choose a plan and pay securely online. Prices in {{ $currency === 'INR' ? 'Indian Rupees' : 'US Dollars' }}{{ setting($currency === 'INR' ? 'tax_rate_inr' : 'tax_rate_usd') > 0 ? ', exclusive of '.setting('tax_label') : '' }}.</p>
        </div>
        @if ($hasYearly)
            <div class="pricing-controls"><span class="toggle">Monthly <button type="button" class="switch" role="switch" aria-checked="false" aria-label="Show yearly prices" data-cycle-toggle="#cat-pricing"></button> Yearly <span class="save-badge">2 months free</span></span></div>
        @endif
        <div class="plans reveal" data-cycle="monthly">
            @forelse ($category->activePlans as $plan)
                @include('partials.plan-card', ['plan' => $plan, 'currency' => $currency])
            @empty
                <div class="card empty" style="grid-column:1/-1">New plans are coming soon. <a href="{{ url('/contact') }}">Contact us</a> for a quotation.</div>
            @endforelse
        </div>
        <div class="pricing-note">
            <span><x-icon name="refresh" /> No auto-renewal</span>
            <span><x-icon name="receipt" /> Instant invoice</span>
            <span><x-icon name="shield" /> <a href="{{ url('/refund-policy') }}">Refund policy</a> applies</span>
            <span><x-icon name="headset" /> Need something custom? <a href="{{ url('/contact') }}">Get a quote</a></span>
        </div>
    </div>
</section>

{{-- 7. Use cases --}}
@if ($c['usecases'])
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> Who it’s for</span>
            <h2>Made for businesses like yours</h2>
            <p>Teams in many industries use {{ strtolower($category->name) }} to work faster and serve customers better.</p>
        </div>
        <div class="grid grid-3">
            @foreach ($c['usecases'] as [$icon, $t, $d])
                <div class="card card-hover feature-row reveal"><span class="tile tile-solid"><x-icon :name="$icon" /></span><div><h3>{{ $t }}</h3><p>{{ $d }}</p></div></div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 8. FAQ --}}
@if ($c['faqs'])
<section class="section section-soft">
    <div class="container">@include('partials.faq', ['faqs' => $c['faqs'], 'title' => $category->name.' FAQs'])</div>
</section>
@endif

{{-- 9. Other solutions --}}
@if ($others->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> More from {{ setting('site_name') }}</span>
            <h2>Complete your toolkit</h2>
        </div>
        <div class="grid grid-3">
            @foreach ($others as $o)
                <a href="{{ $o->url() }}" class="card card-hover feature reveal" style="color:inherit"><span class="tile"><x-icon :name="$o->icon" /></span><h3>{{ $o->name }}</h3><p>{{ $o->tagline }}</p><span class="link-arrow">Explore <x-icon name="arrow-right" /></span></a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 10. CTA --}}
@include('partials.cta', ['title' => 'Start with '.$category->name.' today', 'text' => 'Pick a plan and pay securely online, or ask us for a free consultation and recommendation.'])
@endsection
