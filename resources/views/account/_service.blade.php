@php
    $pct = 100;
    if ($i->service_ends_at && $i->order->paid_at) {
        $span = max(1, $i->order->paid_at->diffInSeconds($i->service_ends_at));
        $pct = (int) round(min(100, max(0, now()->diffInSeconds($i->service_ends_at, false) / $span * 100)));
    }
@endphp
<div class="svc">
    <span class="tile"><x-icon :name="$i->plan?->category?->icon ?? 'box'" /></span>
    <div>
        <strong>{{ $i->name }} <span class="state {{ $s }}">{{ $stateText[$s] }}</span></strong>
        <div class="meta">{{ $i->plan?->category?->name ?? 'Service' }} · {{ $i->cycleLabel() }} · {{ $i->service_ends_at ? ($s === 'expired' ? 'Expired on ' : 'Valid until ').$i->service_ends_at->format('d M Y') : 'One-time purchase' }}</div>
        @if ($i->service_ends_at)<div class="bar" title="{{ $pct }}% of the period left"><i class="{{ in_array($s, ['expiring', 'expired']) ? 'warn' : '' }}" style="--w:{{ $pct }}%"></i></div>@endif
    </div>
    <div class="svc-actions">
        @if ($i->order->invoice_number)<a href="{{ url('/orders/'.$i->order->number.'/invoice') }}" target="_blank" class="icon-btn" title="Invoice {{ $i->order->invoice_number }}"><x-icon name="download" /></a>@endif
        <a href="{{ url('/orders/'.$i->order->number) }}" class="icon-btn" title="Order details"><x-icon name="eye" /></a>
        @if ($i->plan && $i->service_ends_at && $i->plan->is_active)<a href="{{ url('/cart/add/'.$i->plan->slug.'?cycle='.$i->cycle) }}" class="btn {{ in_array($s, ['expiring', 'expired']) ? 'btn-primary' : 'btn-outline' }} btn-sm">Renew</a>@endif
    </div>
</div>
