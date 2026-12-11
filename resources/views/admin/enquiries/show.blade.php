@extends('layouts.admin')
@section('title', 'Enquiry from '.$enquiry->name)
@section('crumb', 'Enquiries')
@section('actions')<a href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Re: your enquiry — '.setting('site_name')) }}" class="btn btn-primary btn-sm"><x-icon name="mail" /> Reply by email</a>@endsection
@section('content')
<div class="admin-grid main-side">
    <section class="panel">
        <div class="panel-head"><h2>Message</h2><span class="small muted">{{ $enquiry->created_at->format('d M Y, h:i A') }}</span></div>
        <div class="panel-body"><p style="white-space:pre-line;color:var(--ink)">{{ $enquiry->message }}</p></div>
    </section>
    <div class="admin-grid" style="align-content:start">
        <section class="panel">
            <div class="panel-head"><h2>Contact</h2></div>
            <div class="panel-body">
                <dl class="dl" style="grid-template-columns:90px 1fr">
                    <dt>Name</dt><dd>{{ $enquiry->name }}</dd>
                    <dt>Email</dt><dd><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></dd>
                    <dt>Phone</dt><dd>{{ $enquiry->phone ?: '—' }}</dd>
                    <dt>Company</dt><dd>{{ $enquiry->company ?: '—' }}</dd>
                    <dt>Interest</dt><dd>{{ $enquiry->interest ?: '—' }}</dd>
                    <dt>Budget</dt><dd>{{ $enquiry->budget ?: '—' }}</dd>
                </dl>
            </div>
        </section>
        <form method="POST" action="{{ admin_url('enquiries/'.$enquiry->id) }}" class="panel">
            @csrf @method('PUT')
            <div class="panel-body" style="display:grid;gap:12px">
                <div class="field"><label for="status">Status</label><select id="status" name="status" class="input">@foreach (['new', 'contacted', 'closed'] as $s)<option value="{{ $s }}" @selected($enquiry->status === $s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
                <button class="btn btn-primary btn-block">Update status</button>
            </div>
        </form>
        <form method="POST" action="{{ admin_url('enquiries/'.$enquiry->id) }}" data-confirm="Delete this enquiry permanently?">@csrf @method('DELETE')<button class="btn btn-outline btn-block" style="color:var(--red)"><x-icon name="trash" /> Delete enquiry</button></form>
    </div>
</div>
@endsection
