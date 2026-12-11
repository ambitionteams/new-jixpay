{{-- Expects: $plan, $currency --}}
@php
    $cycles = $plan->cycles();
    $hasYearly = in_array('yearly', $cycles, true);
    $monthly = $plan->priceFor($currency, $cycles[0]);
    $yearly = $hasYearly ? $plan->priceFor($currency, 'yearly') : null;
@endphp
<article class="plan {{ $plan->is_popular ? 'popular' : '' }}">
    @if ($plan->is_popular)<span class="plan-ribbon">Most popular</span>@endif
    <h3>{{ $plan->name }}</h3>
    <p class="plan-tag">{{ $plan->tagline }}</p>
    @if ($plan->isSubscription())
        <div class="price" data-cycle-show="monthly"><span class="amount">{{ money($monthly, $currency) }}</span><span class="period">/ month</span></div>
        <p class="price-note" data-cycle-show="monthly">Prepaid monthly · {{ setting($currency === 'INR' ? 'tax_rate_inr' : 'tax_rate_usd') > 0 ? '+ '.setting('tax_label').' as applicable' : 'no auto-renewal' }}</p>
        @if ($hasYearly)
            <div class="price" data-cycle-show="yearly"><span class="amount">{{ money($yearly, $currency) }}</span><span class="period">/ year</span></div>
            <p class="price-note" data-cycle-show="yearly">Save {{ $plan->yearlySaving() }}% vs monthly · billed once a year</p>
        @else
            <div class="price" data-cycle-show="yearly"><span class="amount">{{ money($monthly, $currency) }}</span><span class="period">/ month</span></div>
            <p class="price-note" data-cycle-show="yearly">Monthly billing only</p>
        @endif
    @else
        <div class="price"><span class="amount">{{ money($monthly, $currency) }}</span><span class="period">one-time</span></div>
        <p class="price-note">Single payment · {{ setting($currency === 'INR' ? 'tax_rate_inr' : 'tax_rate_usd') > 0 ? '+ '.setting('tax_label').' as applicable' : 'no recurring fees' }}</p>
    @endif
    <ul class="plan-features">
        @foreach ((array) $plan->features as $feature)
            <li><x-icon name="check" /> <span>{{ $feature }}</span></li>
        @endforeach
    </ul>
    <a href="{{ url('/cart/add/'.$plan->slug) }}?cycle={{ $cycles[0] }}" data-buy data-has-yearly="{{ $hasYearly ? 1 : 0 }}" data-default-cycle="{{ $cycles[0] }}"
       class="btn {{ $plan->is_popular ? 'btn-white' : 'btn-primary' }} btn-block"><x-icon name="cart" /> Add to cart</a>
    @if ($plan->delivery)<div class="plan-delivery"><x-icon name="clock" /> {{ $plan->delivery }}</div>@endif
</article>
