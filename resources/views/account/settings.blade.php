@extends('layouts.app')
@section('title', 'Settings & security')
@section('crumb', 'Account')
@section('content')
<div class="settings-grid">
    <nav class="settings-nav fade-up">
        <a href="#security"><x-icon name="shield" /> Sign-in security</a>
        <a href="#password"><x-icon name="key" /> Password</a>
        <a href="#preferences"><x-icon name="settings" /> Preferences</a>
        <a href="#privacy"><x-icon name="lock" /> Privacy &amp; data</a>
    </nav>

    <div style="display:grid;gap:24px">
        <section class="panel settings-block fade-up" id="security" style="--d:.05s">
            <div class="panel-head"><h2>Sign-in security</h2><span class="on-badge {{ $user->two_factor_enabled ? 'on' : 'off' }}"><x-icon name="shield" /> {{ $user->two_factor_enabled ? 'Protected' : 'Basic' }}</span></div>
            <div class="panel-body" style="display:grid;gap:16px">
                <div class="big-switch">
                    <div><strong>2-step sign-in (email code)</strong>
                        <span>{{ $user->two_factor_enabled ? 'On — after your password we email a 6-digit code to '.$user->email.'.' : 'Add a second step: after your password, enter a 6-digit code sent to your email. Recommended.' }}</span></div>
                    <span class="on-badge {{ $user->two_factor_enabled ? 'on' : 'off' }}">{{ $user->two_factor_enabled ? 'ON' : 'OFF' }}</span>
                </div>
                <form method="POST" action="{{ url('/settings/two-factor') }}" class="inline-confirm">
                    @csrf @method('PUT')
                    <input type="hidden" name="enable" value="{{ $user->two_factor_enabled ? '0' : '1' }}">
                    <div class="field" style="flex:1;margin:0"><label for="tf_password">Confirm with your password</label>
                        <input id="tf_password" type="password" name="current_password" class="input @error('current_password') is-invalid @enderror" autocomplete="current-password" required placeholder="Your current password">
                        @error('current_password')<div class="error">{{ $message }}</div>@enderror</div>
                    <button class="btn {{ $user->two_factor_enabled ? 'btn-outline' : 'btn-primary' }}" type="submit"><x-icon name="shield" /> {{ $user->two_factor_enabled ? 'Turn off 2-step sign-in' : 'Turn on 2-step sign-in' }}</button>
                </form>
                <div class="sec-row" style="padding:0;border:0"><span class="tile"><x-icon name="mail" /></span><div><strong>Login email</strong><span>{{ $user->email }} · verified{{ $user->email_verified_at ? ' on '.$user->email_verified_at->format('d M Y') : '' }}</span></div><a href="{{ url('/support') }}" class="small" style="font-weight:600">Change</a></div>
            </div>
        </section>

        <section class="panel settings-block fade-up" id="password" style="--d:.1s">
            <div class="panel-head"><h2>Change password</h2><span class="small muted">At least 8 characters, with letters and numbers</span></div>
            <form method="POST" action="{{ url('/settings/password') }}" class="panel-body">
                @csrf @method('PUT')
                <div class="form-grid">
                    <div class="field full"><label for="current_password">Current password</label><input id="current_password" type="password" name="current_password" class="input" autocomplete="current-password" required></div>
                    <div class="field"><label for="password">New password</label><input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" autocomplete="new-password" required>@error('password')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" class="input" autocomplete="new-password" required></div>
                </div>
                <div class="form-actions"><button class="btn btn-primary" type="submit"><x-icon name="key" /> Update password</button><span class="small muted">We'll email you a confirmation.</span></div>
            </form>
        </section>

        <section class="panel settings-block fade-up" id="preferences" style="--d:.15s">
            <div class="panel-head"><h2>Preferences</h2></div>
            <div class="sec-row"><span class="tile"><x-icon name="globe" /></span><div><strong>Display currency</strong><span>Prices, cart and wallet are shown in {{ current_currency() }}. Invoices use the currency you paid in.</span></div>
                <form method="POST" action="{{ url('/currency') }}" class="app-currency" style="display:inline-flex">@csrf
                    @foreach (['INR' => '₹ INR', 'USD' => '$ USD'] as $code => $label)<button type="submit" name="currency" value="{{ $code }}" class="{{ current_currency() === $code ? 'active' : '' }}">{{ $label }}</button>@endforeach
                </form></div>
            <div class="sec-row"><span class="tile"><x-icon name="building" /></span><div><strong>Invoice details</strong><span>{{ $user->isBusiness() ? ($user->company.($user->gstin ? ' · GSTIN '.$user->gstin : '')) : 'Personal account — invoices in your name' }}</span></div><a href="{{ url('/profile') }}" class="small" style="font-weight:600">Edit</a></div>
            <div class="sec-row"><span class="tile"><x-icon name="mail" /></span><div><strong>Email notifications</strong><span>Order confirmations, invoices, renewal reminders and security alerts are always sent.</span></div><span class="on-badge on">On</span></div>
        </section>

        <section class="panel settings-block fade-up" id="privacy" style="--d:.2s">
            <div class="panel-head"><h2>Privacy &amp; data</h2></div>
            <div class="sec-row"><span class="tile"><x-icon name="file" /></span><div><strong>Your data</strong><span>Read how we store and protect your information.</span></div><a href="{{ url('/privacy-policy') }}" class="small" style="font-weight:600" target="_blank">Privacy policy</a></div>
            <div class="sec-row"><span class="tile"><x-icon name="alert" /></span><div><strong>Close account</strong><span>To delete your account and data, raise a request with support. Invoices are kept as required by tax law.</span></div><a href="{{ url('/support') }}" class="small" style="font-weight:600">Request</a></div>
        </section>
    </div>
</div>
@endsection
