<x-layouts.site :title="$episode->seo_title" :description="$episode->meta_description" :image="$episode->thumbnail" type="article">
    <section class="bg-navy-900 pt-16 pb-40 text-white sm:pt-20">
        <div class="container-site max-w-5xl">
            <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-2 text-xs font-semibold tracking-wide text-white/60">
                <a href="/" class="hover:text-gold-300">Home</a><span aria-hidden="true">/</span><a href="/podcast" class="hover:text-gold-300">Podcast</a><span aria-hidden="true">/</span><span class="text-white/85">Episode {{ $episode->number }}</span>
            </nav>
            <p class="eyebrow-light">The Founders Table, Episode {{ $episode->number }}</p>
            <h1 class="display mt-4 text-3xl leading-[1.06] sm:text-5xl">{{ $episode->title }}</h1>
        </div>
    </section>

    <section class="pb-24">
        <div class="container-site max-w-5xl">
            <div class="-mt-28 aspect-video overflow-hidden rounded-3xl bg-navy-950 shadow-2xl shadow-navy-950/40">
                <iframe src="https://www.youtube-nocookie.com/embed/{{ $episode->video_id }}" title="{{ $episode->title }}" allow="accelerometer; encrypted-media; picture-in-picture" allowfullscreen class="size-full"></iframe>
            </div>

            <div class="mx-auto mt-14 max-w-3xl">
                <p class="copy text-xl leading-relaxed text-ink/80">{!! $episode->intro !!}</p>

                <h2 class="h2 mt-14">In This Episode</h2>
                <ul class="mt-7 grid gap-3">
                    @foreach ($episode->topics ?? [] as $topic)
                        <li class="flex items-start gap-4 rounded-2xl border border-navy-900/10 bg-white p-5">
                            <span class="grid size-7 shrink-0 place-items-center rounded-full bg-gold-400 text-navy-950"><x-icon name="mic" class="size-3.5" /></span>
                            <span class="font-medium text-navy-900">{{ $topic }}</span>
                        </li>
                    @endforeach
                </ul>

                <h2 class="h2 mt-14">Why Watch</h2>
                <p class="mt-5 text-lg leading-relaxed text-ink/75">{{ $episode->why_text }}</p>

                <p class="copy mt-10 rounded-2xl bg-sand p-7 text-lg leading-relaxed text-navy-900">Watch <a href="/podcast">more episodes of The Founders Table</a>, or <a href="/contact-us">book a tour</a> of the space where it is recorded.</p>
            </div>
        </div>
    </section>

    @if ($others->isNotEmpty())
        <section class="border-t border-navy-900/10 bg-white py-20">
            <div class="container-site">
                <p class="eyebrow">More episodes</p>
                <div class="mt-8 grid gap-6 md:grid-cols-2">
                    @foreach ($others as $other)
                        <a href="{{ $other->url }}" class="group flex items-center gap-5 rounded-2xl border border-navy-900/10 p-4 transition hover:border-gold-500 hover:shadow-lg">
                            <img src="{{ $other->thumbnail }}" alt="" loading="lazy" class="aspect-video w-36 rounded-xl object-cover">
                            <span class="font-display text-lg leading-snug text-navy-900">{{ $other->card_title }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
