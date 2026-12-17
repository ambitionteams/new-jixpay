@extends('layouts.site')
@section('title', 'Choose a new password')
@section('noindex', '1')
@section('content')
<section class="auth">
    <div class="auth-form">
        <div class="auth-card">
            <div class="card">
                <span class="tile tile-solid" style="margin-bottom:1rem"><x-icon name="lock" /></span>
                <h1>Set a new password</h1>
                <p class="muted">We sent a 6-digit code to <strong style="color:var(--ink)">{{ $masked }}</strong>. Enter it with your new password.</p>
                @if (session('status'))<div class="alert alert-success"><x-icon name="check-circle" /> <span>{{ session('status') }}</span></div>@endif
                @if (session('warning'))<div class="alert alert-warning"><x-icon name="info" /> <span>{{ session('warning') }}</span></div>@endif

                <form method="POST" action="{{ route('password.update') }}" class="form-grid" style="grid-template-columns:1fr">
                    @csrf
                    <div class="field">
                        <label for="code">6-digit code</label>
                        <input id="code" name="code" class="input otp-input @error('code') is-invalid @enderror" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9 ]{6,7}" maxlength="7" placeholder="••••••" required autofocus>
                        @error('code')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field"><label for="password">New password</label><div class="input-icon"><x-icon name="lock" /><input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" required autocomplete="new-password"><button type="button" class="pw-toggle" data-pw-toggle aria-label="Show password"><x-icon name="eye" /></button></div>@error('password')<div class="error">{{ $message }}</div>@enderror<div class="hint">At least 8 characters, with letters and numbers.</div></div>
                    <div class="field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" class="input" required autocomplete="new-password"></div>
                    <button class="btn btn-primary btn-lg btn-block" type="submit">Update password <x-icon name="arrow-right" class="icon icon-arrow" /></button>
                </form>

                <div class="otp-foot">
                    <span class="muted small">Didn't get it? Check spam or</span>
                    <form method="POST" action="{{ url('/reset-password/resend') }}" data-cooldown="{{ $cooldown }}">
                        @csrf
                        <button type="submit" class="link-btn" @disabled($cooldown > 0)>Resend code<span data-left>{{ $cooldown > 0 ? ' in '.$cooldown.'s' : '' }}</span></button>
                    </form>
                </div>
            </div>
            <p class="center small muted mt-1"><a href="{{ url('/forgot-password') }}">← Use a different email</a></p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    var f = document.querySelector('[data-cooldown]'); if (!f) return;
    var left = parseInt(f.getAttribute('data-cooldown'), 10), b = f.querySelector('button'), s = f.querySelector('[data-left]');
    if (left <= 0) return;
    var t = setInterval(function () {
        left--; s.textContent = left > 0 ? ' in ' + left + 's' : '';
        if (left <= 0) { b.disabled = false; clearInterval(t); }
    }, 1000);
})();
</script>
@endpush
