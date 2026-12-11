@extends('layouts.admin')
@section('title', 'Enquiries')
@section('actions')<a href="{{ admin_url('export/enquiries') }}" class="btn btn-outline btn-sm"><x-icon name="download" /> Export CSV</a>@endsection
@section('content')
<div class="seg-links">
    <a href="{{ admin_url('enquiries') }}" class="{{ request('status') ? '' : 'active' }}">All</a>
    @foreach (['new', 'contacted', 'closed'] as $s)<a href="{{ admin_url('enquiries?status='.$s) }}" class="{{ request('status') === $s ? 'active' : '' }}">{{ ucfirst($s) }}</a>@endforeach
</div>
<section class="panel">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>From</th><th>Interest</th><th>Message</th><th>Received</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($enquiries as $e)
                <tr>
                    <td><strong style="color:var(--ink)">{{ $e->name }}</strong><div class="small muted">{{ $e->email }}</div></td>
                    <td>{{ $e->interest ?: '—' }}@if ($e->budget)<div class="small muted">{{ $e->budget }}</div>@endif</td>
                    <td style="max-width:340px">{{ \Illuminate\Support\Str::limit($e->message, 90) }}</td>
                    <td>{{ $e->created_at->diffForHumans() }}</td>
                    <td><span class="pill {{ ['new' => '', 'contacted' => 'pill-amber', 'closed' => 'pill-gray'][$e->status] ?? '' }}">{{ ucfirst($e->status) }}</span></td>
                    <td class="num"><a href="{{ admin_url('enquiries/'.$e->id) }}" class="icon-btn"><x-icon name="arrow-right" /></a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No enquiries yet. Messages from the contact form appear here.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
{{ $enquiries->links() }}
@endsection
