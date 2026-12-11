<div class="tiles">@foreach(config('studio') as $slug => $track)
<a class="tile {{ $track['theme'] }}" href="/services/{{ $slug }}"><span class="glyph" aria-hidden="true">{{ $track['symbol'] }}</span><h3>{{ $track['title'] }}</h3><p>{{ $track['summary'] }}</p><strong>Explore track ↗</strong></a>
@endforeach</div>
