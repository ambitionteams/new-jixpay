<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Digital services') · JixPay</title>
    <meta name="description" content="Explore software development, web engineering and SEO services from JixPay.">
    <link rel="stylesheet" href="/shop.css?v=light3">
    <link rel="icon" type="image/svg+xml" href="/brand/jixpay.svg">
</head>
<body>
<a class="skip" href="#content">Skip to content</a>
<header>
    <a class="brand" href="/">@include('shop.mark') JixPay</a>
    <nav aria-label="Main">
        <a href="/services">Services</a>
        <a href="/process">Process</a>
        <a href="/pricing">Pricing</a>
        <a href="/cart">Cart ({{ count(session('cart', [])) }})</a>
        <a href="{{ auth()->check() ? '/account' : '/login' }}">{{ auth()->check() ? 'Account' : 'Sign in' }}</a>
    </nav>
    <form class="currency" method="post" action="/currency">
        @csrf
        <label>Currency <select name="currency">
            @foreach(['USD','INR','EUR'] as $unit)
                <option @selected(session('currency','USD') === $unit)>{{ $unit }}</option>
            @endforeach
        </select></label>
        <button>Apply</button>
    </form>
</header>
<main id="content">
    @if($errors->any())
        <section role="alert"><strong>Please review these details</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </section>
    @endif
    @yield('body')
</main>
<footer><span class="brand">@include('shop.mark') JixPay</span><a href="/services">Services</a><a href="/pricing">Pricing</a><a href="/contact">Contact</a>
    @foreach(array_keys(config('policies')) as $page)
        <a href="/policies/{{ $page }}">{{ ucfirst($page) }}</a>
    @endforeach
</footer>
</body>
</html>
