@props(['name' => 'box'])
{{-- Fallback for <x-icon> tags the compile-time rewrite skips (e.g. name="{{ ... }}" or extra attributes). Paths live in App\Support\Icons. --}}
<svg {{ $attributes->merge(['class' => 'icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! \App\Support\Icons::PATHS[$name] ?? \App\Support\Icons::PATHS['box'] !!}</svg>
