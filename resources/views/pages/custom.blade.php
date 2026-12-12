@php
    $visible = collect($sections)->filter(fn ($s) => ! $s['hidden'] || $preview)->values()->all();
    $leadsWithBanner = ($visible[0]['type'] ?? null) === 'hero';
@endphp
<x-layouts.site :seo="$page">
    @unless ($leadsWithBanner)
        {{-- Without a banner the page still needs room under the navbar and one H1. --}}
        <section class="bg-navy-900 text-white"><div class="container-site py-12"><h1 class="display text-3xl sm:text-4xl">{{ $page->label }}</h1></div></section>
    @endunless
    @include('builder.sections', ['sections' => $visible, 'preview' => $preview, 'useH1' => $leadsWithBanner])
    @if (! $visible && $preview)
        <section class="py-32 text-center"><p class="text-lg font-semibold text-navy-900">This page is empty.</p><p class="mt-2 text-ink/60">Use “+ Add” on the left to add the first section.</p></section>
    @endif
</x-layouts.site>
