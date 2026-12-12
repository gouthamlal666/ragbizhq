@props(['post'])
<article class="group flex flex-col overflow-hidden rounded-2xl border border-navy-900/10 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-navy-900/10">
    <a href="{{ $post->url }}" class="block aspect-[16/10] overflow-hidden bg-sand" tabindex="-1" aria-hidden="true">
        <img src="{{ $post->image_url }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105">
    </a>
    <div class="flex flex-1 flex-col p-6">
        <p class="text-xs font-semibold tracking-wider text-gold-700 uppercase">{{ $post->published_at?->format('j F Y') }}</p>
        <h3 class="mt-2 font-display text-xl leading-snug text-navy-900"><a href="{{ $post->url }}" class="transition hover:text-gold-700">{{ $post->title }}</a></h3>
        <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-ink/65">{{ $post->excerpt }}</p>
        <a href="{{ $post->url }}" class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-bold text-navy-900 transition group-hover:gap-3 group-hover:text-gold-700" aria-label="Read more: {{ $post->title }}">Read more <x-icon name="arrow" class="size-4" /></a>
    </div>
</article>
