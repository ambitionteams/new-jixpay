@extends('layouts.admin')
@section('title', $user->exists ? 'Edit '.$user->name : 'Add user')
@section('crumb', 'Users')
@section('content')
<form method="POST" action="{{ $user->exists ? admin_url('users/'.$user->id) : admin_url('users') }}" class="panel">
    @csrf @if ($user->exists) @method('PUT') @endif
    <div class="panel-body">
        <div class="form-section">
            <div><h3>Profile</h3><p>Name, login email and contact number. Changing the email changes the address the user signs in with.</p></div>
            <div class="form-grid">
                <div class="field"><label for="name">Full name</label><input id="name" name="name" class="input" value="{{ old('name', $user->name) }}" required></div>
                <div class="field"><label for="email">Email (login)</label><input id="email" type="email" name="email" class="input" value="{{ old('email', $user->email) }}" required></div>
                <div class="field"><label for="phone">Phone</label><input id="phone" name="phone" class="input" value="{{ old('phone', $user->phone) }}"></div>
                <div class="field"><label for="country">Country</label><select id="country" name="country" class="input"><option value="">—</option>@foreach (config('countries') as $code => $c)<option value="{{ $code }}" @selected(old('country', $user->country) === $code)>{{ $c }}</option>@endforeach</select></div>
            </div>
        </div>
        <div class="form-section">
            <div><h3>Account type</h3><p>Business accounts need a company name. GSTIN is optional and printed on invoices.</p></div>
            <div class="form-grid">
                <div class="field"><label for="account_type">Type</label><select id="account_type" name="account_type" class="input"><option value="personal" @selected(old('account_type', $user->account_type) === 'personal')>Personal</option><option value="business" @selected(old('account_type', $user->account_type) === 'business')>Business</option></select></div>
                <div class="field"><label for="company">Company name</label><input id="company" name="company" class="input" value="{{ old('company', $user->company) }}"></div>
                <div class="field full"><label for="gstin">GSTIN</label><input id="gstin" name="gstin" class="input" maxlength="15" style="text-transform:uppercase" value="{{ old('gstin', $user->gstin) }}" placeholder="22AAAAA0000A1Z5"></div>
            </div>
        </div>
        <div class="form-section">
            <div><h3>Password</h3><p>{{ $user->exists ? 'Leave blank to keep the current password. To let the user choose their own, ask them to use “Forgot password”.' : 'At least 8 characters with letters and numbers.' }}</p></div>
            <div class="form-grid">
                <div class="field"><label for="password">{{ $user->exists ? 'New password' : 'Password' }}</label><input id="password" type="password" name="password" class="input" autocomplete="new-password" @if (! $user->exists) required @endif></div>
            </div>
        </div>
        <div class="form-section">
            <div><h3>Access</h3><p>Suspended users cannot sign in. Admins can open this console.</p></div>
            <div style="display:grid;gap:12px">
                <label class="switch-row"><div><strong>Account active</strong><span>Turn off to suspend sign-in</span></div><input type="checkbox" class="toggle-input" name="is_active" value="1" @checked(old('is_active', $user->exists ? $user->is_active : true))></label>
                <label class="switch-row"><div><strong>Email verified</strong><span>Unticked: the user must enter an emailed code at next sign-in</span></div><input type="hidden" name="email_verified" value="0"><input type="checkbox" class="toggle-input" name="email_verified" value="1" @checked(old('email_verified', $user->exists ? $user->email_verified_at !== null : true))></label>
                <label class="switch-row"><div><strong>2-step sign-in</strong><span>Email a 6-digit code at every sign-in</span></div><input type="checkbox" class="toggle-input" name="two_factor_enabled" value="1" @checked(old('two_factor_enabled', $user->two_factor_enabled))></label>
                <label class="switch-row"><div><strong>Administrator</strong><span>Full access to the admin console</span></div><input type="checkbox" class="toggle-input" name="is_admin" value="1" @checked(old('is_admin', $user->is_admin))></label>
            </div>
        </div>
    </div>
    <div class="sticky-actions"><a href="{{ $user->exists ? admin_url('users/'.$user->id) : admin_url('users') }}" class="btn btn-outline">Cancel</a><button class="btn btn-primary" type="submit">{{ $user->exists ? 'Save changes' : 'Create user' }}</button></div>
</form>
@endsection
