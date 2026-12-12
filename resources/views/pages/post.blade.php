@php
    $isNews = $post->type === 'news';
    $author = array_filter((array) $post->author, fn ($v) => ! is_array($v) && trim((string) $v) !== '');
    $links = array_filter((array) ($post->author['links'] ?? []));
    $faqs = collect($post->faq_list)->map(fn ($f) => (object) ['question' => $f['q'], 'answer' => $f['a']]);
    $customSchema = json_decode((string) $post->seoValue('schema', ''), true);
    $imageAlt = $post->image_alt ?: $post->title;
@endphp
<x-layouts.site :title="$post->seo_title ?: $post->title.' | RAG Biz HQ'" :description="$post->meta_description ?: $post->excerpt" :image="$post->image_url" type="article" :meta="$post->headMeta()">
    @push('head')
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => $isNews ? 'NewsArticle' : 'BlogPosting',
            'headline' => $post->title,
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'image' => url($post->image_url),
            'publisher' => ['@type' => 'Organization', 'name' => 'RAG Biz HQ'],
        ] + (($author['name'] ?? null) ? ['author' => array_filter(['@type' => 'Person', 'name' => $author['name'], 'jobTitle' => $author['role'] ?? null, 'description' => $author['bio'] ?? null, 'image' => ($author['photo'] ?? null) ? url($author['photo']) : null, 'sameAs' => array_values(array_diff_key($links, ['email' => 1])) ?: null])] : []), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @if (is_array($customSchema))<script type="application/ld+json">{!! json_encode($customSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>@endif
    @endpush

    <article>
        <header class="relative isolate overflow-hidden bg-navy-900 pt-16 text-white sm:pt-20 {{ $post->video_id || $post->image ? 'pb-40' : 'pb-16' }}">
            @if ($post->banner_image)
                <img src="{{ $post->banner_image }}" alt="{{ $post->banner_alt }}" class="absolute inset-0 -z-20 size-full object-cover">
                <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-950/90 via-navy-950/70 to-navy-950/40" aria-hidden="true"></div>
            @endif
            <div class="container-site max-w-4xl">
                <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-2 text-xs font-semibold tracking-wide text-white/60">
                    <a href="/" class="hover:text-gold-300">Home</a><span aria-hidden="true">/</span>
                    <a href="{{ $isNews ? '/news-events' : '/blog' }}" class="hover:text-gold-300">{{ $isNews ? 'News & Events' : 'Blog' }}</a>
                </nav>
                <p class="eyebrow-light"><time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format($post->published_at->year < 2026 && $isNews ? 'F Y' : 'j F Y') }}</time>@unless ($isNews)<span class="text-white/50">&middot; {{ $post->reading_minutes }} min read</span>@endunless</p>
                <h1 class="display mt-4 text-2xl leading-[1.1] sm:text-4xl lg:text-[2.75rem]">{{ $post->title }}</h1>
                @if ($author['name'] ?? null)
                    <p class="mt-5 flex items-center gap-3 text-sm text-white/85">
                        @if ($author['photo'] ?? null)<img src="{{ $author['photo'] }}" alt="" class="size-10 rounded-full object-cover ring-2 ring-white/20">@endif
                        <span>By <strong class="font-semibold text-white">{{ $author['name'] }}</strong>@if ($author['role'] ?? null)<span class="text-white/60"> &middot; {{ $author['role'] }}</span>@endif</span>
                    </p>
                @endif
            </div>
        </header>

        <div class="container-site max-w-4xl pb-24">
            @if ($post->video_id)
                <div class="relative -mt-28 aspect-video overflow-hidden rounded-3xl bg-navy-950 shadow-2xl shadow-navy-950/40">
                    <iframe src="https://www.youtube-nocookie.com/embed/{{ $post->video_id }}" title="{{ $post->title }}" allow="accelerometer; encrypted-media; picture-in-picture" allowfullscreen class="size-full"></iframe>
                </div>
            @elseif ($post->image)
                <img src="{{ $post->image }}" alt="{{ $imageAlt }}" class="relative -mt-28 aspect-[16/9] w-full rounded-3xl bg-sand object-cover shadow-2xl shadow-navy-950/30">
            @endif

            <div class="prose-site mx-auto mt-12 max-w-3xl">{!! $post->body !!}</div>

            @if ($author['name'] ?? null)
                <aside class="mx-auto mt-14 flex max-w-3xl flex-col gap-5 rounded-3xl border border-navy-900/10 p-7 sm:flex-row" aria-label="About the author">
                    @if ($author['photo'] ?? null)<img src="{{ $author['photo'] }}" alt="{{ $author['name'] }}" loading="lazy" class="size-20 shrink-0 rounded-full object-cover">@endif
                    <div>
                        <p class="text-xs font-bold tracking-[0.18em] text-gold-600 uppercase">About the author</p>
                        <p class="mt-1 text-xl font-bold text-navy-900">{{ $author['name'] }}</p>
                        @if ($author['role'] ?? null)<p class="text-sm text-ink/60">{{ $author['role'] }}</p>@endif
                        @if ($author['bio'] ?? null)<p class="mt-3 leading-relaxed text-ink/75">{{ $author['bio'] }}</p>@endif
                        @if ($links)
                            <p class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm font-semibold">
                                @foreach (\App\Models\Post::SOCIAL as $key => $name)
                                    @if ($links[$key] ?? null)<a href="{{ $links[$key] }}" target="_blank" rel="noopener" class="text-navy-900 underline decoration-gold-500 underline-offset-4 hover:text-gold-600">{{ $name }}</a>@endif
                                @endforeach
                                @if ($links['email'] ?? null)<a href="mailto:{{ $links['email'] }}" class="text-navy-900 underline decoration-gold-500 underline-offset-4 hover:text-gold-600">Email</a>@endif
                            </p>
                        @endif
                    </div>
                </aside>
            @endif

            <div class="mx-auto mt-14 flex max-w-3xl flex-col items-start justify-between gap-5 rounded-3xl bg-sand p-8 sm:flex-row sm:items-center">
                <p class="font-display text-2xl text-navy-900">Looking for office space on Sheikh Zayed Road?</p>
                <x-tour-button class="btn-navy shrink-0">Book a free tour <x-icon name="arrow" class="size-4" /></x-tour-button>
            </div>
        </div>
    </article>

    @if ($faqs->isNotEmpty())
        <section class="border-t border-navy-900/10 bg-white py-20">
            <div class="container-site max-w-4xl">
                <h2 class="h2">{{ $post->faq_title ?: 'Frequently asked questions' }}</h2>
                <div class="mt-8"><x-faq :faqs="$faqs" /></div>
            </div>
        </section>
    @endif

    @if ($related->isNotEmpty())
        <section class="border-t border-navy-900/10 bg-white py-20">
            <div class="container-site">
                <p class="eyebrow">{{ $isNews ? 'More news' : 'Keep reading' }}</p>
                <div class="mt-9 grid gap-7 md:grid-cols-3">
                    @foreach ($related as $item)<x-post-card :post="$item" />@endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
