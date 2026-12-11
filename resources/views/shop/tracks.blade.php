<div class="tiles">@foreach(config('offers') as $slug => $track)
<a class="tile {{ $track['theme'] }}" href="/services/{{ $slug }}">@include('shop.product-art')<h3>{{ $track['title'] }}</h3><p>{{ $track['summary'] }}</p><strong>View service ↗</strong></a>
@endforeach</div>
