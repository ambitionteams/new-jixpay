@php
    $siteName = setting('site_name');
    $currency = current_currency();
    $step = trim($__env->yieldContent('step')) ?: 'cart';
    $steps = ['cart' => ['Cart', url('/cart')], 'details' => ['Details', url('/checkout')], 'payment' => ['Payment', null]];
    $order = array_keys($steps);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | {{ $siteName }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet"></noscript>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    <script>document.documentElement.classList.add("js")</script>
</head>
<body class="ck-body">
<header class="ck-header">
    <div class="ck-container ck-header-row">
        <a href="{{ url('/') }}" class="brand" aria-label="{{ $siteName }} home">
            <x-brand-mark />
            <span class="brand-text">{{ brand_name() }}<small>Software &amp; Services</small></span>
        </a>
        <ol class="ck-steps" aria-label="Checkout progress">
            @foreach ($steps as $key => [$label, $href])
                @php $state = array_search($key, $order) < array_search($step, $order) ? 'done' : ($key === $step ? 'current' : ''); @endphp
                <li class="{{ $state }}">
                    @if ($state === 'done' && $href)<a href="{{ $href }}">@endif
                    <span class="ck-dot">@if ($state === 'done')<x-icon name="check" />@else{{ $loop->iteration }}@endif</span>{{ $label }}
                    @if ($state === 'done' && $href)</a>@endif
                </li>
            @endforeach
        </ol>
        <div class="ck-secure"><x-icon name="lock" /> <span>Secure checkout</span></div>
    </div>
</header>

<main class="ck-main">
    @if (session('status') || session('warning'))
        <div class="ck-container" style="padding-top:20px">
            @if (session('status'))<div class="alert alert-success mb-0"><x-icon name="check-circle" /> <span>{{ session('status') }}</span></div>@endif
            @if (session('warning'))<div class="alert alert-warning mb-0"><x-icon name="alert" /> <span>{{ session('warning') }}</span></div>@endif
        </div>
    @endif
    @yield('content')
</main>

<footer class="ck-footer">
    <div class="ck-container ck-footer-row">
        <span>© {{ date('Y') }} {{ setting('legal_name') ?: $siteName }}</span>
        <nav>
            <a href="{{ url('/refund-policy') }}">Refund policy</a>
            <a href="{{ url('/cancellation-policy') }}">Cancellation</a>
            <a href="{{ url('/terms-and-conditions') }}">Terms</a>
            <a href="{{ url('/privacy-policy') }}">Privacy</a>
            <a href="{{ url('/contact') }}">Help</a>
        </nav>
    </div>
</footer>
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
