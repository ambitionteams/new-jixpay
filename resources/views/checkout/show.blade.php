@extends('layouts.checkout')
@section('title', 'Checkout')
@section('step', 'details')

@php
    $labels = ['monthly' => 'Monthly', 'yearly' => 'Yearly', 'one_time' => 'One-time'];
    $val = fn ($k, $d = '') => old($k, $last[$k] ?? $d);
    $taxLabel = setting('tax_label');
    $walletOk = $wallet !== null && $wallet >= $totals['subtotal'];
    $default = old('payment_method', array_key_first($gateways) ?? ($walletOk ? 'wallet' : null));
    $noMethods = ! $walletOk && empty($gateways);
    $billingFields = ['name', 'email', 'phone', 'company', 'gstin', 'address', 'city', 'state', 'postal_code', 'country'];
    $billingOpen = collect($billingFields)->contains(fn ($f) => $errors->has($f));
    $err = fn ($f) => $errors->has($f) ? 'is-invalid' : '';
    $payTotal = $default === 'wallet' ? $totals['subtotal'] : $totals['total'];
@endphp

@section('content')
<div class="pc-page">
<form method="POST" action="{{ url('/checkout') }}" class="pc-wrap" data-checkout-pay
      data-subtotal="{{ $totals['subtotal'] }}" data-tax="{{ $totals['tax'] }}" data-total="{{ $totals['total'] }}"
      data-locale="{{ $currency === 'INR' ? 'en-IN' : 'en-US' }}" data-currency="{{ $currency }}">
    @csrf
    <input type="hidden" name="currency" value="{{ $currency }}">

    <div class="pc-main">
        <div class="pc-signed">
            <span class="pc-avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            <div><small>Signed in as</small><strong>{{ $user->email }}</strong></div>
            <a href="{{ url('/cart') }}" class="pc-link"><x-icon name="arrow-right" class="flip" /> Back to cart</a>
        </div>

        @if ($errors->any())<div class="alert alert-error"><x-icon name="alert" /> <div><strong>Please check the following:</strong><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div></div>@endif

        {{-- 1. Payment method --}}
        <section class="pc-card">
            <header class="pc-card-head"><span class="pc-num">1</span><div><h2>Payment method</h2><p>Choose how you'd like to pay</p></div></header>

            <div class="pc-methods">
                {{-- Razorpay (online) --}}
                @if (isset($gateways['razorpay']) || $razorpayPending)
                    <label class="pc-method {{ $razorpayPending ? 'is-disabled' : '' }}">
                        <input type="radio" name="payment_method" value="razorpay" @checked($default === 'razorpay') @disabled($razorpayPending)>
                        <span class="pc-radio"></span>
                        <span class="pc-method-icon rz"><x-icon name="card" /></span>
                        <span class="pc-method-body">
                            <span class="pc-method-title">Pay online <em>via Razorpay</em> @unless ($razorpayPending)<b class="pc-tag blue">Recommended</b>@endunless</span>
                            <span class="pc-method-desc">UPI, credit / debit cards, net banking &amp; wallets</span>
                            <span class="pc-chips"><i>UPI</i><i>Visa</i><i>Mastercard</i><i>RuPay</i><i>Net banking</i></span>
                            @if ($razorpayPending)
                                <span class="pc-method-warn"><x-icon name="info" /> Online payment is not active yet.
                                    @if ($user->is_admin)<a href="{{ admin_url('settings') }}#razorpay">Add Razorpay keys in Admin → Settings</a>@endif
                                </span>
                            @endif
                        </span>
                        <span class="pc-method-amt"><strong>{{ money($totals['total'], $currency) }}</strong><small>incl. {{ $taxLabel }}</small></span>
                    </label>
                @endif

                {{-- Other gateways --}}
                @foreach ($gateways as $id => $g)
                    @continue($id === 'razorpay')
                    <label class="pc-method">
                        <input type="radio" name="payment_method" value="{{ $id }}" @checked($default === $id)>
                        <span class="pc-radio"></span>
                        <span class="pc-method-icon"><x-icon name="{{ $id === 'stripe' ? 'globe' : 'card' }}" /></span>
                        <span class="pc-method-body">
                            <span class="pc-method-title">{{ $id === 'stripe' ? 'International card' : 'Pay online' }} <em>via {{ $g['name'] }}</em></span>
                            <span class="pc-method-desc">{{ $g['note'] }}</span>
                        </span>
                        <span class="pc-method-amt"><strong>{{ money($totals['total'], $currency) }}</strong><small>incl. {{ $taxLabel }}</small></span>
                    </label>
                @endforeach

                {{-- Wallet --}}
                @if ($wallet !== null)
                    <label class="pc-method {{ $walletOk ? '' : 'is-disabled' }}">
                        <input type="radio" name="payment_method" value="wallet" data-no-tax @checked($default === 'wallet') @disabled(! $walletOk)>
                        <span class="pc-radio"></span>
                        <span class="pc-method-icon wl"><x-icon name="wallet" /></span>
                        <span class="pc-method-body">
                            <span class="pc-method-title">{{ setting('site_name') }} Wallet <b class="pc-tag green">No {{ $taxLabel }}</b></span>
                            <span class="pc-method-desc">Available balance: <strong>{{ money($wallet, $currency) }}</strong></span>
                            @if ($walletOk)
                                @if ($totals['tax'] > 0)<span class="pc-method-save">You save {{ money($totals['tax'], $currency) }} — {{ $taxLabel }} was already billed on your wallet recharge.</span>@endif
                            @else
                                <span class="pc-method-warn"><x-icon name="info" /> Add {{ money($totals['subtotal'] - $wallet, $currency) }} more to pay with wallet. <a href="{{ url('/wallet') }}">Add money</a></span>
                            @endif
                        </span>
                        <span class="pc-method-amt"><strong>{{ money($totals['subtotal'], $currency) }}</strong><small>no {{ $taxLabel }}</small></span>
                    </label>
                @endif
            </div>

            @if ($noMethods)
                <div class="pc-info"><x-icon name="info" /> <span>Online payment is being activated. You can still place the order — our team will share payment instructions by email.</span></div>
            @endif
        </section>

        {{-- 2. Billing details (optional) --}}
        <section class="pc-card">
            <details class="pc-billing" @if ($billingOpen) open @endif>
                <summary class="pc-card-head">
                    <span class="pc-num">2</span>
                    <div><h2>Billing details <b class="pc-tag">Optional</b></h2>
                        <p>Invoice will be issued to <strong>{{ $val('company', $user->company) ?: $val('name', $user->name) }}</strong> · {{ $val('email', $user->email) }}</p></div>
                    <span class="pc-toggle"><span class="when-closed">Add GSTIN / address</span><span class="when-open">Hide</span> <x-icon name="chevron-down" /></span>
                </summary>
                <div class="pc-grid">
                    <div class="pc-field half"><label for="name">Name on invoice</label><input id="name" name="name" value="{{ $val('name', $user->name) }}" class="input {{ $err('name') }}" autocomplete="name"></div>
                    <div class="pc-field half"><label for="phone">Mobile number</label><input id="phone" type="tel" name="phone" value="{{ $val('phone', $user->phone) }}" class="input {{ $err('phone') }}" autocomplete="tel"></div>
                    <div class="pc-field half"><label for="email">Invoice email</label><input id="email" type="email" name="email" value="{{ $val('email', $user->email) }}" class="input {{ $err('email') }}" autocomplete="email"></div>
                    <div class="pc-field half"><label for="company">Company name</label><input id="company" name="company" value="{{ $val('company', $user->company) }}" class="input" autocomplete="organization"></div>
                    <div class="pc-field half"><label for="gstin">GSTIN <small>for input tax credit</small></label><input id="gstin" name="gstin" value="{{ $val('gstin', $user->gstin) }}" class="input {{ $err('gstin') }}" maxlength="15" style="text-transform:uppercase" placeholder="22AAAAA0000A1Z5"></div>
                    <div class="pc-field half"><label for="country">Country</label>
                        <select id="country" name="country" class="input" autocomplete="country">@foreach (config('countries') as $code => $country)<option value="{{ $code }}" @selected($val('country', $user->country ?: ($currency === 'INR' ? 'IN' : 'US')) === $code)>{{ $country }}</option>@endforeach</select></div>
                    <div class="pc-field"><label for="address">Address</label><input id="address" name="address" value="{{ $val('address') }}" class="input {{ $err('address') }}" autocomplete="street-address" placeholder="Building, street, area"></div>
                    <div class="pc-field third"><label for="city">City</label><input id="city" name="city" value="{{ $val('city') }}" class="input" autocomplete="address-level2"></div>
                    <div class="pc-field third"><label for="state">State</label><input id="state" name="state" value="{{ $val('state') }}" class="input" autocomplete="address-level1"></div>
                    <div class="pc-field third"><label for="postal_code">PIN / ZIP</label><input id="postal_code" name="postal_code" value="{{ $val('postal_code') }}" class="input" autocomplete="postal-code"></div>
                </div>
            </details>
        </section>
    </div>

    {{-- Summary + pay --}}
    <aside class="pc-side">
        <div class="pc-summary">
            <div class="pc-sum-head"><h2>Order summary</h2><a href="{{ url('/cart') }}">Edit</a></div>
            <ul class="pc-lines">
                @foreach ($lines as $line)
                    <li>
                        <span class="pc-thumb"><x-icon :name="$line['plan']->category->icon" /></span>
                        <div><strong>{{ $line['plan']->name }}</strong><span>{{ $line['plan']->category->name }} · {{ $labels[$line['cycle']] }}</span></div>
                        <em>{{ money($line['price'], $currency) }}</em>
                    </li>
                @endforeach
            </ul>
            <dl class="pc-totals">
                <div><dt>Subtotal</dt><dd>{{ money($totals['subtotal'], $currency) }}</dd></div>
                <div><dt>{{ $totals['rate'] > 0 ? $taxLabel.' ('.$totals['rate'].'%)' : 'Tax' }}</dt><dd data-co="tax">{{ money($default === 'wallet' ? 0 : $totals['tax'], $currency) }}</dd></div>
                <div class="pc-wallet-note" data-co="wallet-note" @if ($default !== 'wallet') hidden @endif><dt>Paid from wallet</dt><dd>No {{ $taxLabel }}</dd></div>
                <div class="grand"><dt>Total due</dt><dd><small>{{ $currency }}</small> <span data-co="total">{{ money($payTotal, $currency) }}</span></dd></div>
            </dl>

            <label class="pc-terms"><input type="checkbox" name="terms" value="1" @checked(old('terms'))> <span>I agree to the <a href="{{ url('/terms-and-conditions') }}" target="_blank">Terms</a>, <a href="{{ url('/refund-policy') }}" target="_blank">Refund Policy</a> and <a href="{{ url('/privacy-policy') }}" target="_blank">Privacy Policy</a>.</span></label>
            <button type="submit" class="btn btn-primary btn-lg btn-block pc-pay"><x-icon name="lock" /> <span data-co="button">{{ $noMethods ? 'Place order' : 'Pay '.money($payTotal, $currency) }}</span></button>
            <p class="pc-secure"><x-icon name="shield" /> 256-bit SSL encrypted · We never store card or UPI details</p>
        </div>
        <ul class="pc-trust">
            <li><x-icon name="refresh" /><div><strong>No auto-debit</strong><span>Prepaid plan — renew only when you choose</span></div></li>
            <li><x-icon name="receipt" /><div><strong>Instant {{ $taxLabel }} invoice</strong><span>Download from your dashboard after payment</span></div></li>
            <li><x-icon name="headset" /><div><strong>Setup within 1 business day</strong><span>Our team contacts you after payment</span></div></li>
        </ul>
    </aside>
</form>
</div>
@endsection
