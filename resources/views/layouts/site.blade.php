@php
    $cartCount = \App\Support\Cart::count();
    $siteName = setting('site_name');
    $navCategories = \App\Models\Category::active()->get();
    $currency = current_currency();
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle ? $pageTitle.' | '.$siteName : $siteName.' — '.setting('tagline');
    $description = trim($__env->yieldContent('description')) ?: 'Buy ready-made CRM and HRMS software, professional web development and SEO services with transparent pricing and secure online payment.';
    $gatewayNames = array_filter([setting('razorpay_enabled') === '1' ? 'Razorpay' : null, setting('cashfree_enabled') === '1' ? 'Cashfree' : null, setting('stripe_enabled') === '1' ? 'Stripe' : null]);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#1a43c9">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">
    @hasSection('noindex')<meta name="robots" content="noindex, nofollow">@endif
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet"></noscript>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    <script type="application/ld+json">{!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => setting('legal_name') ?: $siteName,
        'alternateName' => $siteName,
        'url' => url('/'),
        'email' => setting('support_email') ?: null,
        'telephone' => setting('support_phone') ?: null,
        'address' => setting('address') ?: null,
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script>document.documentElement.classList.add("js")</script>
    @stack('head')
</head>
<body>
<a class="sr-only" href="#main">Skip to content</a>

<div class="topbar">
    <div class="container">
        <div class="topbar-links">
            @if (setting('support_email'))<a href="mailto:{{ setting('support_email') }}"><x-icon name="mail" /> {{ setting('support_email') }}</a>@endif
            @if (setting('support_phone'))<a href="tel:{{ preg_replace('/[^\d+]/', '', setting('support_phone')) }}"><x-icon name="phone" /> {{ setting('support_phone') }}</a>@endif
            <a href="{{ url('/contact') }}"><x-icon name="clock" /> {{ setting('business_hours') }}</a>
        </div>
        <form method="POST" action="{{ url('/currency') }}" class="currency-switch" aria-label="Currency">
            @csrf
            @foreach (['INR' => '₹ INR', 'USD' => '$ USD'] as $code => $label)
                <button type="submit" name="currency" value="{{ $code }}" class="{{ $currency === $code ? 'active' : '' }}" aria-pressed="{{ $currency === $code ? 'true' : 'false' }}">{{ $label }}</button>
            @endforeach
        </form>
    </div>
</div>

<header class="navbar">
    <div class="container">
        <a href="{{ url('/') }}" class="brand" aria-label="{{ $siteName }} home">
            <x-brand-mark />
            <span class="brand-text">{{ brand_name() }}<small>Software &amp; Services</small></span>
        </a>
        <a href="{{ url('/cart') }}" class="cart-link cart-mobile" aria-label="Cart"><x-icon name="cart" />@if ($cartCount)<span class="cart-count">{{ $cartCount }}</span>@endif</a>
        <button class="nav-toggle" aria-label="Open menu" aria-expanded="false"><x-icon name="menu" /></button>
        <ul class="nav-links">
            <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
            <li class="has-dropdown">
                <button type="button" aria-expanded="false">Solutions <x-icon name="chevron-down" /></button>
                <div class="dropdown">
                    @foreach ($navCategories as $cat)
                        <a href="{{ $cat->url() }}">
                            <span class="tile"><x-icon :name="$cat->icon" /></span>
                            <span><strong>{{ $cat->name }}</strong><span>{{ $cat->tagline }}</span></span>
                        </a>
                    @endforeach
                    <div class="dropdown-foot"><span class="muted">Not sure what fits?</span><a href="{{ url('/solutions') }}" class="link-arrow" style="padding:0">Compare all solutions <x-icon name="arrow-right" /></a></div>
                </div>
            </li>
            <li><a href="{{ url('/pricing') }}" class="{{ request()->is('pricing') ? 'active' : '' }}">Pricing</a></li>
            <li><a href="{{ url('/about') }}" class="{{ request()->is('about') ? 'active' : '' }}">About</a></li>
            <li><a href="{{ url('/contact') }}" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a></li>
            <li class="nav-mobile-cta">
                @auth
                    <a href="{{ auth()->user()->is_admin ? admin_url() : url('/dashboard') }}" class="btn btn-primary btn-sm">My account</a>
                @else
                    <a href="{{ url('/login') }}" class="btn btn-outline btn-sm">Sign in</a>
                    <a href="{{ url('/pricing') }}" class="btn btn-primary btn-sm">Get started</a>
                @endauth
            </li>
        </ul>
        <div class="nav-cta">
            <a href="{{ url('/cart') }}" class="cart-link" aria-label="Cart"><x-icon name="cart" />@if ($cartCount)<span class="cart-count">{{ $cartCount }}</span>@endif</a>
            @auth
                <a href="{{ auth()->user()->is_admin ? admin_url() : url('/dashboard') }}" class="btn btn-outline btn-sm"><x-icon name="user" /> {{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }}</a>
            @else
                <a href="{{ url('/login') }}" class="btn btn-outline btn-sm">Sign in</a>
            @endauth
            <a href="{{ url('/pricing') }}" class="btn btn-primary btn-sm">Get started <x-icon name="arrow-right" class="icon icon-arrow" /></a>
        </div>
    </div>
</header>

<main id="main">
    @if (session('status') || session('warning') || $errors->has('payment'))
        <div class="flash-wrap"><div class="container">
            @if (session('status'))<div class="alert alert-success"><x-icon name="check-circle" /> <span>{{ session('status') }}</span></div>@endif
            @if (session('warning'))<div class="alert alert-warning"><x-icon name="alert" /> <span>{{ session('warning') }}</span></div>@endif
            @error('payment')<div class="alert alert-error"><x-icon name="alert" /> <span>{{ $message }}</span></div>@enderror
        </div></div>
    @endif
    @yield('content')
</main>

<footer class="footer">
    <svg class="footer-wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40 C 240 90 480 0 720 30 C 960 60 1200 10 1440 40 L1440 90 L0 90 Z"/></svg>
    <div class="footer-body">
        <div class="container">
            <div class="footer-strip">
                <div class="footer-strip-text">
                    <span class="footer-kicker"><x-icon name="sparkles" /> Let’s build together</span>
                    <h3>Have a project or need a plan recommendation?</h3>
                </div>
                <div class="footer-strip-actions">
                    <a href="{{ url('/contact') }}" class="btn btn-white">Get a free consultation <x-icon name="arrow-right" class="icon icon-arrow" /></a>
                    @if (setting('whatsapp'))<a href="https://wa.me/{{ preg_replace('/\D/', '', setting('whatsapp')) }}" class="btn btn-ghost-white" target="_blank" rel="noopener"><x-icon name="message" /> WhatsApp</a>@endif
                </div>
            </div>

            <div class="footer-grid">
                <div class="footer-about">
                    <a href="{{ url('/') }}" class="brand"><x-brand-mark /><span class="brand-text">{{ brand_name() }}<small>Software &amp; Services</small></span></a>
                    <p>{{ setting('tagline') }}. Transparent prices, secure online payments and real people to help you.</p>
                    <div class="footer-contact">
                        @if (setting('support_email'))<a href="mailto:{{ setting('support_email') }}"><span><x-icon name="mail" /></span> {{ setting('support_email') }}</a>@endif
                        @if (setting('support_phone'))<a href="tel:{{ preg_replace('/[^\d+]/', '', setting('support_phone')) }}"><span><x-icon name="phone" /></span> {{ setting('support_phone') }}</a>@endif
                        @if (setting('address'))<div><span><x-icon name="map" /></span> {{ setting('address') }}</div>@endif
                        <div><span><x-icon name="clock" /></span> {{ setting('business_hours') }}</div>
                    </div>
                </div>
                <div>
                    <h4>Products</h4>
                    <ul>
                        @foreach ($navCategories->where('type', 'product') as $cat)<li><a href="{{ $cat->url() }}">{{ $cat->name }}</a></li>@endforeach
                        <li><a href="{{ url('/pricing') }}">Pricing</a></li>
                    </ul>
                    <h4 class="mt-2">Services</h4>
                    <ul>
                        @foreach ($navCategories->where('type', 'service') as $cat)<li><a href="{{ $cat->url() }}">{{ $cat->name }}</a></li>@endforeach
                    </ul>
                </div>
                <div>
                    <h4>Company</h4>
                    <ul>
                        <li><a href="{{ url('/about') }}">About us</a></li>
                        <li><a href="{{ url('/solutions') }}">All solutions</a></li>
                        <li><a href="{{ url('/contact') }}">Contact us</a></li>
                        <li><a href="{{ url('/login') }}">Customer login</a></li>
                        <li><a href="{{ url('/register') }}">Create account</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="{{ url('/privacy-policy') }}">Privacy Policy</a></li>
                        <li><a href="{{ url('/terms-and-conditions') }}">Terms &amp; Conditions</a></li>
                        <li><a href="{{ url('/refund-policy') }}">Refund Policy</a></li>
                        <li><a href="{{ url('/cancellation-policy') }}">Cancellation Policy</a></li>
                        <li><a href="{{ url('/shipping-and-delivery-policy') }}">Shipping &amp; Delivery</a></li>
                        <li><a href="{{ url('/legal') }}">All policies</a></li>
                    </ul>
                </div>
                <div class="footer-pay">
                    <h4>Secure payments</h4>
                    <p class="small">{{ $gatewayNames ? 'Checkout powered by '.implode(' & ', $gatewayNames).'.' : 'Payments go through PCI-DSS compliant gateways.' }} We never store card or UPI details.</p>
                    <div class="pay-badges">
                        <span><x-icon name="phone" /> UPI</span>
                        <span><x-icon name="card" /> Cards</span>
                        <span><x-icon name="building" /> Net banking</span>
                        <span><x-icon name="wallet" /> Wallets</span>
                        <span><x-icon name="shield" /> SSL secured</span>
                    </div>
                </div>
            </div>
            <div class="footer-mark" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::before($siteName, ' ') ?: $siteName) }}</div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <span>© {{ date('Y') }} {{ setting('legal_name') ?: $siteName }}. All rights reserved.</span>
            <nav>
                <a href="{{ url('/pricing-policy') }}">Pricing Policy</a>
                <a href="{{ url('/cookie-policy') }}">Cookie Policy</a>
                <a href="{{ url('/disclaimer') }}">Disclaimer</a>
                <a href="{{ url('/sitemap.xml') }}">Sitemap</a>
            </nav>
            <a href="#main" class="to-top" aria-label="Back to top"><x-icon name="arrow-right" /></a>
        </div>
    </div>
</footer>
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
