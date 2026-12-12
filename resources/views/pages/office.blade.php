<x-layouts.site :seo="$seo" :image="$office['image']">
    <section class="relative isolate overflow-hidden bg-navy-950 text-white">
        <img src="{{ $office['image'] }}" alt="{{ $office['image_alt'] }}" fetchpriority="high" class="absolute inset-0 -z-20 size-full object-cover">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-950/85 via-navy-950/50 to-navy-950/5"></div>
        <div class="container-site py-24 sm:py-32">
            <nav aria-label="Breadcrumb" class="mb-7 flex items-center gap-2 text-xs font-semibold tracking-wide text-white/60">
                <a href="/" class="hover:text-gold-300">Home</a><span aria-hidden="true">/</span><a href="/#office-spaces" class="hover:text-gold-300">Office Space</a><span aria-hidden="true">/</span><span class="text-white/85">{{ $office['label'] }}</span>
            </nav>
            <p class="eyebrow-light rise">{{ $office['eyebrow'] }}</p>
            <h1 class="display rise rise-2 mt-5 max-w-3xl text-4xl leading-[1.04] sm:text-5xl lg:text-6xl">{{ $office['h1'] }}</h1>
            <p class="rise rise-3 mt-7 max-w-xl text-lg leading-relaxed text-white/80">{{ $office['hero'] }}</p>
            <div class="rise rise-3 mt-9 flex flex-wrap gap-4">
                <x-tour-button :source="$office['hero_button'] === 'Talk to us' ? 'contact' : 'tour'" :title="$office['hero_button']" class="btn-gold !px-8 !py-4 !text-base">{{ $office['hero_button'] }} <x-icon name="arrow" class="size-4" /></x-tour-button>
                <a href="{{ whatsapp_url('Hello RAG Biz HQ, I would like to know more about '.$office['label'].'.') }}" target="_blank" rel="noopener" class="btn-ghost !px-7 !py-4 !text-base"><x-icon name="whatsapp" class="size-5" /> WhatsApp us</a>
            </div>
        </div>
    </section>

    {{-- Included --}}
    <section class="py-24">
        <div class="container-site grid gap-14 lg:grid-cols-2 lg:items-center">
            <div>
                <p class="eyebrow">Included</p>
                <h2 class="h2 mt-4">{{ $office['included_title'] }}</h2>
                <ul class="mt-9 grid gap-4">
                    @foreach ($office['included'] as $item)
                        <li class="flex items-start gap-4 rounded-2xl border border-navy-900/10 bg-white p-5">
                            <span class="grid size-8 shrink-0 place-items-center rounded-full bg-navy-900 text-gold-300"><x-feature-icon :text="$item" class="size-4" /></span>
                            <span class="pt-0.5 text-[1.05rem] font-medium text-navy-900">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="relative">
                <img src="{{ $office['side_image'] }}" alt="Inside RAG Biz HQ on Sheikh Zayed Road" loading="lazy" class="aspect-[4/5] w-full rounded-3xl object-cover">
                <div class="absolute -bottom-6 -left-4 rounded-2xl bg-navy-900 px-6 py-5 text-white shadow-xl sm:-left-8">
                    <p class="display gold-text text-4xl">24/7</p>
                    <p class="text-xs font-bold tracking-[0.2em] uppercase">access for clients</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Copy sections --}}
    <section class="relative isolate overflow-hidden bg-sand py-24">
        <x-section-bg image="/images/space/window-desks.jpg" tone="light" />
        <div class="container-site grid gap-20">
            @foreach ($office['sections'] as $i => [$heading, $text, $image])
                <div class="grid gap-10 lg:grid-cols-2 lg:items-center lg:gap-16">
                    <img src="{{ $image }}" alt="RAG Biz HQ interior" loading="lazy" class="aspect-[16/10] w-full rounded-3xl object-cover {{ $i % 2 ? 'lg:order-2' : '' }}">
                    <div>
                        <span class="display gold-text text-5xl">0{{ $i + 1 }}</span>
                        <h2 class="h2 mt-3">{{ $heading }}</h2>
                        <p class="copy mt-5 text-lg leading-relaxed text-ink/75">{!! $text !!}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- FAQs --}}
    <section class="py-24">
        <div class="container-site grid gap-12 lg:grid-cols-[0.7fr_1.3fr]">
            <div>
                <p class="eyebrow">Good to know</p>
                <h2 class="h2 mt-4">{{ $office['faq_title'] }}</h2>
            </div>
            <x-faq :faqs="$faqs" />
        </div>
    </section>

    {{-- Other spaces --}}
    <section class="border-t border-navy-900/10 bg-white py-20">
        <div class="container-site">
            <p class="eyebrow">Other spaces in the same building</p>
            <div class="mt-8 grid gap-5 md:grid-cols-3">
                @foreach ($others as $slug => $other)
                    <a href="/{{ $slug }}" class="group flex items-center gap-5 rounded-2xl border border-navy-900/10 p-4 transition hover:border-gold-500 hover:shadow-lg">
                        <img src="{{ $other['image'] }}" alt="" loading="lazy" class="size-20 rounded-xl object-cover">
                        <span class="flex-1"><span class="block font-display text-xl text-navy-900">{{ $other['label'] }}</span><span class="mt-1 block text-xs font-semibold text-gold-700">Explore</span></span>
                        <x-icon name="arrow" class="size-5 text-navy-900 transition group-hover:translate-x-1" />
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band :title="$office['cta_title']" :text="$office['cta_text']" :button="$office['cta_button']" :source="$office['cta_source']" :image="$office['side_image']" />
</x-layouts.site>
