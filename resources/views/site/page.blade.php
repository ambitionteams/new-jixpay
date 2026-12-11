@extends('layouts.site')
@section('title', $page->title)
@section('description', $page->summary)

@php
    $icons = ['privacy-policy' => 'lock', 'terms-and-conditions' => 'scale', 'refund-policy' => 'refresh', 'cancellation-policy' => 'x', 'shipping-and-delivery-policy' => 'truck', 'pricing-policy' => 'tag', 'cookie-policy' => 'cookie', 'disclaimer' => 'info'];
@endphp

@section('content')
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a> <x-icon name="chevron-right" /> <a href="{{ url('/legal') }}">Legal</a> <x-icon name="chevron-right" /> <span>{{ $page->title }}</span></nav>
        <span class="eyebrow eyebrow-light"><span class="dot"></span> Legal</span>
        <h1>{{ $page->title }}</h1>
        <p class="lead">{{ $page->summary }}</p>
        <div class="hero-meta"><span><x-icon name="calendar" /> Last updated {{ $page->updated_at?->format('d F Y') }}</span><span><x-icon name="building" /> {{ setting('legal_name') ?: setting('site_name') }}</span></div>
    </div>
</section>

<section class="section">
    <div class="container legal-layout">
        <aside class="no-print">
            <nav class="legal-nav" aria-label="Policies">
                <strong>Policies</strong>
                @foreach ($pages as $p)
                    <a href="{{ url('/'.$p->slug) }}" class="{{ $p->slug === $page->slug ? 'active' : '' }}"><x-icon :name="$icons[$p->slug] ?? 'file'" /> {{ $p->title }}</a>
                @endforeach
            </nav>
            <div class="card mt-1" style="padding:22px">
                <h3 style="font-size:1rem">Questions about this policy?</h3>
                <p class="small muted">We’re happy to help.</p>
                <a href="{{ url('/contact') }}" class="btn btn-primary btn-sm btn-block">Contact us</a>
            </div>
        </aside>
        <div>
            <article class="prose-card prose">{!! $page->renderedBody() !!}</article>
            <div class="info-grid mt-2">
                <div><small>Business</small><span>{{ setting('legal_name') ?: setting('site_name') }}</span></div>
                <div><small>Email</small><span>{{ setting('support_email') ?: '—' }}</span></div>
                <div><small>Phone</small><span>{{ setting('support_phone') ?: '—' }}</span></div>
                <div><small>Address</small><span>{{ setting('address') ?: '—' }}</span></div>
            </div>
            <div class="no-print" style="display:flex;gap:.8rem;flex-wrap:wrap;margin-top:1.4rem">
                <button onclick="window.print()" class="btn btn-outline btn-sm"><x-icon name="printer" /> Print this policy</button>
                <a href="{{ url('/legal') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" /> All policies</a>
            </div>
        </div>
    </div>
</section>
@endsection
