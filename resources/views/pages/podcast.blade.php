<x-layouts.site :seo="$seo" image="/images/space/podcast.jpg">
    <x-page-hero title="The Founders Table Podcast" eyebrow="A Dubai podcast by RAG Holdings" image="/images/space/arena.jpg" :crumbs="[['Podcast', null]]">
        <p>The Founders Table is a Dubai podcast from RAG Holdings. Host Deeraj Rao and co-host Rassal Ahmed sit down with founders. They talk about how they started, what went wrong and what they would do again.</p>
        <p class="mt-4 text-base text-white/65">Every episode is recorded in the <a href="/">studio at RAG Biz HQ</a> on Sheikh Zayed Road. The studio is open to our clients.</p>
    </x-page-hero>

    <section class="py-24">
        <div class="container-site">
            <p class="eyebrow">Listen in</p>
            <h2 class="h2 mt-4">Latest Episodes</h2>
            <div class="mt-12 grid gap-7 md:grid-cols-3">
                @foreach ($episodes as $episode)
                    <article class="group flex flex-col overflow-hidden rounded-3xl border border-navy-900/10 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-navy-900/10">
                        <a href="{{ $episode->url }}" class="relative block aspect-video overflow-hidden bg-navy-950" tabindex="-1" aria-hidden="true">
                            <img src="{{ $episode->thumbnail }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105">
                            <span class="absolute inset-0 grid place-items-center bg-navy-950/30"><span class="grid size-16 place-items-center rounded-full bg-gold-400 text-navy-950 shadow-xl transition group-hover:scale-110"><x-icon name="play" class="size-6 translate-x-0.5" /></span></span>
                        </a>
                        <div class="flex flex-1 flex-col p-7">
                            <h3 class="font-display text-[1.35rem] leading-snug text-navy-900">{{ $episode->card_title }}</h3>
                            <p class="mt-3 leading-relaxed text-ink/70">{{ $episode->card_text }}</p>
                            <a href="{{ $episode->url }}" class="btn-navy mt-auto self-start !py-2.5" style="margin-top:auto" aria-label="Watch the episode: {{ $episode->card_title }}"><span class="mt-0">Watch the episode</span> <x-icon name="arrow" class="size-4" /></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative isolate overflow-hidden bg-navy-900 py-20 text-white">
        <x-section-bg image="/images/space/arena.jpg" />
        <div class="container-site flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
            <div class="max-w-2xl">
                <h2 class="display text-4xl sm:text-5xl">Watch Every Episode</h2>
                <p class="copy-dark mt-4 text-lg text-white/75">New episodes go up on the <a href="{{ setting('youtube_channel') }}" target="_blank" rel="noopener">RAG Holdings YouTube channel</a>. Subscribe there to catch the next conversation on this Dubai podcast.</p>
            </div>
            <a href="{{ setting('youtube_channel') }}" target="_blank" rel="noopener" class="btn-gold !px-8 !py-4 !text-base">Subscribe on YouTube <x-icon name="external" class="size-4" /></a>
        </div>
    </section>
</x-layouts.site>
