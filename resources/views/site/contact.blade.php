@extends('layouts.site')
@section('title', 'Contact Us')
@section('description', 'Contact '.setting('site_name').' for CRM, HRMS, web development and SEO enquiries, demos, quotations and support.')

@php $phoneLink = preg_replace('/[^\d+]/', '', (string) setting('support_phone')); @endphp

@section('content')
{{-- 1. Hero --}}
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a> <x-icon name="chevron-right" /> <span>Contact</span></nav>
        <span class="eyebrow eyebrow-light"><span class="dot"></span> Contact us</span>
        <h1>Let’s talk about your business</h1>
        <p class="lead">Questions about a plan, a demo request, a custom quotation or support for an existing order — we reply to every message within one business day.</p>
        <div class="hero-meta"><span><x-icon name="clock" /> {{ setting('business_hours') }}</span><span><x-icon name="message" /> Reply within 1 business day</span></div>
    </div>
</section>

{{-- 2. Contact cards --}}
<section class="section-tight" style="margin-top:-40px;position:relative;z-index:2">
    <div class="container grid grid-4">
        <div class="card contact-card reveal"><span class="tile tile-solid"><x-icon name="mail" /></span><div><h3>Email</h3>@if (setting('support_email'))<a href="mailto:{{ setting('support_email') }}">{{ setting('support_email') }}</a>@else<p>Use the form below</p>@endif</div></div>
        <div class="card contact-card reveal"><span class="tile tile-solid"><x-icon name="phone" /></span><div><h3>Phone</h3>@if (setting('support_phone'))<a href="tel:{{ $phoneLink }}">{{ setting('support_phone') }}</a>@else<p>Request a call below</p>@endif</div></div>
        <div class="card contact-card reveal"><span class="tile tile-solid"><x-icon name="map" /></span><div><h3>Office</h3><p>{{ setting('address') ?: 'Address available on request' }}</p></div></div>
        <div class="card contact-card reveal"><span class="tile tile-solid"><x-icon name="clock" /></span><div><h3>Business hours</h3><p>{{ setting('business_hours') }}</p></div></div>
    </div>
</section>

{{-- 3. Form + side panel --}}
<section class="section" style="padding-top:clamp(40px,6vw,64px)">
    <div class="container checkout-grid">
        <div class="card reveal" style="padding:clamp(24px,4vw,40px)">
            <h2 style="font-size:1.7rem">Send us a message</h2>
            <p class="muted">Fill in the form and the right person from our team will get back to you.</p>
            @if (session('status'))<div class="alert alert-success"><x-icon name="check-circle" /> <span>{{ session('status') }}</span></div>@endif
            <form method="POST" action="{{ url('/contact') }}" class="form-grid" novalidate>
                @csrf
                <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="field"><label for="name">Full name</label><input id="name" name="name" class="input @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()?->name) }}" required autocomplete="name">@error('name')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" class="input @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()?->email) }}" required autocomplete="email">@error('email')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="phone">Phone <span class="opt">(optional)</span></label><input id="phone" name="phone" class="input" value="{{ old('phone', auth()->user()?->phone) }}" autocomplete="tel"></div>
                <div class="field"><label for="company">Company <span class="opt">(optional)</span></label><input id="company" name="company" class="input" value="{{ old('company', auth()->user()?->company) }}" autocomplete="organization"></div>
                <div class="field"><label for="interest">I’m interested in</label>
                    <select id="interest" name="interest" class="input">
                        @foreach ($categories as $cat)<option @selected(old('interest', request('interest')) === $cat->name)>{{ $cat->name }}</option>@endforeach
                        <option @selected(old('interest') === 'Custom project')>Custom project</option>
                        <option @selected(old('interest') === 'Support for an order')>Support for an order</option>
                        <option @selected(old('interest') === 'Other')>Other</option>
                    </select>
                </div>
                <div class="field"><label for="budget">Budget <span class="opt">(optional)</span></label>
                    <select id="budget" name="budget" class="input"><option value="">Select a range</option>@foreach (['Under ₹25,000 / $300', '₹25,000 – ₹1,00,000', '₹1,00,000 – ₹5,00,000', 'Above ₹5,00,000', 'Not sure yet'] as $b)<option @selected(old('budget') === $b)>{{ $b }}</option>@endforeach</select>
                </div>
                <div class="field full"><label for="message">How can we help?</label><textarea id="message" name="message" class="input @error('message') is-invalid @enderror" required placeholder="Tell us about your business and what you need…">{{ old('message') }}</textarea>@error('message')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field full"><label class="check"><input type="checkbox" name="consent" value="1" @checked(old('consent'))> <span>I agree that {{ setting('site_name') }} may use these details to respond to my enquiry, as described in the <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>.</span></label>@error('consent')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field full"><button class="btn btn-primary btn-lg" type="submit">Send message <x-icon name="arrow-right" class="icon icon-arrow" /></button></div>
            </form>
        </div>
        <aside class="side-panel reveal">
            <h3>What happens next?</h3>
            <ul class="timeline" style="margin:1.4rem 0 2rem">
                @foreach ([['inbox', 'We review your message', 'Usually within a few hours on business days.'], ['phone', 'A quick call or email', 'We ask questions to understand your needs.'], ['file', 'Recommendation or quote', 'A plan suggestion or a written quotation.'], ['rocket', 'Kick-off', 'Pay online and we begin onboarding.']] as [$icon, $t, $d])
                    <li><span class="dot" style="background:rgba(255,255,255,.1);color:#8fb3ff"><x-icon :name="$icon" /></span><div><strong style="color:#fff">{{ $t }}</strong><span style="color:#a9bdf5">{{ $d }}</span></div></li>
                @endforeach
            </ul>
            <h3>Prefer self-service?</h3>
            <p>Browse plans and buy online — onboarding starts automatically after payment.</p>
            <a href="{{ url('/pricing') }}" class="btn btn-white mt-1">View pricing <x-icon name="arrow-right" class="icon icon-arrow" /></a>
        </aside>
    </div>
</section>

{{-- 4. Support channels --}}
<section class="section section-soft">
    <div class="container">
        <div class="section-head reveal"><span class="eyebrow"><span class="dot"></span> Support</span><h2>How to reach the right team</h2></div>
        <div class="grid grid-3">
            <div class="card card-hover feature reveal"><span class="tile"><x-icon name="briefcase" /></span><h3>Sales &amp; demos</h3><p>Plan recommendations, product demos and custom quotations. Choose your product in the form above.</p></div>
            <div class="card card-hover feature reveal"><span class="tile"><x-icon name="headset" /></span><h3>Customer support</h3><p>Existing customers can write to us with their order number for setup, how-to and technical help.</p></div>
            <div class="card card-hover feature reveal"><span class="tile"><x-icon name="receipt" /></span><h3>Billing &amp; refunds</h3><p>Questions about invoices, payments or refunds. See the <a href="{{ url('/refund-policy') }}">Refund Policy</a> first.</p></div>
        </div>
    </div>
</section>

{{-- 5. Response commitments --}}
<section class="section">
    <div class="container">
        <div class="stats reveal">
            <div><strong>1 day</strong><span>First response on business days</span></div>
            <div><strong>2 days</strong><span>Refund request acknowledgement</span></div>
            <div><strong>5–7 days</strong><span>Approved refunds processed</span></div>
            <div><strong>30 days</strong><span>Data kept after a plan ends</span></div>
        </div>
    </div>
</section>

{{-- 6. FAQ --}}
<section class="section section-soft">
    <div class="container">
        @include('partials.faq', ['title' => 'Before you write to us', 'faqs' => [
            ['Can I get a live demo?', 'Yes. Choose CRM or HRMS in the form and we will schedule a 30-minute online demo at a time that suits you.'],
            ['I paid but haven’t heard from you. What should I do?', 'Onboarding starts within one business day of payment. If you haven’t heard from us, reply to your order email or send the form above with your order number.'],
            ['How do I request a refund?', 'Email us from your registered address with your order number and the reason. See our Refund Policy for eligibility.'],
            ['Do you sign NDAs?', 'Yes, we are happy to sign a mutual NDA before discussing confidential project details.'],
            ['Can I visit your office?', 'Meetings are by appointment. Please contact us first so the right team member is available.'],
            ['Do you provide support on weekends?', 'Our support hours are '.setting('business_hours').'. Messages received outside these hours are answered on the next business day.'],
        ]])
    </div>
</section>

{{-- 7. CTA --}}
@include('partials.cta')
@endsection
