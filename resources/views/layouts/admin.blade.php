@php
    $newEnquiries = \App\Models\Enquiry::where('status', 'new')->count();
    $pendingOrders = \App\Models\Order::where('status', 'pending')->count();
    $nav = [
        ['Overview', [
            ['', 'grid', 'Dashboard', null, ''],
            ['orders', 'receipt', 'Orders', $pendingOrders, 'orders*'],
            ['users', 'users', 'Users', null, 'users*'],
            ['enquiries', 'inbox', 'Enquiries', $newEnquiries, 'enquiries*'],
        ]],
        ['Catalogue', [
            ['plans', 'tag', 'Plans & Pricing', null, 'plans*'],
            ['categories', 'layers', 'Categories', null, 'categories*'],
        ]],
        ['Website', [
            ['pages', 'file', 'Policies & Pages', null, 'pages*'],
            ['settings', 'settings', 'Settings & Payments', null, 'settings*'],
        ]],
    ];
    $initials = collect(explode(' ', auth()->user()->name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') · Admin · {{ setting('site_name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet"></noscript>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="admin">
<div class="admin-shell">
    <aside class="sidebar" id="sidebar">
        <a href="{{ admin_url() }}" class="brand"><x-brand-mark class="brand-mark on-dark" /><span class="brand-text">{{ brand_name() }}<small>Admin panel</small></span></a>
        @foreach ($nav as [$label, $links])
            <div class="side-label">{{ $label }}</div>
            @foreach ($links as [$href, $icon, $text, $count, $pattern])
                <a href="{{ admin_url($href) }}" class="side-link {{ request()->is(trim(admin_path().'/'.$pattern, '/')) ? 'active' : '' }}"><x-icon :name="$icon" /> {{ $text }} @if ($count)<span class="count">{{ $count }}</span>@endif</a>
            @endforeach
        @endforeach
        <div class="sidebar-foot">
            <a href="{{ url('/') }}" target="_blank"><x-icon name="external" /> View website</a><br>
            <form method="POST" action="{{ url('/logout') }}">@csrf<button type="submit"><x-icon name="logout" /> Sign out</button></form>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-top">
            <div class="inner">
                <button class="side-toggle" type="button" aria-label="Menu" onclick="document.body.classList.toggle('side-open')"><x-icon name="menu" /></button>
                <div><div class="crumbs">Admin @hasSection('crumb') / @yield('crumb') @endif</div><h1>@yield('title', 'Dashboard')</h1></div>
                <div class="right">
                    @yield('actions')
                    <a href="{{ admin_url('users/'.auth()->id().'/edit') }}" class="admin-user" title="Edit my profile"><span class="avatar">{{ strtoupper($initials) }}</span><span>{{ auth()->user()->name }}</span></a>
                </div>
            </div>
        </header>
        <main class="admin-content">
            @if (session('status'))<div class="alert alert-success mb-0"><x-icon name="check-circle" /> <span>{{ session('status') }}</span></div>@endif
            @if (session('warning'))<div class="alert alert-warning mb-0"><x-icon name="info" /> <span>{{ session('warning') }}</span></div>@endif
            @if ($errors->any())<div class="alert alert-error mb-0"><x-icon name="alert" /> <div><strong>Please fix the following:</strong><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div></div>@endif
            @yield('content')
        </main>
    </div>
</div>
<script>
document.addEventListener('click', function (e) {
    if (document.body.classList.contains('side-open') && !e.target.closest('#sidebar') && !e.target.closest('.side-toggle')) document.body.classList.remove('side-open');
});
document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!confirm(f.getAttribute('data-confirm'))) e.preventDefault(); });
});
</script>
@stack('scripts')
</body>
</html>
