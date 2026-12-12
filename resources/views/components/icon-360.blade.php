@php $gid = 'g360-'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(5)); @endphp
{{-- "360" with an orbit arrow, in the brand gold --}}
<svg {{ $attributes->merge(['class' => 'h-6 w-auto']) }} viewBox="0 0 44 32" fill="none" aria-hidden="true">
    <defs><linearGradient id="{{ $gid }}" x1="0" y1="0" x2="44" y2="32" gradientUnits="userSpaceOnUse"><stop stop-color="#f6e5b2"/><stop offset=".5" stop-color="#d2a95c"/><stop offset="1" stop-color="#a47a33"/></linearGradient></defs>
    <text x="20" y="14" text-anchor="middle" font-family="Montserrat, sans-serif" font-size="12.5" font-weight="700" fill="url(#{{ $gid }})">360</text>
    <circle cx="35.5" cy="5" r="1.8" stroke="url(#{{ $gid }})" stroke-width="1.3"/>
    <path d="M6 12.5C3.5 14 2 15.9 2 18c0 4.7 8.5 8.5 19 8.5 3 0 5.8-.3 8.300-.9M38 12.500c2.500 1.500 4 3.400 4 5.500 0 1.900-1.400 3.700-3.800 5.100" stroke="url(#{{ $gid }})" stroke-width="1.8" stroke-linecap="round"/>
    <path d="m26 21.500 4 4-4.600 3.500" stroke="url(#{{ $gid }})" stroke-width="1.800" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
