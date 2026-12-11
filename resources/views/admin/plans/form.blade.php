@extends('layouts.admin')
@section('title', $plan->exists ? 'Edit '.$plan->name : 'New plan')
@section('crumb', 'Plans & Pricing')
@section('content')
<form method="POST" action="{{ $plan->exists ? admin_url('plans/'.$plan->id) : admin_url('plans') }}" class="panel">
    @csrf @if ($plan->exists) @method('PUT') @endif
    <div class="panel-body">
        <div class="form-section">
            <div><h3>Basics</h3><p>Name, category and the short line shown under the plan name.</p></div>
            <div class="form-grid">
                <div class="field"><label for="name">Plan name</label><input id="name" name="name" class="input" value="{{ old('name', $plan->name) }}" required></div>
                <div class="field"><label for="slug">URL slug</label><input id="slug" name="slug" class="input" value="{{ old('slug', $plan->slug) }}" required pattern="[A-Za-z0-9_-]+"><div class="hint">Used in /checkout/<span class="code">slug</span></div></div>
                <div class="field"><label for="category_id">Category</label><select id="category_id" name="category_id" class="input">@foreach ($categories as $c)<option value="{{ $c->id }}" @selected((int) old('category_id', $plan->category_id) === $c->id)>{{ $c->name }}</option>@endforeach</select></div>
                <div class="field"><label for="billing">Billing type</label><select id="billing" name="billing" class="input"><option value="subscription" @selected(old('billing', $plan->billing) === 'subscription')>Subscription (monthly / yearly)</option><option value="one_time" @selected(old('billing', $plan->billing) === 'one_time')>One-time payment</option></select></div>
                <div class="field full"><label for="tagline">Tagline</label><input id="tagline" name="tagline" class="input" value="{{ old('tagline', $plan->tagline) }}" placeholder="For growing sales teams"></div>
            </div>
        </div>
        <div class="form-section">
            <div><h3>Pricing</h3><p>Enter prices before tax. Tax rates are set in Settings. For one-time plans, only the first row is used.</p></div>
            <div class="form-grid">
                <div class="field"><label for="price_inr">Monthly / one-time price (₹ INR)</label><input id="price_inr" type="number" step="0.01" min="1" name="price_inr" class="input" value="{{ old('price_inr', $plan->price_inr) }}" required></div>
                <div class="field"><label for="price_usd">Monthly / one-time price ($ USD)</label><input id="price_usd" type="number" step="0.01" min="1" name="price_usd" class="input" value="{{ old('price_usd', $plan->price_usd) }}" required></div>
                <div class="field"><label for="yearly_price_inr">Yearly price (₹ INR) <span class="opt">optional</span></label><input id="yearly_price_inr" type="number" step="0.01" min="1" name="yearly_price_inr" class="input" value="{{ old('yearly_price_inr', $plan->yearly_price_inr) }}"></div>
                <div class="field"><label for="yearly_price_usd">Yearly price ($ USD) <span class="opt">optional</span></label><input id="yearly_price_usd" type="number" step="0.01" min="1" name="yearly_price_usd" class="input" value="{{ old('yearly_price_usd', $plan->yearly_price_usd) }}"></div>
                <div class="field full"><div class="hint">Leave both yearly prices empty to offer monthly billing only. Tip: yearly = 10 × monthly gives customers “2 months free”.</div></div>
            </div>
        </div>
        <div class="form-section">
            <div><h3>Features &amp; delivery</h3><p>One feature per line. Shown as a checklist on the pricing card and at checkout.</p></div>
            <div class="form-grid">
                <div class="field full"><label for="features_text">Features</label><textarea id="features_text" name="features_text" class="input" rows="7">{{ old('features_text', implode("\n", (array) $plan->features)) }}</textarea></div>
                <div class="field"><label for="delivery">Delivery / go-live text</label><input id="delivery" name="delivery" class="input" value="{{ old('delivery', $plan->delivery) }}" placeholder="Go-live in 3 business days"></div>
                <div class="field"><label for="sort">Display order</label><input id="sort" type="number" min="0" name="sort" class="input" value="{{ old('sort', $plan->sort ?? 0) }}"></div>
            </div>
        </div>
        <div class="form-section">
            <div><h3>Visibility</h3><p>Hidden plans cannot be purchased.</p></div>
            <div style="display:grid;gap:12px">
                <label class="switch-row"><div><strong>Visible on website</strong><span>Customers can see and buy this plan</span></div><input type="checkbox" class="toggle-input" name="is_active" value="1" @checked(old('is_active', $plan->is_active))></label>
                <label class="switch-row"><div><strong>Highlight as “Most popular”</strong><span>Shows the plan with a dark highlighted card</span></div><input type="checkbox" class="toggle-input" name="is_popular" value="1" @checked(old('is_popular', $plan->is_popular))></label>
            </div>
        </div>
    </div>
    <div class="sticky-actions"><a href="{{ admin_url('plans') }}" class="btn btn-outline">Cancel</a><button class="btn btn-primary" type="submit">{{ $plan->exists ? 'Save changes' : 'Create plan' }}</button></div>
</form>
@endsection
