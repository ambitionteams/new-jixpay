@php
    $me = auth()->user();
    $currency = current_currency();
    $cartCount = \App\Support\Cart::count();
    $pendingCount = $me->orders()->whereIn('status', ['pending', 'failed'])->count();
    $nav = [
        ['Overview', [
            ['dashboard', 'grid', 'Dashboard', null, 'dashboard'],
            ['services', 'layers', 'My services', null, 'services*'],
            ['orders', 'receipt', 'Orders', $pendingCount, 'orders*'],
            ['invoices', 'file', 'Invoices', null, 'invoices*'],
        ]],
        ['Billing', array_values(array_filter([
            \App\Support\Wallet::enabled() ? ['wallet', 'wallet', 'Wallet', null, 'wallet*'] : null,
            ['pricing', 'tag', 'Buy a plan', null, 'pricing'],
            ['cart', 'cart', 'Cart', $cartCount ?: null, 'cart*'],
        ]))],
        ['Account', [
            ['profile', 'user', 'Profile', null, 'profile'],
            ['settings', 'settings', 'Settings & security', null, 'settings*'],
            ['support', 'headset', 'Help & support', null, 'support'],
        ]],
    ];
    $initials = collect(explode(' ', trim($me->name)))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') · {{ setting('site_name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet"></noscript>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body class="admin client">
<div class="admin-shell">
    <aside class="sidebar" id="sidebar">
        <a href="{{ url('/dashboard') }}" class="brand"><x-brand-mark /><span class="brand-text">{{ brand_name() }}<small>Client portal</small></span></a>
        @foreach ($nav as [$label, $links])
            <div class="side-label">{{ $label }}</div>
            @foreach ($links as [$href, $icon, $text, $count, $pattern])
                <a href="{{ url($href) }}" class="side-link {{ request()->is($pattern) ? 'active' : '' }}"><x-icon :name="$icon" /> {{ $text }} @if ($count)<span class="count">{{ $count }}</span>@endif</a>
            @endforeach
        @endforeach
        <div class="sidebar-foot">
            @unless ($me->two_factor_enabled)
                <a href="{{ url('/settings') }}#security" class="side-promo"><x-icon name="shield" /><span><strong>Secure your account</strong>Turn on 2-step sign-in</span></a>
            @endunless
            <a href="{{ url('/') }}"><x-icon name="external" /> Back to website</a><br>
            <form method="POST" action="{{ url('/logout') }}">@csrf<button type="submit"><x-icon name="logout" /> Sign out</button></form>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-top">
            <div class="inner">
                <button class="side-toggle" type="button" aria-label="Menu" onclick="document.body.classList.toggle('side-open')"><x-icon name="menu" /></button>
                <div><div class="crumbs">{{ setting('site_name') }} @hasSection('crumb') / @yield('crumb') @endif</div><h1>@yield('title', 'Dashboard')</h1></div>
                <div class="right">
                    @yield('actions')
                    <form method="POST" action="{{ url('/currency') }}" class="app-currency" aria-label="Currency">
                        @csrf
                        @foreach (['INR' => '₹ INR', 'USD' => '$ USD'] as $code => $label)
                            <button type="submit" name="currency" value="{{ $code }}" class="{{ $currency === $code ? 'active' : '' }}">{{ $label }}</button>
                        @endforeach
                    </form>
                    <a href="{{ url('/cart') }}" class="app-icon-link" title="Cart"><x-icon name="cart" />@if ($cartCount)<i>{{ $cartCount }}</i>@endif</a>
                    <details class="app-user">
                        <summary><span class="avatar avatar-initial">{{ strtoupper($initials) }}</span><span class="app-user-name">{{ $me->name }}<small>{{ $me->isBusiness() ? ($me->company ?: 'Business account') : 'Personal account' }}</small></span><x-icon name="chevron-down" /></summary>
                        <div class="app-menu">
                            <div class="app-menu-head"><strong>{{ $me->name }}</strong><span>{{ $me->email }}</span></div>
                            <a href="{{ url('/profile') }}"><x-icon name="user" /> Profile</a>
                            <a href="{{ url('/settings') }}"><x-icon name="shield" /> Settings &amp; security</a>
                            <a href="{{ url('/invoices') }}"><x-icon name="file" /> Invoices</a>
                            <form method="POST" action="{{ url('/logout') }}">@csrf<button type="submit"><x-icon name="logout" /> Sign out</button></form>
                        </div>
                    </details>
                </div>
            </div>
        </header>
        <main class="admin-content">
            @if (session('status'))<div class="alert alert-success mb-0"><x-icon name="check-circle" /> <span>{{ session('status') }}</span></div>@endif
            @if (session('warning'))<div class="alert alert-warning mb-0"><x-icon name="info" /> <span>{{ session('warning') }}</span></div>@endif
            @if ($errors->any() && ! View::hasSection('own-errors'))<div class="alert alert-error mb-0"><x-icon name="alert" /> <div><strong>Please fix the following:</strong><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div></div>@endif
            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
<script>
document.addEventListener('click', function (e) {
    if (document.body.classList.contains('side-open') && !e.target.closest('#sidebar') && !e.target.closest('.side-toggle')) document.body.classList.remove('side-open');
    var m = document.querySelector('.app-user[open]'); if (m && !e.target.closest('.app-user')) m.removeAttribute('open');
});
document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!confirm(f.getAttribute('data-confirm'))) e.preventDefault(); });
});
</script>
@stack('scripts')
</body>
</html>
