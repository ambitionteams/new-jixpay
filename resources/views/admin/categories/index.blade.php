@extends('layouts.admin')
@section('title', 'Categories')
@section('crumb', 'Catalogue')
@section('actions')<a href="{{ admin_url('categories/create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" /> New category</a>@endsection
@section('content')
<div class="admin-grid cols-2">
    @foreach ($categories as $c)
        <section class="panel">
            <div class="panel-body feature-row">
                <span class="tile tile-solid"><x-icon :name="$c->icon" /></span>
                <div style="flex:1">
                    <div style="display:flex;gap:.5rem;align-items:center;flex-wrap:wrap"><h3 style="margin:0">{{ $c->name }}</h3><span class="pill">{{ $c->type === 'product' ? 'Product' : 'Service' }}</span><span class="pill {{ $c->is_active ? 'pill-green' : 'pill-gray' }}">{{ $c->is_active ? 'Active' : 'Hidden' }}</span></div>
                    <p class="small muted" style="margin:.4rem 0">{{ $c->tagline }}</p>
                    <div class="small"><span class="code">{{ $c->type === 'service' ? '/services/' : '/products/' }}{{ $c->slug }}</span> · {{ $c->plans_count }} plans</div>
                </div>
                <span class="actions">
                    <a href="{{ $c->url() }}" target="_blank" class="icon-btn" title="View"><x-icon name="eye" /></a>
                    <a href="{{ admin_url('plans?category='.$c->id) }}" class="icon-btn" title="Plans"><x-icon name="tag" /></a>
                    <a href="{{ admin_url('categories/'.$c->id.'/edit') }}" class="icon-btn" title="Edit"><x-icon name="edit" /></a>
                    @if ($c->plans_count === 0)<form method="POST" action="{{ admin_url('categories/'.$c->id) }}" data-confirm="Delete this category?">@csrf @method('DELETE')<button class="icon-btn danger"><x-icon name="trash" /></button></form>@endif
                </span>
            </div>
        </section>
    @endforeach
</div>
<p class="small muted">Long-form page content (features, FAQs, steps) for the CRM, HRMS, Web Development and SEO pages lives in <span class="code">config/catalog.php</span>. New categories use a simple default layout with their plans.</p>
@endsection
