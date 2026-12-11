@extends('layouts.site')
@section('title', 'Choose a new password')
@section('noindex', '1')
@section('content')
<section class="auth">
    @include('auth._art', ['eyebrow' => 'Account recovery', 'heading' => 'Choose a strong new password.', 'points' => ['At least 8 characters', 'Mix letters and numbers', 'Don’t reuse passwords from other sites']])
    <div class="auth-form">
        <div class="auth-card">
            <div class="card">
                <span class="tile tile-solid" style="margin-bottom:1rem"><x-icon name="lock" /></span>
                <h1>Set a new password</h1>
                <form method="POST" action="{{ route('password.update') }}" class="form-grid" style="grid-template-columns:1fr">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $email) }}" class="input @error('email') is-invalid @enderror" required autocomplete="email">@error('email')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field"><label for="password">New password</label><div class="input-icon"><x-icon name="lock" /><input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" required autocomplete="new-password"><button type="button" class="pw-toggle" data-pw-toggle aria-label="Show password"><x-icon name="eye" /></button></div>@error('password')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" class="input" required autocomplete="new-password"></div>
                    <button class="btn btn-primary btn-lg btn-block" type="submit">Update password</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
