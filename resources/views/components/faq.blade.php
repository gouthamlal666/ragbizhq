@props(['faqs', 'schema' => true])
<div class="divide-y divide-navy-900/10 border-y border-navy-900/10" x-data="{ active: 0 }">
    @foreach ($faqs as $i => $faq)
        <div>
            <h3>
                <button type="button" class="flex w-full cursor-pointer items-center justify-between gap-6 py-6 text-left" @click="active = active === {{ $i }} ? null : {{ $i }}" :aria-expanded="active === {{ $i }}">
                    <span class="font-display text-xl text-navy-900 sm:text-[1.4rem]">{{ $faq->question }}</span>
                    <span class="grid size-10 shrink-0 place-items-center rounded-full border border-navy-900/15 text-navy-900 transition duration-300" :class="active === {{ $i }} && 'rotate-45 border-gold-500 bg-gold-400 text-navy-950'"><x-icon name="plus" class="size-4" /></span>
                </button>
            </h3>
            <div x-show="active === {{ $i }}" x-collapse @if ($i > 0) x-cloak @endif>
                <div class="copy max-w-3xl pb-7 leading-relaxed text-ink/75">{!! $faq->answer !!}</div>
            </div>
        </div>
    @endforeach
</div>
@if ($schema && count($faqs))
    @push('head')
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($faqs)->map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f->answer)],
            ])->values(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    @endpush
@endif
