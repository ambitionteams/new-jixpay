<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Order</th><th>Description</th><th>Date</th><th>Status</th><th class="num">Total</th><th class="num">Actions</th></tr></thead>
        <tbody>
        @forelse ($orders as $o)
            <tr>
                <td><a href="{{ url('/orders/'.$o->number) }}"><strong>{{ $o->number }}</strong></a>@if ($o->invoice_number)<div class="small muted">{{ $o->invoice_number }}</div>@endif</td>
                <td>{{ $o->item_name }}<div class="small muted">{{ $o->isTopup() ? 'Wallet recharge' : $o->cycleLabel() }}</div></td>
                <td>{{ $o->created_at->format('d M Y') }}</td>
                <td>@include('account._status', ['status' => $o->status])</td>
                <td class="num"><strong style="color:var(--ink)">{{ money($o->total, $o->currency) }}</strong></td>
                <td class="num"><div class="actions">
                    @if ($o->invoice_number)
                        <a href="{{ url('/orders/'.$o->number.'/invoice') }}" target="_blank" class="icon-btn" title="View invoice"><x-icon name="eye" /></a>
                        <a href="{{ url('/orders/'.$o->number.'/invoice?print=1') }}" target="_blank" class="icon-btn" title="Download PDF"><x-icon name="download" /></a>
                    @elseif (in_array($o->status, ['pending', 'failed']))
                        <a href="{{ url('/orders/'.$o->number) }}" class="btn btn-primary btn-sm">Pay now</a>
                    @else
                        <a href="{{ url('/orders/'.$o->number) }}" class="icon-btn" title="Details"><x-icon name="eye" /></a>
                    @endif
                </div></td>
            </tr>
        @empty
            <tr><td colspan="6"><div class="app-empty"><strong>No orders yet</strong>Your orders and invoices will show up here.</div></td></tr>
        @endforelse
        </tbody>
    </table>
</div>
