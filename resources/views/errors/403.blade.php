@extends('layouts.site')
@section('title', 'Access denied')
@section('noindex', '1')
@section('content')
<section class="hero" style="min-height:60vh;display:grid;place-items:center">
    <div class="container center">
        <span class="eyebrow"><span class="dot"></span> Error 403</span>
        <h1>Access denied</h1>
        <p class="lead" style="margin-inline:auto;max-width:520px">You don’t have permission to view this page.</p>
        <div class="hero-actions" style="justify-content:center"><a href="{{ url('/') }}" class="btn btn-primary">Back to home</a><a href="{{ url('/contact') }}" class="btn btn-outline">Contact support</a></div>
    </div>
</section>
@endsection
