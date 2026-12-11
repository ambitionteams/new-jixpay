@extends('layouts.site')
@section('title', 'Sign in')
@section('noindex', '1')
@section('content')
<section class="auth">
    @include('auth._art', ['eyebrow' => 'Customer account', 'heading' => 'Welcome back! Your plans, orders and invoices are one click away.', 'points' => ['Track orders and service status', 'Download GST invoices any time', 'Renew or upgrade in a few clicks']])
    <div class="auth-form">
        <div class="auth-card">
            <div class="card">
                <span class="tile tile-solid" style="margin-bottom:1rem"><x-icon name="user" /></span>
                <h1>Sign in to your account</h1>
                <p class="muted">Enter your registered email and password.</p>
                @if (session('status'))<div class="alert alert-success"><x-icon name="check-circle" /> <span>{{ session('status') }}</span></div>@endif
                <form method="POST" action="{{ url('/login') }}" class="form-grid" style="grid-template-columns:1fr">
                    @csrf
                    <div class="field"><label for="email">Email address</label><div class="input-icon"><x-icon name="mail" /><input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" required autofocus autocomplete="email" placeholder="you@company.com"></div>@error('email')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field">
                        <div style="display:flex;justify-content:space-between;align-items:baseline"><label for="password">Password</label><a href="{{ route('password.request') }}" class="small" style="font-weight:600">Forgot password?</a></div>
                        <div class="input-icon"><x-icon name="lock" /><input id="password" type="password" name="password" class="input" required autocomplete="current-password" placeholder="••••••••"><button type="button" class="pw-toggle" data-pw-toggle aria-label="Show password"><x-icon name="eye" /></button></div>
                    </div>
                    <label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in on this device</label>
                    <button class="btn btn-primary btn-lg btn-block" type="submit">Sign in <x-icon name="arrow-right" class="icon icon-arrow" /></button>
                </form>
                <div class="auth-divider"><span>New to {{ setting('site_name') }}?</span></div>
                <a href="{{ url('/register') }}" class="btn btn-outline btn-block">Create a personal or business account</a>
            </div>
            <p class="center small muted mt-1">Protected by encryption. By signing in you agree to our <a href="{{ url('/terms-and-conditions') }}">Terms</a> and <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>.</p>
        </div>
    </div>
</section>
@endsection
