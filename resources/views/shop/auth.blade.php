@extends('shop.layout')
@section('title',ucfirst($page))
@section('body')
<h1>{{ ucfirst($page) }}</h1>
<form method="post" class="auth-form">
    @csrf
    @if($page==='register')
        <label>Name<input name="name" value="{{ old('name') }}" autocomplete="name" required></label>
    @endif
    <label>Email<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></label>
    <label>Password<input name="password" type="password" autocomplete="{{ $page==='register'?'new-password':'current-password' }}" @if($page==='register') minlength="12" aria-describedby="password-help" @endif required></label>
    @if($page==='register')
        <small id="password-help">Use at least 12 characters.</small>
        <label>Confirm password<input name="password_confirmation" type="password" autocomplete="new-password" required></label>
    @endif
    <button>{{ ucfirst($page) }}</button>
</form>
<p><a href="{{ $page==='register'?'/login':'/register' }}">{{ $page==='register'?'Sign in':'Create an account' }}</a></p>
@endsection
