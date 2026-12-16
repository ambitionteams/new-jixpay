{{-- JixPay logo mark: blue tile, white "J" whose stem is cut along a green growth arrow. Crisp at any size. --}}
@php $uid = 'jx'.substr(md5(uniqid('', true)), 0, 6); @endphp
<svg {{ $attributes->merge(['class' => 'brand-mark']) }} viewBox="0 0 64 64" role="img" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="{{ $uid }}g" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#1670e8"/>
            <stop offset="1" stop-color="#0a5ad3"/>
        </linearGradient>
        <clipPath id="{{ $uid }}c"><path d="M0 0 H17.8 L64 48.7 V64 H0 Z"/></clipPath>
    </defs>
    <rect width="64" height="64" rx="10" fill="url(#{{ $uid }}g)"/>
    <path clip-path="url(#{{ $uid }}c)" d="M39.2 10 V41.5 C39.2 46.6 34.6 49.4 28.2 49.4 C21.6 49.4 16.2 46.6 16.2 41.2 V38.3" fill="none" stroke="#fff" stroke-width="9.8" stroke-linejoin="round"/>
    <path d="M29.7 8.7 H55.6 L51.5 31.7 Z" fill="#4cc75a"/>
</svg>
