@extends('layouts.admin')
@section('title', 'Settings & Payments')
@section('crumb', 'Website')
@php
    $field = function ($name, $label, $hint = null, $type = 'text', $placeholder = '') use ($s) {
        return view('admin._field', compact('name', 'label', 'hint', 'type', 'placeholder') + ['value' => old($name, $s[$name] ?? '')])->render();
    };
@endphp
@push('scripts')
<script>
(function () {
    var p = document.getElementById('invoice_prefix'), n = document.getElementById('invoice_next_number'), out = document.querySelector('[data-inv-preview]');
    if (!p || !n || !out) return;
    var upd = function () { out.textContent = (p.value || '') + (n.value || ''); };
    p.addEventListener('input', upd); n.addEventListener('input', upd);
})();
</script>
@endpush
@section('content')
<form method="POST" action="{{ admin_url('settings') }}" class="panel">
    @csrf @method('PUT')
    <div class="panel-body">
        <div class="form-section">
            <div><h3>Business details</h3><p>Shown in the header, footer, contact page, invoices and policies.</p></div>
            <div class="form-grid">
                {!! $field('site_name', 'Brand / website name') !!}
                {!! $field('legal_name', 'Legal business name', 'Exactly as on your PAN / GST / incorporation certificate') !!}
                {!! $field('support_email', 'Support email', 'Use an address on your own domain', 'email') !!}
                {!! $field('support_phone', 'Support phone', null, 'text', '+91 98765 43210') !!}
                <div class="field full"><label for="address">Registered address</label><textarea id="address" name="address" class="input" rows="3">{{ old('address', $s['address']) }}</textarea></div>
                {!! $field('gstin', 'GSTIN', 'Printed on invoices when provided') !!}
                {!! $field('jurisdiction', 'Jurisdiction (city, state)', 'Used in Terms: courts of this city', 'text', 'Patna, Bihar') !!}
                {!! $field('business_hours', 'Business hours') !!}
                {!! $field('whatsapp', 'WhatsApp number', 'Optional') !!}
                <div class="field full"><label for="tagline">Tagline</label><input id="tagline" name="tagline" class="input" value="{{ old('tagline', $s['tagline']) }}"></div>
            </div>
        </div>

        <div class="form-section">
            <div><h3>Currency &amp; tax</h3><p>Tax is added on top of plan prices at checkout and shown on invoices.</p></div>
            <div class="form-grid">
                <div class="field"><label for="default_currency">Default currency</label><select id="default_currency" name="default_currency" class="input"><option value="INR" @selected($s['default_currency'] === 'INR')>INR (₹)</option><option value="USD" @selected($s['default_currency'] === 'USD')>USD ($)</option></select></div>
                {!! $field('tax_label', 'Tax label', 'e.g. GST') !!}
                {!! $field('tax_rate_inr', 'Tax rate on INR orders (%)', 'GST on domestic IT services is typically 18%', 'number') !!}
                {!! $field('tax_rate_usd', 'Tax rate on USD orders (%)', 'Exports of services under LUT are usually 0%', 'number') !!}
            </div>
        </div>

        <div class="form-section" id="invoices">
            <div><h3>Invoice numbering</h3><p>Every payment gets the next number in this series. Numbers already used are skipped automatically, so a number is never repeated.</p></div>
            <div class="form-grid">
                {!! $field('invoice_prefix', 'Invoice prefix', 'Letters, numbers, - and / only. e.g. JXS-, INV/26-27/', 'text', 'JXS-') !!}
                {!! $field('invoice_next_number', 'Next invoice number', 'Start the series from any number, e.g. 1001', 'number') !!}
                <div class="field full"><div class="hint">Next invoice will be <span class="code" data-inv-preview>{{ ($s['invoice_prefix'] ?? '').($s['invoice_next_number'] ?? '') }}</span>@if ($lastInvoice) · last issued <span class="code">{{ $lastInvoice }}</span>@endif</div></div>
            </div>
        </div>

        <div class="form-section" id="wallet">
            <div><h3>Customer wallet</h3><p>Closed-loop prepaid balance. {{ $s['tax_label'] }} is charged on the recharge invoice; purchases paid from the wallet carry no extra {{ $s['tax_label'] }}. Balance is not withdrawable or transferable.</p></div>
            <div class="form-grid">
                <label class="switch-row full"><div><strong>Enable wallet</strong><span>Customers can recharge and pay from their wallet</span></div><input type="hidden" name="wallet_enabled" value="0"><input type="checkbox" class="toggle-input" name="wallet_enabled" value="1" @checked(old('wallet_enabled', $s['wallet_enabled']) == '1')></label>
                {!! $field('wallet_min_inr', 'Minimum recharge (₹)', null, 'number') !!}
                {!! $field('wallet_max_inr', 'Maximum recharge (₹)', null, 'number') !!}
                {!! $field('wallet_min_usd', 'Minimum recharge ($)', null, 'number') !!}
                {!! $field('wallet_max_usd', 'Maximum recharge ($)', null, 'number') !!}
            </div>
        </div>

        <div class="form-section" id="security">
            <div><h3>Customer sign-up security</h3><p>New customers get a 6-digit code by email and must enter it before they can sign in. Requires working SMTP below.</p></div>
            <div class="form-grid">
                <label class="switch-row full"><div><strong>Require email verification</strong><span>{{ $mailReady ? 'SMTP is configured — codes will be delivered.' : 'SMTP is not configured yet — set it up below first, or new customers cannot receive their code.' }}</span></div><input type="hidden" name="require_email_verification" value="0"><input type="checkbox" class="toggle-input" name="require_email_verification" value="1" @checked(old('require_email_verification', $s['require_email_verification']) == '1')></label>
                <div class="field full"><div class="hint">Customers can also turn on 2-step sign-in (email code at every login) from their Settings page. You can turn it on for any user in Users → Edit.</div></div>
            </div>
        </div>

        <div class="form-section" id="email">
            <div>
                <h3>Email (SMTP)</h3>
                <p>All emails go out from this mailbox: sign-up codes, password-reset codes, welcome emails, payment receipts and enquiry replies.</p>
                <p class="hint">On cPanel: <b>Email Accounts</b> → create <span class="code">support@your-domain</span> → <b>Connect Devices</b> shows the server and port. Usually the host is <span class="code">mail.your-domain</span>, port 465 with SSL.</p>
                <p class="hint">Status: @if ($mailReady)<b style="color:#0b6e47">Connected to {{ $s['mail_host'] }}</b>@else<b style="color:#8a5a00">Not set up yet</b>@endif</p>
            </div>
            <div class="form-grid">
                {!! $field('mail_host', 'SMTP host', null, 'text', 'mail.your-domain.com') !!}
                <div class="field"><label for="mail_port">Port</label><input id="mail_port" type="number" name="mail_port" class="input" value="{{ old('mail_port', $s['mail_port']) }}" placeholder="465"></div>
                <div class="field"><label for="mail_encryption">Encryption</label><select id="mail_encryption" name="mail_encryption" class="input">
                    <option value="ssl" @selected(old('mail_encryption', $s['mail_encryption']) === 'ssl')>SSL (port 465)</option>
                    <option value="tls" @selected(old('mail_encryption', $s['mail_encryption']) === 'tls')>TLS / STARTTLS (port 587)</option>
                    <option value="none" @selected(old('mail_encryption', $s['mail_encryption']) === 'none')>None (not recommended)</option>
                </select></div>
                {!! $field('mail_username', 'SMTP username', 'Usually the full email address', 'text', 'support@your-domain.com') !!}
                <div class="field full"><label for="mail_password">SMTP password</label><input id="mail_password" type="password" name="mail_password" class="input" autocomplete="new-password" placeholder="{{ $s['mail_password'] ? '•••••••• saved — leave blank to keep' : 'Mailbox password' }}"><div class="hint">Stored encrypted.</div></div>
                {!! $field('mail_from_address', '“From” email address', 'Leave blank to use the SMTP username / support email', 'email', 'support@your-domain.com') !!}
                {!! $field('mail_from_name', '“From” name', 'Leave blank to use the brand name', 'text', $s['site_name']) !!}
                <div class="field full smtp-test">
                    <button class="btn btn-outline" type="submit" name="send_test" value="1"><x-icon name="mail" /> Save &amp; send test email</button>
                    <span class="hint">Saves these settings and sends a hello email to {{ auth()->user()->email }}.</span>
                    @error('smtp_test')<div class="alert alert-error" style="margin-top:.75rem"><x-icon name="info" /> <span>{{ $message }}</span></div>@enderror
                </div>
                <label class="switch-row full"><div><strong>Email me new payments and enquiries</strong><span>Alerts go to the support email in Business details</span></div><input type="checkbox" class="toggle-input" name="mail_admin_alerts" value="1" @checked(old('mail_admin_alerts', $s['mail_admin_alerts']) == '1')></label>
            </div>
        </div>

        <div class="form-section" id="razorpay">
            <div>
                <h3>Razorpay</h3>
                <p>UPI, cards, net banking, wallets and EMI. Get keys from Razorpay Dashboard → Account &amp; Settings → API Keys. Test and live keys are separate: generate the pair for the mode you pick.</p>
            </div>
            <div class="form-grid">
                <label class="switch-row full"><div><strong>Enable Razorpay</strong><span>Show Razorpay at checkout</span></div><input type="checkbox" class="toggle-input" name="razorpay_enabled" value="1" @checked(old('razorpay_enabled', $s['razorpay_enabled']) == '1')></label>
                <div class="field"><label for="razorpay_mode">Mode</label><select id="razorpay_mode" name="razorpay_mode" class="input"><option value="test" @selected(old('razorpay_mode', $s['razorpay_mode']) === 'test')>Test (rzp_test_…)</option><option value="live" @selected(old('razorpay_mode', $s['razorpay_mode']) === 'live')>Live (rzp_live_…)</option></select></div>
                {!! $field('razorpay_key_id', 'Key ID', null, 'text', 'rzp_test_…') !!}
                <div class="field"><label for="razorpay_key_secret">Key secret</label><input id="razorpay_key_secret" type="password" name="razorpay_key_secret" class="input" autocomplete="off" placeholder="{{ $s['razorpay_key_secret'] ? '•••••••• saved — leave blank to keep' : 'Not set' }}"></div>
                <div class="field"><label for="razorpay_webhook_secret">Webhook secret</label><input id="razorpay_webhook_secret" type="password" name="razorpay_webhook_secret" class="input" autocomplete="off" placeholder="{{ $s['razorpay_webhook_secret'] ? '•••••••• saved — leave blank to keep' : 'The secret you type when creating the webhook' }}"></div>
                <div class="field full"><div class="hint">Webhook URL (Razorpay Dashboard → Webhooks → Add): <span class="code">{{ url('/webhooks/razorpay') }}</span> with events <span class="code">payment.captured</span> and <span class="code">order.paid</span>. Switching mode? Enter the key secret for the new mode too.</div></div>
            </div>
        </div>

        <div class="form-section">
            <div><h3>Cashfree Payments</h3><p>UPI, cards, net banking and wallets for Indian customers. Get keys from Cashfree Dashboard → Developers → API Keys.</p></div>
            <div class="form-grid">
                <label class="switch-row full"><div><strong>Enable Cashfree</strong><span>Show Cashfree at checkout</span></div><input type="checkbox" class="toggle-input" name="cashfree_enabled" value="1" @checked(old('cashfree_enabled', $s['cashfree_enabled']) == '1')></label>
                <div class="field"><label for="cashfree_mode">Environment</label><select id="cashfree_mode" name="cashfree_mode" class="input"><option value="sandbox" @selected($s['cashfree_mode'] === 'sandbox')>Sandbox (test)</option><option value="production" @selected($s['cashfree_mode'] === 'production')>Production (live)</option></select></div>
                {!! $field('cashfree_app_id', 'App ID (Client ID)') !!}
                <div class="field full"><label for="cashfree_secret_key">Secret key</label><input id="cashfree_secret_key" type="password" name="cashfree_secret_key" class="input" autocomplete="off" placeholder="{{ $s['cashfree_secret_key'] ? '•••••••• saved — leave blank to keep' : 'Not set' }}"><div class="hint">Stored encrypted. Webhook URL: <span class="code">{{ url('/webhooks/cashfree') }}</span> (signature is verified with this secret key)</div></div>
            </div>
        </div>

        <div class="form-section">
            <div><h3>Stripe</h3><p>International card payments in USD (and INR). Get keys from Stripe Dashboard → Developers → API keys.</p></div>
            <div class="form-grid">
                <label class="switch-row full"><div><strong>Enable Stripe</strong><span>Show Stripe at checkout</span></div><input type="checkbox" class="toggle-input" name="stripe_enabled" value="1" @checked(old('stripe_enabled', $s['stripe_enabled']) == '1')></label>
                <div class="field"><label for="stripe_mode">Mode</label><select id="stripe_mode" name="stripe_mode" class="input"><option value="test" @selected($s['stripe_mode'] === 'test')>Test</option><option value="live" @selected($s['stripe_mode'] === 'live')>Live</option></select></div>
                {!! $field('stripe_publishable_key', 'Publishable key', null, 'text', 'pk_test_…') !!}
                <div class="field"><label for="stripe_secret_key">Secret key</label><input id="stripe_secret_key" type="password" name="stripe_secret_key" class="input" autocomplete="off" placeholder="{{ $s['stripe_secret_key'] ? '•••••••• saved — leave blank to keep' : 'sk_test_…' }}"></div>
                <div class="field"><label for="stripe_webhook_secret">Webhook signing secret</label><input id="stripe_webhook_secret" type="password" name="stripe_webhook_secret" class="input" autocomplete="off" placeholder="{{ $s['stripe_webhook_secret'] ? '•••••••• saved — leave blank to keep' : 'whsec_…' }}"></div>
                <div class="field full"><div class="hint">Webhook endpoint: <span class="code">{{ url('/webhooks/stripe') }}</span> — events <span class="code">checkout.session.completed</span> and <span class="code">checkout.session.async_payment_succeeded</span>.</div></div>
            </div>
        </div>
    </div>
    <div class="sticky-actions"><button class="btn btn-primary" type="submit">Save settings</button></div>
</form>

<form method="POST" action="{{ admin_url('settings/test-mail') }}" class="panel">
    @csrf
    <div class="panel-body">
        <div class="form-section">
            <div><h3>Send a test email</h3><p>Save the Email (SMTP) section first, then send a test to check that mail is delivered.</p></div>
            <div class="form-grid">
                <div class="field"><label for="test_email">Send to</label><input id="test_email" type="email" name="test_email" class="input" value="{{ old('test_email', auth()->user()->email) }}" required></div>
                <div class="field" style="align-self:end"><button class="btn btn-outline" type="submit"><x-icon name="mail" /> Send test email</button></div>
            </div>
        </div>
    </div>
</form>

<form method="POST" action="{{ admin_url('password') }}" class="panel">
    @csrf @method('PUT')
    <div class="panel-body">
        <div class="form-section">
            <div><h3>Admin password</h3><p>Use at least 12 characters with letters and numbers.</p></div>
            <div class="form-grid">
                <div class="field full"><label for="current_password">Current password</label><input id="current_password" type="password" name="current_password" class="input" autocomplete="current-password"></div>
                <div class="field"><label for="password">New password</label><input id="password" type="password" name="password" class="input" autocomplete="new-password"></div>
                <div class="field"><label for="password_confirmation">Confirm</label><input id="password_confirmation" type="password" name="password_confirmation" class="input" autocomplete="new-password"></div>
                <div class="field"><button class="btn btn-outline">Change password</button></div>
            </div>
        </div>
    </div>
</form>
@endsection
