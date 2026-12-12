<x-layouts.site :seo="$seo" image="/images/space/arena.jpg">
    <x-page-hero title="News and Events" eyebrow="RAG Biz HQ" image="/images/space/arena.jpg" :crumbs="[['News & Events', null]]">
        What's happening at RAG Biz HQ. Here you'll find <a href="/news/community-arena-dubai-30x30">Community Arena</a> sessions, RAG Club evenings, awards and updates from our business centre on Sheikh Zayed Road.
    </x-page-hero>

    <section class="py-24">
        <div class="container-site">
            <p class="eyebrow">Updates</p>
            <h2 class="h2 mt-4">Latest News</h2>
            <div class="mt-12 grid gap-8 lg:grid-cols-2">
                @foreach ($posts as $post)
                    <article class="group flex flex-col overflow-hidden rounded-3xl border border-navy-900/10 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-navy-900/10">
                        <a href="{{ $post->url }}" class="block aspect-[16/9] overflow-hidden bg-navy-950" tabindex="-1" aria-hidden="true"><img src="{{ $post->image_url }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105"></a>
                        <div class="flex flex-1 flex-col p-8">
                            <p class="text-xs font-bold tracking-[0.2em] text-gold-700 uppercase">{{ $post->published_at->format('F Y') }}</p>
                            <h3 class="display mt-3 text-[1.7rem] leading-tight text-navy-900">{{ $post->slug === 'community-arena-dubai-30x30' ? 'Our Community Arena Opened Its Doors for Dubai 30x30' : $post->title }}</h3>
                            <p class="mt-3 text-lg leading-relaxed text-ink/70">{{ $post->excerpt }}</p>
                            <a href="{{ $post->url }}" class="btn-navy mt-7 self-start" aria-label="Read more: {{ $post->title }}">Read more <x-icon name="arrow" class="size-4" /></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative isolate overflow-hidden bg-sand py-20">
        <x-section-bg image="/images/space/cafe.jpg" tone="light" />
        <div class="container-site grid items-center gap-10 lg:grid-cols-2">
            <img src="/images/space/arena.jpg" alt="Tiered seating in the Community Arena at RAG Biz HQ" loading="lazy" class="aspect-[16/10] w-full rounded-3xl object-cover">
            <div>
                <h2 class="h2">Want to Host Something Here?</h2>
                <p class="copy mt-5 text-lg leading-relaxed text-ink/75">Clients use the Community Arena for workshops, meet-ups and wellness sessions. <a href="/contact-us">Ask us what's possible on your tour</a>.</p>
            </div>
        </div>
    </section>
</x-layouts.site>
