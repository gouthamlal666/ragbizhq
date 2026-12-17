@php
    // [image, title, alt text, grid span]
    $photos = [
        ['/images/space/reception.jpg', 'Reception', 'The reception desk at RAG Biz HQ', 'sm:col-span-2 lg:row-span-2'],
        ['/images/space/lounge.jpg', 'Lounge', 'A furnished lounge beside glass offices at RAG Biz HQ', ''],
        ['/images/space/corridor.jpg', 'Offices corridor', 'The illuminated RAG sign in the corridor at RAG Biz HQ', ''],
        ['/images/space/window-desks.jpg', 'Window desks', 'Window desks on the shared floor at RAG Biz HQ', ''],
        ['/images/space/booth-2.jpg', 'Window booths', 'Wooden seating booths and a window counter overlooking Sheikh Zayed Road', ''],
        ['/images/space/cafe.jpg', 'In-house café', 'The in-house café at RAG Biz HQ', ''],
        ['/images/space/phone-booth.jpg', 'Phone booths', 'Phone booths for private calls at RAG Biz HQ', ''],
        ['/images/space/library.jpg', 'Library and games corner', 'The library and games corner at RAG Biz HQ', ''],
        ['/images/space/arena.jpg', 'Community Arena', 'The Community Arena at RAG Biz HQ', ''],
    ];
    // Designer's 3D visuals, shown in their own group so they are not mistaken for photographs.
    $visuals = [
        ['/images/space/render-offices.jpg', 'Private offices', 'Design visual of glass-fronted private offices at RAG Biz HQ', ''],
        ['/images/space/render-boardroom.jpg', 'Boardroom', 'Design visual of a boardroom with a long table and orange chairs', ''],
        ['/images/space/render-lounge.jpg', 'Waiting lounge', 'Design visual of a waiting lounge with the RAG logo on the wall', ''],
    ];
    $all = array_merge($photos, $visuals);
@endphp
<x-layouts.site :seo="$seo" title="{{ $seo?->seo_title ?? 'Gallery | RAG Biz HQ, Sheikh Zayed Road, Dubai' }}" description="{{ $seo?->meta_description ?? 'Photos of RAG Biz HQ on Sheikh Zayed Road: reception, lounge, offices, window desks, café, phone booths, library and the Community Arena.' }}" image="/images/space/reception.jpg">
    <x-page-hero title="Gallery" eyebrow="RAG Biz HQ" image="/images/space/lounge.jpg" :crumbs="[['Gallery', null]]">
        Take a look around our business centre on Sheikh Zayed Road before you visit.
    </x-page-hero>

    <section class="py-24"
             x-data="{
                 open: false, i: 0,
                 photos: @js(array_map(fn ($p) => ['src' => $p[0], 'title' => $p[1], 'alt' => $p[2]], $all)),
                 show(n) { this.i = n; this.open = true; document.documentElement.style.overflow = 'hidden'; this.$nextTick(() => this.$refs.close.focus()) },
                 close() { if (!this.open) return; this.open = false; document.documentElement.style.overflow = ''; this.$refs['thumb' + this.i]?.focus() },
                 step(d) { this.i = (this.i + d + this.photos.length) % this.photos.length },
             }"
             @keydown.escape.window="close()" @keydown.arrow-right.window="open && step(1)" @keydown.arrow-left.window="open && step(-1)">
        <div class="container-site">
            <div class="grid items-end gap-8 lg:grid-cols-2">
                <div>
                    <p class="eyebrow">Inside the centre</p>
                    <h2 class="h2 mt-4">A look around RAG Biz HQ</h2>
                </div>
                <p class="copy text-lg leading-relaxed text-ink/70">These are photos of the centre as it is today. Select any photo to see it larger, or take the <a href="/360-view">360 View</a> to walk through the space.</p>
            </div>

            <ul class="mt-14 grid auto-rows-[220px] gap-4 sm:grid-cols-2 sm:auto-rows-[240px] lg:grid-cols-3 lg:auto-rows-[260px]">
                @foreach ($photos as $i => [$src, $title, $alt, $span])
                    <li class="{{ $span }}">
                        <button type="button" x-ref="thumb{{ $i }}" @click="show({{ $i }})" class="group relative block size-full cursor-pointer overflow-hidden rounded-3xl bg-navy-900 text-left" aria-label="View photo: {{ $title }}">
                            <img src="{{ $src }}" alt="{{ $alt }}" width="1280" height="853" @if ($i > 2) loading="lazy" @endif class="size-full object-cover transition duration-700 group-hover:scale-105">
                            <span class="absolute inset-0 bg-gradient-to-t from-navy-950/80 via-navy-950/10 to-transparent" aria-hidden="true"></span>
                            <span class="absolute inset-x-5 bottom-4 flex items-end justify-between gap-3 text-white">
                                <span class="font-semibold">{{ $title }}</span>
                                <span class="grid size-9 shrink-0 place-items-center rounded-full border border-white/40 bg-navy-950/30 backdrop-blur-sm transition group-hover:border-gold-300 group-hover:text-gold-300" aria-hidden="true"><x-icon name="plus" class="size-4" /></span>
                            </span>
                        </button>
                    </li>
                @endforeach
            </ul>

            <div class="mt-20">
                <p class="eyebrow">Design visuals</p>
                <h2 class="h2 mt-4">How the spaces were designed</h2>
                <p class="mt-4 max-w-2xl text-lg leading-relaxed text-ink/70">These are the designer's 3D visuals of the private offices, boardroom and waiting lounge.</p>
            </div>

            <ul class="mt-10 grid auto-rows-[200px] gap-4 sm:auto-rows-[240px] lg:grid-cols-3">
                @foreach ($visuals as $n => [$src, $title, $alt, $span])
                    @php $i = count($photos) + $n; @endphp
                    <li>
                        <button type="button" x-ref="thumb{{ $i }}" @click="show({{ $i }})" class="group relative block size-full cursor-pointer overflow-hidden rounded-3xl bg-navy-900 text-left" aria-label="View design visual: {{ $title }}">
                            <img src="{{ $src }}" alt="{{ $alt }}" width="1368" height="560" loading="lazy" class="size-full object-cover transition duration-700 group-hover:scale-105">
                            <span class="absolute inset-0 bg-gradient-to-t from-navy-950/80 via-navy-950/10 to-transparent" aria-hidden="true"></span>
                            <span class="absolute inset-x-5 bottom-4 flex items-end justify-between gap-3 text-white">
                                <span class="font-semibold">{{ $title }}</span>
                                <span class="grid size-9 shrink-0 place-items-center rounded-full border border-white/40 bg-navy-950/30 backdrop-blur-sm transition group-hover:border-gold-300 group-hover:text-gold-300" aria-hidden="true"><x-icon name="plus" class="size-4" /></span>
                            </span>
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Lightbox --}}
        <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-[80] flex flex-col bg-navy-950/95 text-white" role="dialog" aria-modal="true" aria-label="Photo viewer">
            <div class="flex items-center justify-between gap-4 px-5 py-4 sm:px-8">
                <p class="text-sm font-semibold"><span class="text-gold-300 tabular-nums" x-text="(i + 1) + ' / ' + photos.length"></span><span class="ml-3" x-text="photos[i].title"></span></p>
                <button type="button" x-ref="close" @click="close()" class="grid size-11 cursor-pointer place-items-center rounded-full border border-white/25 transition hover:border-gold-300 hover:text-gold-300" aria-label="Close photo viewer"><x-icon name="x" /></button>
            </div>
            <div class="relative flex min-h-0 flex-1 items-center justify-center px-4 pb-6 sm:px-20" @click.self="close()">
                <img :src="photos[i].src" :alt="photos[i].alt" class="max-h-full max-w-full rounded-2xl object-contain shadow-2xl shadow-black/60">
                <button type="button" @click="step(-1)" class="absolute top-1/2 left-3 grid size-11 -translate-y-1/2 cursor-pointer place-items-center rounded-full border border-white/30 bg-navy-950/50 backdrop-blur-sm transition hover:border-gold-300 hover:text-gold-300 sm:left-6" aria-label="Previous photo"><x-icon name="arrow" class="size-4 rotate-180" /></button>
                <button type="button" @click="step(1)" class="absolute top-1/2 right-3 grid size-11 -translate-y-1/2 cursor-pointer place-items-center rounded-full border border-white/30 bg-navy-950/50 backdrop-blur-sm transition hover:border-gold-300 hover:text-gold-300 sm:right-6" aria-label="Next photo"><x-icon name="arrow" class="size-4" /></button>
            </div>
        </div>
    </section>

    <x-cta-band title="See it in person" text="Book a free tour and walk through the centre with our team." image="/images/space/arena.jpg" />
</x-layouts.site>
