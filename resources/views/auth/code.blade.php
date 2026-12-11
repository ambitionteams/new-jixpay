@extends('layouts.site')
@section('title', $purpose === 'verify' ? 'Verify your email' : 'Two-step verification')
@section('noindex', '1')
@php $base = $purpose === 'verify' ? '/verify-email' : '/two-factor'; @endphp
@section('content')
<section class="auth">
    @include('auth._art', $purpose === 'verify'
        ? ['eyebrow' => 'One last step', 'heading' => 'Confirm your email so we can send invoices and service updates to the right inbox.', 'points' => ['Protects your account from fake sign-ups', 'Code expires in 10 minutes', 'Only needed once']]
        : ['eyebrow' => 'Two-step sign-in', 'heading' => 'An extra code keeps your account safe even if your password leaks.', 'points' => ['A new code is emailed at every sign-in', 'Codes expire in 10 minutes', 'Turn it on or off in Settings → Security']])
    <div class="auth-form">
        <div class="auth-card">
            <div class="card">
                <span class="tile tile-solid" style="margin-bottom:1rem"><x-icon name="{{ $purpose === 'verify' ? 'mail' : 'shield' }}" /></span>
                <h1>{{ $purpose === 'verify' ? 'Verify your email' : 'Enter your sign-in code' }}</h1>
                <p class="muted">We sent a 6-digit code to <strong style="color:var(--ink)">{{ $masked }}</strong>. Enter it below to {{ $purpose === 'verify' ? 'activate your account' : 'continue' }}.</p>
                @if (session('status'))<div class="alert alert-success"><x-icon name="check-circle" /> <span>{{ session('status') }}</span></div>@endif
                @if (session('warning'))<div class="alert alert-warning"><x-icon name="info" /> <span>{{ session('warning') }}</span></div>@endif

                <form method="POST" action="{{ url($base) }}" class="otp-form">
                    @csrf
                    <label for="code" class="sr-only">6-digit code</label>
                    <input id="code" name="code" class="input otp-input @error('code') is-invalid @enderror" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9 ]{6,7}" maxlength="7" placeholder="••••••" required autofocus>
                    @error('code')<div class="error">{{ $message }}</div>@enderror
                    <button class="btn btn-primary btn-lg btn-block" type="submit">{{ $purpose === 'verify' ? 'Verify & continue' : 'Sign in' }} <x-icon name="arrow-right" class="icon icon-arrow" /></button>
                </form>

                <div class="otp-foot">
                    <span class="muted small">Didn't get it? Check spam or</span>
                    <form method="POST" action="{{ url($base.'/resend') }}" data-cooldown="{{ $cooldown }}">
                        @csrf
                        <button type="submit" class="link-btn" @disabled($cooldown > 0)>Resend code<span data-left>{{ $cooldown > 0 ? ' in '.$cooldown.'s' : '' }}</span></button>
                    </form>
                </div>
            </div>
            <p class="center small muted mt-1"><a href="{{ url($admin ? admin_path().'/login' : '/login') }}">← Use a different account</a></p>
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
