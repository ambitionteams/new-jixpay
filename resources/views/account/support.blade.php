@extends('layouts.app')
@section('title', 'Help & support')
@section('crumb', 'Account')
@section('content')
<div class="admin-grid cols-3">
    @if (setting('support_email'))<a href="mailto:{{ setting('support_email') }}" class="stat fade-up"><div class="stat-top"><span>Email us</span><x-icon name="mail" /></div><strong style="font-size:1.02rem">{{ setting('support_email') }}</strong><small>Reply within one business day</small></a>@endif
    @if (setting('support_phone'))<a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('support_phone')) }}" class="stat fade-up" style="--d:.05s"><div class="stat-top"><span>Call us</span><x-icon name="phone" class="icon green" /></div><strong style="font-size:1.02rem">{{ setting('support_phone') }}</strong><small>{{ setting('business_hours') ?: 'Mon–Sat, 10 AM – 7 PM IST' }}</small></a>@endif
    <a href="{{ url('/refund-policy') }}" class="stat fade-up" style="--d:.1s"><div class="stat-top"><span>Policies</span><x-icon name="refresh" class="icon violet" /></div><strong style="font-size:1.02rem">Refunds &amp; cancellation</strong><small>Eligibility and timelines</small></a>
</div>

<div class="admin-grid main-side">
    <form method="POST" action="{{ url('/contact') }}" class="panel fade-up" style="--d:.15s">
        @csrf
        <div class="panel-head"><h2>Raise a support request</h2></div>
        <div class="panel-body">
            <input type="hidden" name="name" value="{{ $user->name }}">
            <input type="hidden" name="email" value="{{ $user->email }}">
            <input type="hidden" name="phone" value="{{ $user->phone }}">
            <input type="hidden" name="company" value="{{ $user->company }}">
            <input type="hidden" name="consent" value="1">
            <div class="hp" aria-hidden="true" style="position:absolute;left:-9999px"><input name="website" tabindex="-1" autocomplete="off"></div>
            <div class="form-grid">
                <div class="field"><label for="interest">Topic</label>
                    <select id="interest" name="interest" class="input">
                        @foreach (['Technical support', 'Billing & invoices', 'Plan upgrade / renewal', 'Change login email', 'Refund / cancellation', 'Something else'] as $t)<option>{{ $t }}</option>@endforeach
                    </select></div>
                <div class="field"><label for="order_ref">Related order</label>
                    <select id="order_ref" class="input" onchange="var m=document.getElementById('message'); if(this.value && m.value.indexOf(this.value)===-1){ m.value = 'Order ' + this.value + ': ' + m.value; }">
                        <option value="">— None —</option>
                        @foreach ($recent as $o)<option value="{{ $o->number }}">{{ $o->number }} · {{ \Illuminate\Support\Str::limit($o->item_name, 36) }}</option>@endforeach
                    </select></div>
                <div class="field full"><label for="message">How can we help?</label><textarea id="message" name="message" rows="6" class="input" required minlength="10" placeholder="Describe the issue. Include screenshots links or steps if possible.">{{ old('message') }}</textarea></div>
            </div>
            <div class="form-actions"><button class="btn btn-primary" type="submit"><x-icon name="send" /> Send request</button><span class="small muted">Replies go to {{ $user->email }}</span></div>
        </div>
    </form>
    <div class="panel fade-up" style="--d:.2s">
        <div class="panel-head"><h2>Quick answers</h2></div>
        <div class="panel-body faq-mini">
            <details><summary>Where do I download my invoice?</summary><p>Go to <a href="{{ url('/invoices') }}">Invoices</a> and click PDF next to any payment. GST invoices include your GSTIN if you added one in your profile.</p></details>
            <details><summary>How does the wallet work?</summary><p>{{ setting('tax_label') }} is charged once on a wallet recharge. Plans bought from the wallet have no extra {{ setting('tax_label') }}.</p></details>
            <details><summary>Will my plan auto-renew?</summary><p>No. All plans are prepaid. You can renew from <a href="{{ url('/services') }}">My services</a> any time.</p></details>
            <details><summary>How do I turn on 2-step sign-in?</summary><p>Open <a href="{{ url('/settings') }}#security">Settings &amp; security</a> and confirm with your password.</p></details>
        </div>
    </div>
</div>
@endsection
