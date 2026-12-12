@props(['title', 'text' => null, 'button' => 'Book a free tour', 'source' => 'tour', 'image' => '/images/space/corridor.jpg'])
<!--cta-band--><section class="relative isolate overflow-hidden bg-navy-900 text-white">
    <img src="{{ $image }}" alt="" class="absolute inset-0 -z-20 size-full object-cover opacity-70" loading="lazy">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-950/90 via-navy-950/55 to-navy-950/15"></div>
    <div class="container-site flex flex-col items-start justify-between gap-8 py-20 lg:flex-row lg:items-center">
        <div class="max-w-2xl">
            <h2 class="display text-4xl leading-[1.05] sm:text-5xl">{{ $title }}</h2>
            @if ($text)<p class="mt-4 text-lg text-white/75">{{ $text }}</p>@endif
        </div>
        <div class="flex flex-wrap gap-3">
            <x-tour-button :source="$source" :title="$button" class="btn-gold !px-8 !py-4 !text-base">{{ $button }} <x-icon name="arrow" class="size-4" /></x-tour-button>
            <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="btn-ghost !px-7 !py-4 !text-base"><x-icon name="whatsapp" class="size-5" /> WhatsApp</a>
        </div>
    </div>
</section>
