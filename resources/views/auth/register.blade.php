@extends('layouts.site')
@section('title', 'Create your account')
@section('noindex', '1')
@php $type = old('account_type', request('type') === 'business' ? 'business' : 'personal'); @endphp
@section('content')
<section class="auth">
    @include('auth._art', ['eyebrow' => 'Free account', 'heading' => 'Create an account to buy plans and manage GST invoices.', 'points' => ['Personal or business account', 'GSTIN printed on every invoice for businesses', 'No auto-debit — renew when you choose', 'Onboarding within one business day']])
    <div class="auth-form">
        <div class="auth-card" style="width:min(560px,100%)">
            <div class="card">
                <h1>Create your account</h1>
                <p class="muted">Choose the account type that matches how you will be billed.</p>
                <form method="POST" action="{{ url('/register') }}" class="form-grid account-form" novalidate>
                    @csrf
                    <div class="field full">
                        <label>Account type</label>
                        <div class="type-cards">
                            <label class="type-card"><input type="radio" name="account_type" value="personal" @checked($type === 'personal')><span class="tile"><x-icon name="user" /></span><span><strong>Personal</strong><small>Individuals &amp; freelancers. Invoice in your name.</small></span></label>
                            <label class="type-card"><input type="radio" name="account_type" value="business" @checked($type === 'business')><span class="tile"><x-icon name="building" /></span><span><strong>Business</strong><small>Companies &amp; firms. GST invoice with your GSTIN.</small></span></label>
                        </div>
                    </div>
                    <div class="field full"><label for="name">Full name</label><input id="name" name="name" value="{{ old('name') }}" class="input @error('name') is-invalid @enderror" required autocomplete="name">@error('name')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" required autocomplete="email">@error('email')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field"><label for="phone">Mobile number</label><input id="phone" name="phone" value="{{ old('phone') }}" class="input @error('phone') is-invalid @enderror" required autocomplete="tel" placeholder="+91">@error('phone')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="biz-only full business-box">
                        <div class="business-head"><x-icon name="building" /> Business details</div>
                        <div class="form-grid">
                            <div class="field full"><label for="company">Registered business name</label><input id="company" name="company" value="{{ old('company') }}" class="input @error('company') is-invalid @enderror" autocomplete="organization" placeholder="As per GST / PAN registration">@error('company')<div class="error">{{ $message }}</div>@enderror</div>
                            <div class="field full"><label for="gstin">GSTIN <span class="opt">(leave blank if not GST-registered)</span></label><input id="gstin" name="gstin" value="{{ old('gstin') }}" class="input @error('gstin') is-invalid @enderror" maxlength="15" style="text-transform:uppercase" placeholder="22AAAAA0000A1Z5">@error('gstin')<div class="error">{{ $message }}</div>@enderror<div class="hint">Your GSTIN will be printed on tax invoices so you can claim input tax credit.</div></div>
                        </div>
                    </div>
                    <div class="field"><label for="password">Password</label><div class="input-icon"><x-icon name="lock" /><input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" required autocomplete="new-password"><button type="button" class="pw-toggle" data-pw-toggle aria-label="Show password"><x-icon name="eye" /></button></div>@error('password')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" class="input" required autocomplete="new-password"></div>
                    <div class="field full hint" style="margin-top:-8px">At least 8 characters, with letters and numbers.</div>
                    <div class="field full"><label class="check"><input type="checkbox" name="terms" value="1" @checked(old('terms'))> <span>I agree to the <a href="{{ url('/terms-and-conditions') }}" target="_blank">Terms &amp; Conditions</a> and <a href="{{ url('/privacy-policy') }}" target="_blank">Privacy Policy</a>.</span></label>@error('terms')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field full"><button class="btn btn-primary btn-lg btn-block" type="submit">Create account <x-icon name="arrow-right" class="icon icon-arrow" /></button></div>
                </form>
                <p class="center small mt-1 mb-0">Already have an account? <a href="{{ url('/login') }}"><strong>Sign in</strong></a></p>
            </div>
        </div>
    </div>
</section>
@endsection
