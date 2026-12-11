@extends('layouts.site')
@section('title', 'Pricing — CRM, HRMS, Web Development & SEO Plans')
@section('description', 'Transparent pricing for CRM software, HRMS & payroll, web development packages and SEO plans. Pay securely in INR or USD with no auto-debit.')

@php $currency = current_currency(); @endphp

@section('content')
{{-- 1. Hero --}}
<section class="page-hero center">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a> <x-icon name="chevron-right" /> <span>Pricing</span></nav>
        <span class="eyebrow eyebrow-light"><span class="dot"></span> Transparent pricing</span>
        <h1>Plans that grow with your business</h1>
        <p class="lead">Every product and service has a published price. Choose monthly, yearly or one-time — and pay only for the term you choose.</p>
        <div class="hero-meta">
            <span><x-icon name="refresh" /> No auto-debit</span>
            <span><x-icon name="receipt" /> {{ setting('tax_label') }} invoice included</span>
            <span><x-icon name="globe" /> INR &amp; USD</span>
            <span><x-icon name="shield" /> Secure checkout</span>
        </div>
    </div>
</section>

{{-- 2. Plans --}}
<section class="section">
    <div class="container reveal">@include('partials.pricing-tabs', ['categories' => $categories, 'scopeId' => 'pricing'])</div>
</section>

{{-- 3. Every plan includes --}}
<section class="section section-soft">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> Included as standard</span>
            <h2>Every plan comes with</h2>
            <p>Whatever you buy, these are always part of the package.</p>
        </div>
        <div class="grid grid-3">
            @foreach ([
                ['rocket', 'Guided onboarding', 'A kick-off call and setup by our team, so you are productive from day one.'],
                ['headset', 'Human support', 'Email and ticket support during business hours, from people who know your setup.'],
                ['shield', 'Security & backups', 'SSL encryption, access control and daily backups for every hosted plan.'],
                ['receipt', 'Proper invoices', 'A downloadable invoice for every payment, with your GSTIN if you provide it.'],
                ['refresh', 'Free minor updates', 'Improvements and fixes to the software during your active term.'],
                ['database', 'Data ownership', 'Export your data any time. We never sell or share it.'],
            ] as [$icon, $t, $d])
                <div class="card card-hover feature-row reveal"><span class="tile"><x-icon :name="$icon" /></span><div><h3>{{ $t }}</h3><p>{{ $d }}</p></div></div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. Billing explained --}}
<section class="section">
    <div class="container split">
        <div class="reveal">
            <span class="eyebrow"><span class="dot"></span> How billing works</span>
            <h2>Simple, prepaid and fully transparent</h2>
            <p class="lead">You see the full amount, including tax, before you pay. Nothing is charged automatically after that.</p>
            <ul class="tick-list mt-1">
                <li><span class="tick"><x-icon name="check" /></span> Monthly plans are prepaid for one month</li>
                <li><span class="tick"><x-icon name="check" /></span> Yearly plans cost the same as 10 months — 2 months free</li>
                <li><span class="tick"><x-icon name="check" /></span> One-time packages and licences are paid once</li>
                <li><span class="tick"><x-icon name="check" /></span> Renewal reminders are emailed before expiry</li>
                <li><span class="tick"><x-icon name="check" /></span> Upgrade any time and pay only the difference</li>
            </ul>
        </div>
        <div class="card reveal" style="padding:34px">
            <div class="card-title"><h3>Accepted payment methods</h3><span class="pill pill-green"><x-icon name="lock" /> Secure</span></div>
            <div class="grid grid-2" style="gap:14px">
                @foreach ([['phone', 'UPI', 'All major UPI apps'], ['card', 'Debit & credit cards', 'Visa, Mastercard, RuPay'], ['building', 'Net banking', 'Major Indian banks'], ['wallet', 'Wallets', 'Popular mobile wallets'], ['globe', 'International cards', 'Pay in USD'], ['receipt', 'Invoice', 'Issued instantly']] as [$icon, $t, $d])
                    <div class="feature-row" style="align-items:center"><span class="tile" style="width:42px;height:42px"><x-icon :name="$icon" /></span><div><strong style="color:var(--ink);display:block;font-size:.95rem">{{ $t }}</strong><span class="small muted">{{ $d }}</span></div></div>
                @endforeach
            </div>
            <p class="small muted mt-1 mb-0">Payments are processed by PCI-DSS compliant payment partners. Your card and UPI details never reach our servers.</p>
        </div>
    </div>
</section>

{{-- 5. Comparison --}}
<section class="section section-soft">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><span class="dot"></span> Compare</span>
            <h2>Which solution is right for you?</h2>
        </div>
        <div class="table-wrap reveal">
            <table class="table compare">
                <thead><tr><th>Solution</th><th>Type</th><th>Billing</th><th>Starts at</th><th>Delivery</th><th></th></tr></thead>
                <tbody>
                @foreach ($categories as $cat)
                    @php $first = $cat->activePlans->sortBy(fn ($p) => $p->priceFor($currency, $p->cycles()[0]))->first(); @endphp
                    <tr>
                        <td><span style="display:inline-flex;gap:.6rem;align-items:center"><x-icon :name="$cat->icon" style="color:var(--blue-600)" /> {{ $cat->name }}</span></td>
                        <td>{{ $cat->type === 'product' ? 'Software' : 'Service' }}</td>
                        <td>{{ $cat->activePlans->pluck('billing')->unique()->map(fn ($b) => $b === 'subscription' ? 'Monthly / yearly' : 'One-time')->implode(', ') }}</td>
                        <td><strong style="color:var(--ink)">{{ $first ? money($first->priceFor($currency, $first->cycles()[0]), $currency) : '—' }}</strong></td>
                        <td>{{ $first?->delivery ?? '—' }}</td>
                        <td class="num"><a href="{{ $cat->url() }}" class="link-arrow">Details <x-icon name="arrow-right" /></a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- 6. Custom quote --}}
<section class="section">
    <div class="container grid grid-2">
        <div class="card highlight-card reveal" style="padding:36px">
            <span class="tile"><x-icon name="sparkles" /></span>
            <h3 style="font-size:1.4rem;margin-top:1.2rem">Need a custom solution?</h3>
            <p>Custom modules, integrations, larger teams or a combination of services — we’ll send you a written quotation with a fixed price and timeline.</p>
            <a href="{{ url('/contact') }}" class="btn btn-white mt-1">Request a quotation <x-icon name="arrow-right" class="icon icon-arrow" /></a>
        </div>
        <div class="card reveal" style="padding:36px">
            <span class="tile"><x-icon name="refresh" /></span>
            <h3 style="font-size:1.4rem;margin-top:1.2rem">Fair refund policy</h3>
            <p class="muted">Monthly software plans: 7-day refund for first-time buyers. Yearly plans: 14 days. Web projects: full refund before the design stage starts.</p>
            <a href="{{ url('/refund-policy') }}" class="btn btn-outline mt-1">Read the refund policy</a>
        </div>
    </div>
</section>

{{-- 7. FAQ --}}
<section class="section section-soft">
    <div class="container">
        @include('partials.faq', ['title' => 'Pricing & billing FAQs', 'faqs' => [
            ['Are prices inclusive of tax?', 'Prices are shown before tax. For INR payments, '.setting('tax_label').' at '.(float) setting('tax_rate_inr').'% is added at checkout and shown clearly before you pay.'],
            ['Which currency will I be charged in?', 'You choose INR or USD using the switch at the top of the page. The currency shown at checkout is the currency you are charged in.'],
            ['Is there a free trial?', 'Instead of a trial, we offer a live demo and a 7-day refund window on first-time monthly software plans, so you can evaluate safely.'],
            ['Can I switch plans later?', 'Yes. You can upgrade at any time and pay the difference for the remaining term. Downgrades take effect at your next renewal.'],
            ['Do you offer discounts for yearly payment?', 'Yes. Yearly plans cost the same as ten months of the monthly price — two months free.'],
            ['What happens when my plan expires?', 'We remind you before expiry. If you do not renew, your access pauses and your data is kept for 30 days so you can renew or export it.'],
        ]])
    </div>
</section>

{{-- 8. CTA --}}
@include('partials.cta', ['title' => 'Still deciding? Let us recommend a plan.', 'text' => 'Tell us about your business and we’ll suggest the right plan — free, with no obligation.'])
@endsection
