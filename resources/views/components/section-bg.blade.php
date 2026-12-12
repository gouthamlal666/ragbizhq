@props(['image', 'tone' => 'dark'])
{{-- Photo backdrop for a section. The section itself needs: relative isolate overflow-hidden --}}
<div aria-hidden="true" class="section-bg absolute inset-0 -z-20 bg-cover bg-center {{ $tone === 'dark' ? 'opacity-45' : 'opacity-100' }}" style="background-image: url('{{ $image }}')"></div>
@if ($tone === 'dark')
    <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-br from-navy-950 via-navy-900/85 to-navy-900/60"></div>
@else
    <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-b from-white via-white/90 to-white"></div>
@endif
