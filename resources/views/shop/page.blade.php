@extends('shop.layout')
@section('title',$title)
@section('body')
<p class="kicker">Customer information</p><h1>{{ $title }}</h1>
<div class="policy-layout"><aside><nav aria-label="Policy pages">@foreach(config('policies') as $slug=>$policy)<a @if(request()->is('policies/'.$slug)) aria-current="page" @endif href="/policies/{{ $slug }}">{{ $policy[0] }}</a>@endforeach</nav></aside>
<article>@if($body)<p style="white-space:pre-line">{{ $body }}</p>@else @foreach($sections as $heading=>$copy)<section><h2>{{ $heading }}</h2><p>{{ $copy }}</p></section>@endforeach @endif<p><a href="/contact">Contact the studio →</a></p></article></div>
@endsection
