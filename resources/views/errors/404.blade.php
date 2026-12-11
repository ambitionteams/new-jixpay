@extends('layouts.site')
@section('title', 'Page not found')
@section('noindex', '1')
@section('content')
<section class="hero" style="min-height:60vh;display:grid;place-items:center">
    <div class="container center">
        <span class="eyebrow"><span class="dot"></span> Error 404</span>
        <h1>Page not found</h1>
        <p class="lead" style="margin-inline:auto;max-width:520px">The page you are looking for doesn’t exist or has moved.</p>
        <div class="hero-actions" style="justify-content:center"><a href="{{ url('/') }}" class="btn btn-primary">Back to home</a><a href="{{ url('/contact') }}" class="btn btn-outline">Contact support</a></div>
    </div>
</section>
@endsection
