@extends('layouts.app')
@section('title', 'Profile')
@section('crumb', 'Account')
@php $type = old('account_type', $user->account_type ?? 'personal'); @endphp
@section('content')
<div class="profile-wrap fade-up">
        <div class="panel profile-card">
            <span class="avatar-initial profile-avatar">{{ strtoupper(collect(explode(' ', trim($user->name)))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('')) }}</span>
            <strong>{{ $user->name }}</strong>
            <span>{{ $user->email }}</span>
            <span class="on-badge on" style="margin-top:8px"><x-icon name="check-circle" /> Email verified</span>
            <dl>
                <div><dt>Account type</dt><dd>{{ $user->isBusiness() ? 'Business' : 'Personal' }}</dd></div>
                <div><dt>Member since</dt><dd>{{ $user->created_at->format('M Y') }}</dd></div>
                <div><dt>2-step sign-in</dt><dd>{{ $user->two_factor_enabled ? 'On' : 'Off' }}</dd></div>
            </dl>
            <a href="{{ url('/settings') }}" class="btn btn-outline btn-sm btn-block"><x-icon name="shield" /> Security settings</a>
        </div>
        <form method="POST" action="{{ url('/profile') }}" class="panel panel-body account-form">
            @csrf @method('PUT')
            <h3>Account type</h3>
            <div class="type-cards" style="margin-bottom:1.6rem">
                <label class="type-card"><input type="radio" name="account_type" value="personal" @checked($type === 'personal')><span class="tile"><x-icon name="user" /></span><span><strong>Personal</strong><small>Invoices in your name</small></span></label>
                <label class="type-card"><input type="radio" name="account_type" value="business" @checked($type === 'business')><span class="tile"><x-icon name="building" /></span><span><strong>Business</strong><small>GST invoices with your GSTIN</small></span></label>
            </div>
            <h3>Personal details</h3>
            <div class="form-grid">
                <div class="field"><label for="name">Full name</label><input id="name" name="name" class="input @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>@error('name')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label>Email</label><input class="input" value="{{ $user->email }}" disabled></div>
                <div class="field"><label for="phone">Mobile number</label><input id="phone" name="phone" class="input @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" required>@error('phone')<div class="error">{{ $message }}</div>@enderror</div>
            </div>
            <div class="biz-only business-box mt-1">
                <div class="business-head"><x-icon name="building" /> Business details</div>
                <div class="form-grid">
                    <div class="field"><label for="company">Registered business name</label><input id="company" name="company" data-biz-required class="input @error('company') is-invalid @enderror" value="{{ old('company', $user->company) }}">@error('company')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field"><label for="gstin">GSTIN <span class="req">*</span></label><input id="gstin" name="gstin" data-biz-required pattern="[0-9]{2}[A-Za-z]{5}[0-9]{4}[A-Za-z][1-9A-Za-z][Zz][0-9A-Za-z]" title="15-character GSTIN, e.g. 22AAAAA0000A1Z5" class="input @error('gstin') is-invalid @enderror" value="{{ old('gstin', $user->gstin) }}" maxlength="15" style="text-transform:uppercase">@error('gstin')<div class="error">{{ $message }}</div>@enderror</div>
                </div>
            </div>
            <div class="form-actions"><button class="btn btn-primary" type="submit">Save changes</button><span class="small muted">To change your login email, <a href="{{ url('/support') }}">contact support</a>. Passwords are changed in <a href="{{ url('/settings') }}">Settings</a>.</span></div>
        </form>
</div>
@endsection
