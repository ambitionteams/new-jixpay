@extends('layouts.app')
@section('title', 'Invoices')
@section('crumb', 'Billing')
@php
    $paidTotal = $invoices->getCollection()->groupBy('currency')->map->sum('total');
@endphp
@section('content')
<div class="admin-grid cols-3">
    <div class="stat fade-up"><div class="stat-top"><span>Invoices</span><x-icon name="file" /></div><strong>{{ $invoices->total() }}</strong><small>One tax invoice for every payment</small></div>
    <div class="stat fade-up" style="--d:.05s"><div class="stat-top"><span>Total billed</span><x-icon name="receipt" class="icon green" /></div><strong>{{ $paidTotal->map(fn ($v, $c) => money($v, $c))->implode(' + ') ?: money(0, current_currency()) }}</strong><small>{{ $invoices->total() > $invoices->count() ? 'On this page' : 'All time' }}</small></div>
    <div class="stat fade-up" style="--d:.1s"><div class="stat-top"><span>Billing details</span><x-icon name="building" class="icon violet" /></div><strong style="font-size:1.05rem">{{ auth()->user()->company ?: auth()->user()->name }}</strong><small>{{ auth()->user()->gstin ? 'GSTIN '.auth()->user()->gstin : 'No GSTIN added' }} · <a href="{{ url('/profile') }}">Edit</a></small></div>
</div>
<div class="panel fade-up" style="--d:.15s">
    <div class="panel-head"><h2>All invoices</h2><span class="small muted">Open an invoice and choose “Print / Save as PDF” to download.</span></div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Invoice</th><th>Date</th><th>Description</th><th>Paid via</th><th class="num">{{ setting('tax_label') }}</th><th class="num">Total</th><th class="num">Actions</th></tr></thead>
            <tbody>
            @forelse ($invoices as $o)
                <tr>
                    <td><strong style="color:var(--ink)">{{ $o->invoice_number }}</strong><div class="small muted">Order <a href="{{ url('/orders/'.$o->number) }}">{{ $o->number }}</a></div></td>
                    <td>{{ $o->paid_at?->format('d M Y') }}</td>
                    <td>{{ $o->item_name }}<div class="small muted">{{ $o->isTopup() ? 'Wallet recharge' : $o->cycleLabel() }}</div></td>
                    <td>{{ $o->gateway === 'wallet' ? 'Wallet' : ucfirst((string) $o->gateway) }}</td>
                    <td class="num">{{ money($o->tax, $o->currency) }}</td>
                    <td class="num"><strong style="color:var(--ink)">{{ money($o->total, $o->currency) }}</strong></td>
                    <td class="num"><div class="actions">
                        <a href="{{ url('/orders/'.$o->number.'/invoice') }}" target="_blank" class="icon-btn" title="View"><x-icon name="eye" /></a>
                        <a href="{{ url('/orders/'.$o->number.'/invoice?print=1') }}" target="_blank" class="btn btn-outline btn-sm"><x-icon name="download" /> PDF</a>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="7"><div class="app-empty"><span class="tile"><x-icon name="file" /></span><strong>No invoices yet</strong>They appear here as soon as a payment is received.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $invoices->links() }}
@endsection
