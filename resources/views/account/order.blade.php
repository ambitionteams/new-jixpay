@extends('layouts.app')
@section('title', ($order->isTopup() ? 'Wallet recharge ' : 'Order ').$order->number)
@section('crumb', 'Orders')
@php
    $items = $order->items;
    $topup = $order->isTopup();
    $walletOn = \App\Support\Wallet::enabled() && ! $topup;
    $paid = $order->status === 'paid';
@endphp
@section('content')
    <div class="admin-grid main-side fade-up">
        <div style="display:grid;gap:24px">
            @if (request('payment') === 'cancelled')<div class="alert alert-warning"><x-icon name="alert" /> <span>Payment was cancelled. You can try again below.</span></div>@endif
            <div class="card">
                <div class="card-title"><h3>{{ $order->item_name }}</h3>@include('account._status', ['status' => $order->status])</div>
                <div class="info-grid">
                    <div><small>Order number</small><span>{{ $order->number }}</span></div>
                    <div><small>Order date</small><span>{{ $order->created_at->format('d M Y, h:i A') }}</span></div>
                    @if ($paid)
                        <div><small>Invoice number</small><span>{{ $order->invoice_number ?: '—' }}</span></div>
                        <div><small>Paid on</small><span>{{ $order->paid_at->format('d M Y, h:i A') }}</span></div>
                        <div><small>Paid via</small><span>{{ $order->gateway === 'wallet' ? 'Wallet balance' : ucfirst((string) $order->gateway) }}</span></div>
                        <div><small>Payment reference</small><span>{{ $order->gateway_payment_id ?: '—' }}</span></div>
                    @else
                        <div><small>{{ $topup ? 'Wallet credit' : 'Billing' }}</small><span>{{ $topup ? money($order->subtotal, $order->currency) : $order->cycleLabel() }}</span></div>
                        <div><small>Amount due</small><span>{{ money($order->total, $order->currency) }}</span></div>
                    @endif
                </div>
            </div>

            @if ($items->isNotEmpty())
                <div class="card">
                    <h3>Plans in this order</h3>
                    <ul class="co-items" style="margin-top:1rem">
                        @foreach ($items as $item)
                            <li><span class="tile"><x-icon :name="$item->plan?->category?->icon ?? 'box'" /></span>
                                <div><strong>{{ $item->name }}</strong><small>{{ $item->cycleLabel() }}{{ $item->service_ends_at ? " · valid until ".$item->service_ends_at->format("d M Y") : ($paid ? " · one-time / lifetime" : "") }}</small></div>
                                <span>{{ money($item->amount, $order->currency) }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (in_array($order->status, ['pending', 'failed']))
                <div class="card">
                    <h3>Choose a payment method</h3>
                    @error('payment')<div class="alert alert-error"><x-icon name="alert" /> <span>{{ $message }}</span></div>@enderror
                    @if ($walletOn)
                        <form method="POST" action="{{ url('/orders/'.$order->number.'/pay') }}" class="mb-1">
                            @csrf <input type="hidden" name="gateway" value="wallet">
                            <div class="pay-option {{ $walletBalance >= $order->subtotal ? 'selected' : 'disabled' }}" style="cursor:default;grid-template-columns:auto 1fr auto">
                                <span class="tile"><x-icon name="wallet" /></span>
                                <div><strong>Pay from wallet <span class="pill pill-green">No {{ setting('tax_label') }}</span></strong><small>Balance {{ money($walletBalance, $order->currency) }}@if ($walletBalance < $order->subtotal) · <a href="{{ url('/wallet') }}">recharge wallet</a>@endif</small></div>
                                <button class="btn btn-primary btn-sm" type="submit" @disabled($walletBalance < $order->subtotal)>Pay {{ money($order->subtotal, $order->currency) }}</button>
                            </div>
                        </form>
                    @endif
                    @if ($gateways)
                        <form method="POST" action="{{ url('/orders/'.$order->number.'/pay') }}" style="display:grid;gap:12px">
                            @csrf
                            @foreach ($gateways as $id => $g)
                                <label class="gateway"><input type="radio" name="gateway" value="{{ $id }}" @checked($loop->first)><div><strong>{{ $g['name'] }}</strong><small>{{ $g['note'] }}</small></div><span class="tile"><x-icon :name="$id === 'stripe' ? 'card' : 'wallet'" /></span></label>
                            @endforeach
                            <button class="btn btn-primary btn-lg btn-block" type="submit">Pay {{ money($order->total, $order->currency) }} securely <x-icon name="lock" /></button>
                            <div class="secure-note"><x-icon name="shield" /> You’ll be taken to the payment partner’s secure page. We never store card or UPI details.</div>
                        </form>
                    @elseif (! $walletOn)
                        <div class="alert alert-info mb-0"><x-icon name="info" /> <span>Online payment is being activated. Our team will contact you at {{ $order->billing['email'] ?? auth()->user()->email }} with payment instructions for this order{{ setting('support_email') ? ', or write to '.setting('support_email') : '' }}.</span></div>
                    @endif
                </div>
            @endif

            <div class="card">
                <h3>Billing details</h3>
                @php $b = $order->billing; @endphp
                <p class="mb-0">{{ $b['name'] ?? '' }}@if (! empty($b['company']))<br>{{ $b['company'] }}@endif
                    @if (! empty($b['address']))<br>{{ $b['address'] }}, {{ $b['city'] ?? '' }}, {{ $b['state'] ?? '' }} {{ $b['postal_code'] ?? '' }}@endif
                    <br>{{ config('countries.'.($b['country'] ?? ''), $b['country'] ?? '') }}<br>{{ $b['email'] ?? '' }} · {{ $b['phone'] ?? '' }}@if (! empty($b['gstin']))<br>GSTIN: {{ $b['gstin'] }}@endif</p>
            </div>
        </div>

        <aside class="summary" style="display:grid;gap:24px">
            <div class="card">
                <h3>Summary</h3>
                <div class="summary-row"><span>Subtotal</span><span>{{ money($order->subtotal, $order->currency) }}</span></div>
                <div class="summary-row"><span>{{ setting('tax_label') }} ({{ (float) $order->tax_rate }}%)</span><span>{{ money($order->tax, $order->currency) }}</span></div>
                <div class="summary-row total"><span>Total</span><span>{{ money($order->total, $order->currency) }}</span></div>
                @if ($order->gateway === 'wallet')<p class="small muted mt-1 mb-0">Paid from wallet. {{ setting('tax_label') }} was charged on your wallet recharge invoice.</p>@endif
                @if ($paid)<a href="{{ url('/orders/'.$order->number.'/invoice') }}" class="btn btn-primary btn-block mt-1"><x-icon name="download" /> View invoice {{ $order->invoice_number }}</a>@endif
                @if ($topup && $paid)<a href="{{ url('/wallet') }}" class="btn btn-outline btn-block mt-1"><x-icon name="wallet" /> Go to wallet</a>@endif
            </div>
            <div class="card">
                <h3>Progress</h3>
                <ul class="timeline">
                    <li class="done"><span class="dot"><x-icon name="check" /></span><div><strong>{{ $topup ? 'Recharge requested' : 'Order placed' }}</strong><span>{{ $order->created_at->format('d M Y') }}</span></div></li>
                    <li class="{{ $paid ? 'done' : '' }}"><span class="dot"><x-icon name="{{ $paid ? 'check' : 'card' }}" /></span><div><strong>Payment {{ $paid ? 'received' : 'pending' }}</strong><span>{{ $order->paid_at?->format('d M Y') ?? 'Awaiting payment' }}</span></div></li>
                    @if ($topup)
                        <li class="{{ $paid ? 'done' : '' }}"><span class="dot"><x-icon name="wallet" /></span><div><strong>Wallet credited</strong><span>{{ $paid ? money($order->subtotal, $order->currency).' added' : 'Right after payment' }}</span></div></li>
                    @else
                        <li class="{{ $paid ? 'done' : '' }}"><span class="dot"><x-icon name="headset" /></span><div><strong>Onboarding</strong><span>Our team contacts you within 1 business day</span></div></li>
                        <li><span class="dot"><x-icon name="rocket" /></span><div><strong>Go live</strong><span>{{ $items->first()?->plan?->delivery ?? $order->plan?->delivery ?? 'As per plan timeline' }}</span></div></li>
                    @endif
                </ul>
            </div>
        </aside>
    </div>
@endsection
