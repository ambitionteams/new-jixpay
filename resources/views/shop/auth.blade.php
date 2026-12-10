@extends('shop.layout')
@section('body')
<h1>{{ ucfirst($page) }}</h1><form method="post">@csrf
@if($page==='register')<label>Name<input name="name" autocomplete="name" required></label>@endif
<label>Email<input name="email" type="email" autocomplete="email" required></label><label>Password<input name="password" type="password" autocomplete="{{ $page==='register'?'new-password':'current-password' }}" required></label>
@if($page==='register')<label>Confirm password<input name="password_confirmation" type="password" required></label>@endif<button>{{ ucfirst($page) }}</button></form><p><a href="{{ $page==='register'?'/login':'/register' }}">{{ $page==='register'?'Sign in':'Create an account' }}</a></p>
@endsection
