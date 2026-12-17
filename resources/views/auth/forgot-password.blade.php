@extends('layouts.site')
@section('title', 'Forgot password')
@section('noindex', '1')
@section('content')
<section class="auth">
    <div class="auth-form">
        <div class="auth-card">
            <div class="card">
                <span class="tile tile-solid" style="margin-bottom:1rem"><x-icon name="key" /></span>
                <h1>Reset your password</h1>
                <p class="muted">Enter your registered email. We’ll send a 6-digit code to set a new password.</p>
                
                <form method="POST" action="{{ route('password.email') }}" class="form-grid" style="grid-template-columns:1fr">
                    @csrf
                    <div class="field"><label for="email">Registered email</label><div class="input-icon"><x-icon name="mail" /><input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" required autofocus autocomplete="email"></div>@error('email')<div class="error">{{ $message }}</div>@enderror</div>
                    <button class="btn btn-primary btn-lg btn-block" type="submit">Send code <x-icon name="arrow-right" class="icon icon-arrow" /></button>
                </form>
                <p class="center small mt-1 mb-0"><a href="{{ url('/login') }}"><x-icon name="arrow-left" style="display:inline;width:1em;height:1em;vertical-align:-2px" /> Back to sign in</a></p>
            </div>
            <p class="center small muted mt-1">Remembered it? <a href="{{ url('/login') }}">Sign in</a> · Need help? <a href="{{ url('/contact') }}">contact support</a>.</p>
        </div>
    </div>
</section>
@endsection
