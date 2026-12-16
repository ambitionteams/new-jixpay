{{-- Expects: $categories (with activePlans), optional $scopeId --}}
@php $currency = current_currency(); $scopeId = $scopeId ?? 'pricing'; @endphp
<div id="{{ $scopeId }}" data-tabs>
    <div class="pricing-controls">
        <div class="tabs" role="tablist">
            @foreach ($categories as $i => $cat)
                <button type="button" role="tab" data-tab="{{ $cat->slug }}" class="{{ $i === 0 ? 'active' : '' }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}"><x-icon :name="$cat->icon" /> {{ $cat->name }}</button>
            @endforeach
        </div>
        <span class="toggle">Monthly <button type="button" class="switch" role="switch" aria-checked="false" aria-label="Show yearly prices" data-cycle-toggle="#{{ $scopeId }}"></button> Yearly <span class="save-badge">Save up to 17%</span></span>
    </div>
    @foreach ($categories as $i => $cat)
        <div data-panel="{{ $cat->slug }}" @if ($i !== 0) hidden @endif>
            <div class="plans-slider" data-slider>
                <button type="button" class="slider-arrow prev" data-slide="-1" aria-label="Previous plans" hidden><x-icon name="arrow-left" /></button>
                <div class="plans" data-cycle="monthly" data-slider-track>
                    @foreach ($cat->activePlans as $plan)
                        @include('partials.plan-card', ['plan' => $plan, 'currency' => $currency])
                    @endforeach
                </div>
                <button type="button" class="slider-arrow next" data-slide="1" aria-label="More plans" hidden><x-icon name="arrow-right" /></button>
            </div>
        </div>
    @endforeach
    <div class="pricing-note">
        <span><x-icon name="refresh" /> No auto-debit — renew only when you choose</span>
        <span><x-icon name="receipt" /> {{ setting('tax_label') }} invoice with every payment</span>
        <span><x-icon name="shield" /> Secure payment via trusted gateways</span>
        <span><x-icon name="globe" /> Prices in {{ $currency === 'INR' ? 'Indian Rupees' : 'US Dollars' }} — switch currency at the top</span>
    </div>
</div>
