<div class="auth-art">
    <a href="{{ url('/') }}" class="brand" style="color:#fff;margin-bottom:auto"><span class="brand-mark" style="background:#fff;color:var(--blue-700)"><x-icon name="logo" /></span><span>{{ setting('site_name') }}<small style="color:#a9c3ff">Software &amp; Services</small></span></a>
    <div style="margin:3rem 0">
        <span class="eyebrow eyebrow-light">{{ $eyebrow }}</span>
        <h2>{{ $heading }}</h2>
        <ul class="tick-list mt-1">@foreach ($points as $p)<li><span class="tick"><x-icon name="check" /></span> {{ $p }}</li>@endforeach</ul>
    </div>
    <div class="auth-trust">
        <span><x-icon name="lock" /> 256-bit SSL</span><span><x-icon name="shield" /> Verified payments</span><span><x-icon name="receipt" /> {{ setting('tax_label') }} invoices</span>
    </div>
</div>
