@extends('shop.layout')
@section('title','Your cart')
@section('body')
<h1>Your cart</h1>
@forelse($plans as $plan)
    <article class="cart-row">
        <div><strong>{{ $plan->name }}</strong><br>{{ $plan->period }} · {{ $currency }} {{ number_format($plan->$currency/100,2) }}</div>
        <form method="post" action="/cart">@csrf
            <input type="hidden" name="plan" value="{{ $plan->id }}">
            <button name="action" value="remove">Remove</button>
        </form>
    </article>
@empty
    <p>Your cart is empty. <a href="/">Explore services</a></p>
@endforelse
@if($plans->isNotEmpty())
    <a href="/">Continue shopping</a>
    <h2>Total · {{ $currency }} {{ number_format($plans->sum($currency)/100,2) }}</h2>
    @auth
        <form method="post" action="/checkout">@csrf
            <fieldset><legend>Billing details</legend>
                <label>Account type <select name="type">
                    <option value="personal">Personal</option><option value="business" @selected(old('type')==='business')>Business</option>
                </select></label>
                <label>Billing name<input name="name" value="{{ old('name',auth()->user()->name) }}" autocomplete="name" required></label>
                <label>Billing address<textarea name="address" autocomplete="street-address" required>{{ old('address') }}</textarea></label>
                <label>Country (2-letter code)<input name="country" value="{{ old('country') }}" minlength="2" maxlength="2" autocomplete="country" required></label>
                <label>GSTIN (required for Indian businesses)<input name="gstin" value="{{ old('gstin') }}" maxlength="15"></label>
                <button>Place unpaid order</button>
            </fieldset>
        </form>
    @else
        <a class="primary" href="/login">Sign in to check out</a>
    @endauth
@endif
@endsection
