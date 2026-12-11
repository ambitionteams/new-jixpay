@extends('layouts.admin')
@section('title', $category->exists ? 'Edit '.$category->name : 'New category')
@section('crumb', 'Categories')
@section('content')
<form method="POST" action="{{ $category->exists ? admin_url('categories/'.$category->id) : admin_url('categories') }}" class="panel">
    @csrf @if ($category->exists) @method('PUT') @endif
    <div class="panel-body">
        <div class="form-section">
            <div><h3>Category details</h3><p>Shown in navigation, the home page and solution listings.</p></div>
            <div class="form-grid">
                <div class="field"><label for="name">Name</label><input id="name" name="name" class="input" value="{{ old('name', $category->name) }}" required></div>
                <div class="field"><label for="slug">Slug</label><input id="slug" name="slug" class="input" value="{{ old('slug', $category->slug) }}" required></div>
                <div class="field"><label for="type">Type</label><select id="type" name="type" class="input"><option value="product" @selected(old('type', $category->type) === 'product')>Software product</option><option value="service" @selected(old('type', $category->type) === 'service')>Service</option></select></div>
                <div class="field"><label for="icon">Icon</label><select id="icon" name="icon" class="input">@foreach (['target', 'users', 'code', 'search', 'globe', 'cart', 'layers', 'box', 'chart', 'shield', 'cloud', 'database', 'phone', 'pen', 'palette', 'rocket', 'briefcase', 'wallet'] as $i)<option @selected(old('icon', $category->icon) === $i)>{{ $i }}</option>@endforeach</select></div>
                <div class="field full"><label for="tagline">Tagline</label><input id="tagline" name="tagline" class="input" value="{{ old('tagline', $category->tagline) }}"></div>
                <div class="field full"><label for="summary">Summary</label><textarea id="summary" name="summary" class="input" rows="4">{{ old('summary', $category->summary) }}</textarea></div>
                <div class="field"><label for="sort">Display order</label><input id="sort" type="number" min="0" name="sort" class="input" value="{{ old('sort', $category->sort ?? 0) }}"></div>
                <div class="field" style="align-self:end"><label class="switch-row"><div><strong>Active</strong><span>Visible on the website</span></div><input type="checkbox" class="toggle-input" name="is_active" value="1" @checked(old('is_active', $category->is_active))></label></div>
            </div>
        </div>
    </div>
    <div class="sticky-actions"><a href="{{ admin_url('categories') }}" class="btn btn-outline">Cancel</a><button class="btn btn-primary" type="submit">Save category</button></div>
</form>
@endsection
