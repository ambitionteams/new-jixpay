@extends('layouts.site')
@section('title', 'About Us')
@section('description', 'Learn about '.setting('site_name').' — a software company providing ready-made CRM and HRMS software, web development and SEO services.')

@section('content')
{{-- 1. Hero --}}
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a> <x-icon name="chevron-right" /> <span>About us</span></nav>
        <span class="eyebrow eyebrow-light"><span class="dot"></span> About {{ setting('site_name') }}</span>
        <h1>We build software that helps businesses run better</h1>
        <p class="lead">{{ setting('site_name') }} is a software development company. We make ready-to-use business software and provide web development and SEO services, with honest pricing and dependable support.</p>
        <div class="hero-meta">
            <span><x-icon name="code" /> Software development</span>
            <span><x-icon name="layers" /> {{ $categories->count() }} solutions</span>
            <span><x-icon name="globe" /> Clients in India &amp; abroad</span>
        </div>
    </div>
</section>

{{-- 2. Who we are --}}
<section class="section">
    <div class="container split">
        <div class="photo-wrap reveal">
            <div class="photo"><img src="{{ asset('images/workspace.jpg') }}" alt="Our development workspace" loading="lazy" width="1000" height="667"></div>
            <div class="float-card" style="left:-18px;bottom:-26px"><span class="tile tile-solid"><x-icon name="code" /></span><div><b>Built in-house</b>Design, code &amp; support</div></div>
        </div>
        <div class="reveal">
            <span class="eyebrow"><span class="dot"></span> Who we are</span>
            <h2>A focused team of developers, designers and marketers</h2>
            <p class="lead">We started with a simple observation: small and growing businesses need good software, but most tools are either too complex, too expensive or poorly supported.</p>
            <p>So we built ready-made CRM and HRMS products that we configure for each customer, and we offer the web development and SEO services that help those customers win business online. Everything is sold with a published price, a clear scope and written policies — so you always know what you are paying for.</p>
            @if (setting('legal_name'))<p class="small muted">{{ setting('site_name') }} is operated by <strong style="color:var(--ink)">{{ setting('legal_name') }}</strong>{{ setting('address') ? ', '.setting('address') : '' }}.</p>@endif
        </div>
    </div>
</section>

{{-- 3. Mission & vision --}}
<section class="section section-soft">
    <div class="container grid grid-3">
        <div class="card highlight-card reveal" style="padding:34px"><span class="tile"><x-icon name="target" /></span><h3 style="margin-top:1.2rem">Our mission</h3><p>Give every business access to reliable, affordable software and digital services that save time and grow revenue.</p></div>
        <div class="card reveal" style="padding:34px"><span class="tile"><x-icon name="eye" /></span><h3 style="margin-top:1.2rem">Our vision</h3><p class="muted">To be the most trusted technology partner for small and mid-sized businesses, known for clarity, quality and care.</p></div>
        <div class="card reveal" style="padding:34px"><span class="tile"><x-icon name="heart" /></span><h3 style="margin-top:1.2rem">Our promise</h3><p class="muted">Honest advice, published prices, delivery on time and support from people who know your setup.</p></div>
    </div>
</section>

{{-- 4. What we do --}}
<section class="section">
    <div class="container">
        <div class="section-head reveal"><span class="eyebrow"><span class="dot"></span> What we do</span><h2>Products and services we offer</h2><p>Every item below can be purchased online with a fixed, published price.</p></div>
        <div class="grid grid-4">
            @foreach ($categories as $cat)
                <a href="{{ $cat->url() }}" class="card card-hover feature reveal" style="color:inherit"><span class="tile tile-solid"><x-icon :name="$cat->icon" /></span><h3>{{ $cat->name }}</h3><p>{{ $cat->tagline }}</p><span class="link-arrow">View plans <x-icon name="arrow-right" /></span></a>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. Values --}}
<section class="section section-soft">
    <div class="container">
        <div class="section-head reveal"><span class="eyebrow"><span class="dot"></span> Our values</span><h2>What guides our work every day</h2></div>
        <div class="grid grid-3">
            @foreach ([
                ['scale', 'Honesty first', 'We tell you what our software can and cannot do, and we never promise results we cannot control.'],
                ['tag', 'Transparent pricing', 'Prices, taxes, refund windows and delivery times are always published upfront.'],
                ['award', 'Quality craftsmanship', 'Clean code, tested releases and thoughtful design in everything we ship.'],
                ['lock', 'Respect for data', 'We protect your information and your customers’ information as if it were our own.'],
                ['clock', 'Reliability', 'Clear timelines, regular updates and responses within one business day.'],
                ['sparkles', 'Continuous improvement', 'We listen to customer feedback and improve our products every month.'],
            ] as $i => [$icon, $t, $d])
                <div class="value-card card-hover reveal"><span class="num">0{{ $i + 1 }}</span><span class="tile"><x-icon :name="$icon" /></span><h3>{{ $t }}</h3><p>{{ $d }}</p></div>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. How we work --}}
<section class="section">
    <div class="container">
        <div class="section-head reveal"><span class="eyebrow"><span class="dot"></span> How we work</span><h2>A process built around you</h2></div>
        <div class="steps reveal">
            <div class="step"><h3>Listen</h3><p>We understand your business, users and goals before recommending anything.</p></div>
            <div class="step"><h3>Agree</h3><p>Scope, price and timeline are confirmed before work begins.</p></div>
            <div class="step"><h3>Deliver</h3><p>We build and configure with regular progress updates.</p></div>
            <div class="step"><h3>Support</h3><p>We stay with you after launch with training and help.</p></div>
        </div>
    </div>
</section>

{{-- 7. Technology --}}
<section class="section section-soft">
    <div class="container split">
        <div class="reveal">
            <span class="eyebrow"><span class="dot"></span> Technology</span>
            <h2>Built on proven, secure technology</h2>
            <p class="lead">We choose mature, well-supported technologies so your software stays fast, secure and easy to maintain for years.</p>
            <div class="chips mt-1">@foreach (['Laravel', 'PHP 8', 'MySQL', 'JavaScript', 'Vue / React', 'REST APIs', 'Linux servers', 'SSL / TLS', 'Git', 'Automated backups'] as $t)<span class="chip"><x-icon name="check" /> {{ $t }}</span>@endforeach</div>
        </div>
        <div class="grid grid-2 reveal" style="gap:16px">
            @foreach ([['shield', 'Security', 'Encryption, access control & audit logs'], ['cloud', 'Cloud hosting', 'Reliable servers with daily backups'], ['zap', 'Performance', 'Optimised for speed on every device'], ['refresh', 'Updates', 'Regular improvements & fixes']] as [$icon, $t, $d])
                <div class="card" style="padding:22px"><span class="tile"><x-icon :name="$icon" /></span><h3 style="font-size:1rem;margin-top:1rem">{{ $t }}</h3><p class="small muted">{{ $d }}</p></div>
            @endforeach
        </div>
    </div>
</section>

{{-- 8. Business details --}}
<section class="section">
    <div class="container-sm">
        <div class="section-head reveal"><span class="eyebrow"><span class="dot"></span> Company information</span><h2>Business details</h2><p>Official details of the business that operates this website.</p></div>
        <div class="info-grid reveal">
            <div><small>Brand name</small><span>{{ setting('site_name') }}</span></div>
            <div><small>Legal entity</small><span>{{ setting('legal_name') ?: '—' }}</span></div>
            <div><small>Email</small><span>{{ setting('support_email') ?: '—' }}</span></div>
            <div><small>Phone</small><span>{{ setting('support_phone') ?: '—' }}</span></div>
            <div><small>Registered address</small><span>{{ setting('address') ?: '—' }}</span></div>
            <div><small>{{ setting('gstin') ? 'GSTIN' : 'Business hours' }}</small><span>{{ setting('gstin') ?: setting('business_hours') }}</span></div>
        </div>
    </div>
</section>

{{-- 9. CTA --}}
@include('partials.cta', ['eyebrow' => 'Work with us', 'title' => 'Let’s build something great together', 'text' => 'Tell us about your business and we’ll recommend the right software or service.'])
@endsection
