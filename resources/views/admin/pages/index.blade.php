@extends('layouts.admin')
@section('title', 'Policies & Pages')
@section('crumb', 'Website')
@section('content')
<div class="alert alert-info mb-0"><x-icon name="info" /> <span>Placeholders like <span class="code">{legal_name}</span>, <span class="code">{email}</span>, <span class="code">{phone}</span>, <span class="code">{address}</span> and <span class="code">{jurisdiction}</span> are filled automatically from Settings. Have the final text reviewed by a legal professional.</span></div>
<section class="panel">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Page</th><th>URL</th><th>Last updated</th><th class="num">Actions</th></tr></thead>
            <tbody>
            @foreach ($pages as $p)
                <tr>
                    <td><strong style="color:var(--ink)">{{ $p->title }}</strong><div class="small muted">{{ $p->summary }}</div></td>
                    <td><span class="code">/{{ $p->slug }}</span></td>
                    <td>{{ $p->updated_at?->format('d M Y') }}</td>
                    <td class="num"><span class="actions"><a href="{{ url('/'.$p->slug) }}" target="_blank" class="icon-btn" title="View"><x-icon name="eye" /></a><a href="{{ admin_url('pages/'.$p->id.'/edit') }}" class="icon-btn" title="Edit"><x-icon name="edit" /></a></span></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
