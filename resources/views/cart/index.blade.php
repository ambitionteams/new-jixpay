@extends('layouts.checkout')
@section('title', 'Cart')
@section('step', 'cart')
@php
    $labels = ['monthly' => 'Monthly', 'yearly' => 'Yearly', 'one_time' => 'One-time'];
    $per = ['monthly' => '/ month', 'yearly' => '/ year', 'one_time' => 'one-time'];
@endphp
@section('content')
<div class="ck-container ck-page">
    @if ($lines->isEmpty())
        <div class="ck-empty">
            <span class="ck-empty-icon"><x-icon name="cart" /></span>
            <h1>Your cart is empty</h1>
            <p>Add a CRM, HRMS, invoicing, website or SEO plan to continue.</p>
            <a href="{{ url('/pricing') }}" class="btn btn-primary">Browse plans</a>
        </div>
    @else
        <div class="ck-title-row">
            <h1>Shopping cart <span>{{ $lines->count() }} {{ \Illuminate\Support\Str::plural('item', $lines->count()) }}</span></h1>
            <a href="{{ url('/pricing') }}" class="ck-back"><x-icon name="arrow-right" /> Continue shopping</a>
        </div>

        <div class="ck-cart">
            <div class="ck-panel">
                <div class="ck-cart-head"><span>Plan</span><span>Billing</span><span class="num">Price</span></div>
                @foreach ($lines as $line)
                    @php $plan = $line['plan']; @endphp
                    <div class="ck-cart-row">
                        <div class="ck-item">
                            <span class="ck-thumb"><x-icon :name="$plan->category->icon" /></span>
                            <div>
                                <strong>{{ $plan->name }}</strong>
                                <span class="ck-meta">{{ $plan->category->name }}@if ($plan->delivery) · {{ $plan->delivery }}@endif</span>
                                <ul class="ck-feats">@foreach (array_slice((array) $plan->features, 0, 3) as $f)<li>{{ $f }}</li>@endforeach</ul>
                                <form method="POST" action="{{ url('/cart/'.$plan->id) }}">@csrf @method('DELETE')<button class="ck-link-btn" type="submit">Remove</button></form>
                            </div>
                        </div>
                        <div class="ck-billing">
                            @if (count($plan->cycles()) > 1)
                                <form method="POST" action="{{ url('/cart/'.$plan->id) }}" data-autosubmit>
                                    @csrf @method('PATCH')
                                    <select name="cycle" class="ck-select" aria-label="Billing cycle for {{ $plan->name }}">
                                        @foreach ($plan->cycles() as $c)
                                            <option value="{{ $c }}" @selected($line['cycle'] === $c)>{{ $labels[$c] }}{{ $c === 'yearly' && $plan->yearlySaving() ? ' (save '.$plan->yearlySaving().'%)' : '' }}</option>
                                        @endforeach
                                    </select>
                                    <noscript><button class="ck-link-btn">Update</button></noscript>
                                </form>
                            @else
                                <span class="ck-static">{{ $labels[$line['cycle']] }}</span>
                            @endif
                        </div>
                        <div class="ck-price num"><strong>{{ money($line['price'], $currency) }}</strong><span>{{ $per[$line['cycle']] }}</span></div>
                    </div>
                @endforeach
                <div class="ck-cart-foot">
                    <span><x-icon name="refresh" /> Prepaid, no auto-debit</span>
                    <span><x-icon name="receipt" /> GST invoice with every order</span>
                    <span><x-icon name="headset" /> Setup within 1 business day</span>
                </div>
            </div>

            <aside class="ck-panel ck-summary">
                <h2>Order summary</h2>
                <dl class="ck-totals">
                    <div><dt>Subtotal ({{ $lines->count() }} {{ \Illuminate\Support\Str::plural('item', $lines->count()) }})</dt><dd>{{ money($totals['subtotal'], $currency) }}</dd></div>
                    <div><dt>{{ $totals['rate'] > 0 ? setting('tax_label').' ('.$totals['rate'].'%)' : 'Tax' }}</dt><dd>{{ money($totals['tax'], $currency) }}</dd></div>
                    <div class="grand"><dt>Total</dt><dd><small>{{ $currency }}</small> {{ money($totals['total'], $currency) }}</dd></div>
                </dl>
                <a href="{{ url('/checkout') }}" class="btn btn-primary btn-lg btn-block"><x-icon name="lock" /> {{ auth()->check() ? 'Proceed to checkout' : 'Sign in & checkout' }}</a>
                @guest<p class="ck-note center">You'll sign in or create an account next.</p>@endguest
                @if (\App\Support\Wallet::enabled() && $totals['tax'] > 0)
                    <div class="ck-callout"><x-icon name="wallet" /> <span>Pay with your <strong>wallet balance</strong> and no {{ setting('tax_label') }} is added at checkout.</span></div>
                @endif
                <div class="ck-accept">
                    <span>We accept</span>
                    <div><b>UPI</b><b>Visa</b><b>Mastercard</b><b>RuPay</b><b>Net banking</b>@if (\App\Support\Wallet::enabled())<b>Wallet</b>@endif</div>
                </div>
            </aside>
        </div>

        @if ($suggestions->isNotEmpty())
            <section class="ck-suggest">
                <h2>Customers also add</h2>
                <div class="ck-suggest-grid">
                    @foreach ($suggestions as $p)
                        <div class="ck-panel ck-suggest-card">
                            <span class="ck-thumb"><x-icon :name="$p->category->icon" /></span>
                            <div><strong>{{ $p->name }}</strong><span class="ck-meta">{{ $p->category->name }}</span><span class="ck-suggest-price">{{ money($p->priceFor($currency, $p->cycles()[0]), $currency) }} {{ $p->isSubscription() ? '/ month' : 'one-time' }}</span></div>
                            <a href="{{ url('/cart/add/'.$p->slug) }}" class="btn btn-outline btn-sm">Add</a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endif
</div>
@endsection
