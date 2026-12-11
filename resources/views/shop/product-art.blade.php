<svg class="product-art {{ $track['theme'] }}" role="img" aria-label="{{ $track['title'] }} workflow illustration" viewBox="0 0 300 123" fill="none">
<rect x="32" y="15" width="236" height="104" rx="8" fill="white" stroke="currentColor" stroke-opacity=".35"/><path d="M32 34h236" stroke="currentColor" opacity=".22"/><circle cx="44" cy="25" r="2" fill="currentColor"/><circle cx="51" cy="25" r="2" fill="currentColor" opacity=".5"/>
@if($slug==='seo')
<path d="M54 100h185M54 77h185M54 55h185" stroke="currentColor" opacity=".12"/><path d="m56 95 32-11 28 5 33-26 27 7 54-27" stroke="currentColor" stroke-width="5" stroke-linecap="round"/><circle cx="230" cy="43" r="5" fill="currentColor"/>
@elseif($slug==='wordpress')
<rect x="46" y="45" width="55" height="62" rx="4" fill="currentColor" opacity=".16"/><rect x="113" y="45" width="130" height="28" rx="4" fill="currentColor" opacity=".7"/><path d="M114 85h111M114 94h85M114 103h99" stroke="currentColor" stroke-width="3" opacity=".4"/>
@elseif($slug==='crm')
@foreach([49,119,189] as $col)<rect x="{{ $col }}" y="46" width="59" height="58" rx="4" fill="currentColor" opacity=".13"/><rect x="{{ $col+6 }}" y="53" width="44" height="11" rx="3" fill="currentColor" opacity=".6"/><rect x="{{ $col+6 }}" y="70" width="38" height="8" rx="3" fill="currentColor" opacity=".3"/>@endforeach
@else
@foreach([49,72,95] as $row)<circle cx="60" cy="{{ $row+3 }}" r="7" fill="currentColor" opacity=".65"/><path d="M77 {{ $row+3 }}h83" stroke="currentColor" stroke-width="4" opacity=".35"/><rect x="196" y="{{ $row-2 }}" width="44" height="10" rx="5" fill="currentColor" opacity=".2"/>@endforeach
@endif</svg>
