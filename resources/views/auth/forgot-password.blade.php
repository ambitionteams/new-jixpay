@extends('layouts.site')
@section('title', 'Forgot password')
@section('noindex', '1')
@section('content')
<section class="auth">
    @include('auth._art', ['eyebrow' => 'Account recovery', 'heading' => 'Forgot your password? It happens. Let’s get you back in.', 'points' => ['Enter your registered email address', 'Open the secure link we email you', 'Choose a new password — done']])
    <div class="auth-form">
        <div class="auth-card">
            <div class="card">
                <span class="tile tile-solid" style="margin-bottom:1rem"><x-icon name="key" /></span>
                <h1>Reset your password</h1>
                <p class="muted">We’ll email you a link to set a new password. The link expires in 60 minutes.</p>
                @if (session('status'))<div class="alert alert-success"><x-icon name="mail" /> <span>{{ session('status') }}</span></div>@endif
                <form method="POST" action="{{ route('password.email') }}" class="form-grid" style="grid-template-columns:1fr">
                    @csrf
                    <div class="field"><label for="email">Registered email</label><div class="input-icon"><x-icon name="mail" /><input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" required autofocus autocomplete="email"></div>@error('email')<div class="error">{{ $message }}</div>@enderror</div>
                    <button class="btn btn-primary btn-lg btn-block" type="submit">Send reset link <x-icon name="arrow-right" class="icon icon-arrow" /></button>
                </form>
                <p class="center small mt-1 mb-0"><a href="{{ url('/login') }}"><x-icon name="arrow-left" style="display:inline;width:1em;height:1em;vertical-align:-2px" /> Back to sign in</a></p>
            </div>
            <p class="center small muted mt-1">Didn’t get the email? Check your spam folder or <a href="{{ url('/contact') }}">contact support</a>.</p>
        </div>
    </div>
</section>
@endsection
