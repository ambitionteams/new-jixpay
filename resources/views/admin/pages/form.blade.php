@extends('layouts.admin')
@section('title', 'Edit '.$page->title)
@section('crumb', 'Policies & Pages')
@section('actions')<a href="{{ url('/'.$page->slug) }}" target="_blank" class="btn btn-outline btn-sm"><x-icon name="eye" /> View page</a>@endsection
@section('content')
<form method="POST" action="{{ admin_url('pages/'.$page->id) }}" class="panel">
    @csrf @method('PUT')
    <div class="panel-body" style="display:grid;gap:18px">
        <div class="form-grid">
            <div class="field"><label for="title">Title</label><input id="title" name="title" class="input" value="{{ old('title', $page->title) }}" required></div>
            <div class="field"><label for="summary">Summary</label><input id="summary" name="summary" class="input" value="{{ old('summary', $page->summary) }}"></div>
        </div>
        <div class="field"><label for="body">Content (HTML)</label><textarea id="body" name="body" class="input code-area" required>{{ old('body', $page->body) }}</textarea>
            <div class="hint">Use &lt;h2&gt; for section headings, &lt;p&gt; for paragraphs and &lt;ul&gt;&lt;li&gt; for lists. Available placeholders: {company} {legal_name} {email} {phone} {address} {gstin} {jurisdiction} {website}</div></div>
    </div>
    <div class="sticky-actions"><a href="{{ admin_url('pages') }}" class="btn btn-outline">Cancel</a><button class="btn btn-primary">Save page</button></div>
</form>
@endsection
