<div class="grid">@forelse($plans as $plan)
<article><small>{{ $plan->period }}</small><h3>{{ $plan->name }}</h3><p>{{ $plan->description }}</p><p class="price">{{ session('currency','USD') }} {{ number_format($plan->{session('currency','USD')}/100,2) }}</p><form method="post" action="/cart">@csrf<input type="hidden" name="plan" value="{{ $plan->id }}"><button name="action" value="add">Add to cart</button></form></article>
@empty
<div class="quote"><div><h3>Request a scoped quote</h3><p>Share your project goals, preferred service period and currency. The team can confirm scope and availability before you order.</p></div><a class="primary" href="/contact">Request pricing ↗</a></div>
@endforelse</div>
