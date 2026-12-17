@props(['seo' => null, 'title' => null, 'description' => null, 'image' => null, 'type' => 'website', 'meta' => []])
@php
    $metaTitle = $title ?? $seo?->seo_title ?? config('app.name');
    if (mb_strlen($metaTitle) > 65 && str_ends_with($metaTitle, ' | RAG Biz HQ')) {
        $metaTitle = mb_substr($metaTitle, 0, -13); // long post titles drop the site name instead of being cut off by Google
    }
    $metaDescription = $description ?? $seo?->meta_description;
    $metaDescription = $metaDescription ? Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($metaDescription))), 157) : $metaDescription;
    $canonical = ($meta['canonical'] ?? null) ?: ($seo?->canonical_url ?: url()->current());
    $ogTitle = ($meta['og_title'] ?? null) ?: ($seo?->og_title ?: $metaTitle);
    $ogDescription = ($meta['og_description'] ?? null) ?: ($seo?->og_description ?: $metaDescription);
    $ogImage = ($meta['og_image'] ?? null) ?: ($seo?->og_image ?: ($image ?? (setting('seo_default_og_image') ?: '/images/space/corridor.jpg')));
    $type = ($meta['og_type'] ?? null) ?: $type;
    $noindex = setting('seo_noindex_site') === '1' || ($seo && ! $seo->robots_index) || ($seo && $seo->status === 'draft');
    $builderPreview = request()->has('builder');
    $ga4 = $builderPreview ? null : setting('seo_ga4_id');
    $gtm = $builderPreview ? null : setting('seo_gtm_id');
    $offices = config('offices');
    $setupUrl = 'https://www.ragroup.ae/services/business-setup-in-dubai/';
    // Group services live on the RAG Holdings site. Links taken from its own menu.
    $servicesUrl = 'https://www.ragroup.ae/services/';
    $services = [
        'Business License' => [
            ['Mainland Licensing', 'https://www.ragroup.ae/services/mainland-licensing/'],
            ['Free zone Licensing', 'https://www.ragroup.ae/services/free-zone-licensing/'],
            ['Offshore Licensing', 'https://www.ragroup.ae/services/offshore-licensing/'],
        ],
        'Company Formation' => [
            ['Company Formation in Dubai', 'https://www.ragroup.ae/services/company-formation-in-dubai/'],
            ['Business Setup in Dubai', 'https://www.ragroup.ae/services/business-setup-in-dubai/'],
            ['Business Setup Consulting', 'https://www.ragroup.ae/services/business-setup-consulting/'],
            ['Local Sponsorship', 'https://www.ragroup.ae/services/local-sponsorship/'],
            ['PRO Services', 'https://www.ragroup.ae/services/pro-services/'],
        ],
        'Intellectual Property Services' => [
            ['Trademark Registration', 'https://www.ragroup.ae/services/trademark-registration/'],
            ['Product Registration', 'https://www.ragroup.ae/services/product-registration/'],
            ['Package Registration', 'https://www.ragroup.ae/services/package-registration/'],
            ['Market Research', 'https://www.ragroup.ae/services/market-research/'],
            ['Accounts & Book Keeping', 'https://www.ragroup.ae/services/accounts-book-keeping/'],
            ['Corporate Services', 'https://www.ragroup.ae/services/uae-corporate-services/'],
        ],
    ];
    $nav = [
        ['About RAG', '/about-us'],
        ['Gallery', '/gallery'],
        ['Podcast', '/podcast'],
        ['News & Events', '/news-events'],
        ['Blog', '/blog'],
        ['Contact', '/contact-us'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $metaTitle }}</title>
    @if ($metaDescription)<meta name="description" content="{{ $metaDescription }}">@endif
    <link rel="canonical" href="{{ $canonical }}">
    @if ($noindex)<meta name="robots" content="noindex, nofollow">@else<meta name="robots" content="{{ ($meta['robots'] ?? null) ?: 'index, follow, max-image-preview:large' }}">@endif
    @if (setting('seo_google_verification'))<meta name="google-site-verification" content="{{ setting('seo_google_verification') }}">@endif
    @if (setting('seo_bing_verification'))<meta name="msvalidate.01" content="{{ setting('seo_bing_verification') }}">@endif
    <meta property="og:site_name" content="RAG Biz HQ">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:title" content="{{ $ogTitle }}">
    @if ($ogDescription)<meta property="og:description" content="{{ $ogDescription }}">@endif
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ url($ogImage) }}">
    @if ($meta['og_image_alt'] ?? null)<meta property="og:image:alt" content="{{ $meta['og_image_alt'] }}">@endif
    @if ($meta['section'] ?? null)<meta property="article:section" content="{{ $meta['section'] }}">@endif
    @if ($meta['published'] ?? null)<meta property="article:published_time" content="{{ $meta['published'] }}">
    <meta property="article:modified_time" content="{{ $meta['modified'] }}">@endif
    <meta name="twitter:card" content="{{ ($meta['x_card'] ?? null) ?: 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ ($meta['x_title'] ?? null) ?: $ogTitle }}">
    @if (($meta['x_description'] ?? null) ?: $ogDescription)<meta name="twitter:description" content="{{ ($meta['x_description'] ?? null) ?: $ogDescription }}">@endif
    <meta name="twitter:image" content="{{ url(($meta['x_image'] ?? null) ?: $ogImage) }}">
    <meta name="theme-color" content="#071a45">
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=montserrat:300,400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => 'RAG Biz HQ',
        'url' => url('/'),
        'image' => url('/images/space/corridor.jpg'),
        'telephone' => setting('phone_landline'),
        'email' => setting('email'),
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Addiyar Building, Sheikh Zayed Road, Al Wasl', 'addressLocality' => 'Dubai', 'addressCountry' => 'AE'],
        'parentOrganization' => ['@type' => 'Organization', 'name' => 'RAG Holdings', 'url' => 'https://www.ragroup.ae/'],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    @stack('head')
    @if ($gtm)
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@json($gtm));</script>
    @endif
    @if ($ga4)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4 }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config',@json($ga4));</script>
    @endif
</head>
<body x-data="{ menu: false }" :class="menu && 'overflow-hidden'">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-full focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold">Skip to content</a>

    {{-- Contact rail --}}
    <div class="hidden bg-navy-950 text-[13px] text-white/75 lg:block">
        <div class="container-site flex h-10 items-center justify-between">
            <div class="flex items-center gap-7">
                <a href="{{ tel(setting('phone_landline')) }}" class="flex items-center gap-2 transition hover:text-gold-300"><x-icon name="phone" class="size-3.5 text-gold-400" /> Landline {{ setting('phone_landline') }}</a>
                <a href="{{ tel(setting('phone_mobile')) }}" class="flex items-center gap-2 transition hover:text-gold-300"><x-icon name="chat" class="size-3.5 text-gold-400" /> Call support {{ setting('phone_mobile') }}</a>
                <a href="mailto:{{ setting('email') }}" class="flex items-center gap-2 transition hover:text-gold-300"><x-icon name="mail" class="size-3.5 text-gold-400" /> {{ setting('email') }}</a>
            </div>
            <div class="flex items-center gap-2 text-white/60"><x-icon name="pin" class="size-3.5 text-gold-400" /> Addiyar Building, Sheikh Zayed Road, Dubai</div>
        </div>
    </div>

    <header class="site-header sticky top-0 z-50 px-3 py-2.5 text-white sm:px-5">
        <div class="glass-nav relative mx-auto flex h-[84px] w-full max-w-7xl items-center justify-between gap-4 rounded-2xl px-4 whitespace-nowrap sm:px-6 2xl:gap-6">
            <a href="/" class="flex shrink-0 items-center" aria-label="RAG Biz HQ home">
                <img src="/images/logo.png" alt="RAG Biz HQ Business Centre" width="400" height="333" class="h-16 w-auto">
            </a>

            <nav class="hidden items-center gap-4 text-[13px] font-medium xl:flex 2xl:gap-7 2xl:text-sm" aria-label="Main">
                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @keydown.escape="open = false">
                    <button type="button" @click="open = !open" :aria-expanded="open" class="flex h-[84px] cursor-pointer items-center gap-1.5 transition hover:text-gold-300 {{ request()->is(array_keys($offices)) ? 'text-gold-300' : '' }}">
                        Office Space <x-icon name="chevron" class="size-3.5 transition" ::class="open && 'rotate-180'" />
                    </button>
                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms class="absolute inset-x-0 top-full pt-3 whitespace-normal">
                        <div class="mega-panel grid grid-cols-4 gap-8 rounded-3xl p-8 2xl:gap-10 2xl:p-10">
                            @foreach ($offices as $slug => $office)
                                <a href="/{{ $slug }}" class="group block">
                                    <span class="block border-b border-white/15 pb-4 text-[13px] font-semibold tracking-[0.18em] text-gold-300">{{ $office['label'] }}</span>
                                    <span class="mt-5 block aspect-[16/10] overflow-hidden rounded-xl bg-navy-900 ring-1 ring-white/10">
                                        <img src="{{ $office['image'] }}" alt="" class="size-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                                    </span>
                                    <span class="mt-4 block text-sm leading-relaxed font-light text-white/75">{{ Str::limit(strip_tags($office['card']), 90) }}</span>
                                    <span class="mt-4 flex items-center gap-2 text-[13px] font-semibold text-white transition group-hover:text-gold-300">Explore <x-icon name="arrow" class="size-3.5 transition group-hover:translate-x-1" /></span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @keydown.escape="open = false">
                    <button type="button" @click="open = !open" :aria-expanded="open" class="flex h-[84px] cursor-pointer items-center gap-1.5 transition hover:text-gold-300">
                        Services <x-icon name="chevron" class="size-3.5 transition" ::class="open && 'rotate-180'" />
                    </button>
                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms class="absolute inset-x-0 top-full pt-3 whitespace-normal">
                        <div class="mega-panel rounded-3xl p-8 2xl:p-10">
                            <div class="grid grid-cols-3 gap-10 2xl:gap-14">
                                @foreach ($services as $group => $links)
                                    <div>
                                        <p class="border-b border-white/15 pb-4 text-[13px] font-semibold tracking-[0.18em] text-gold-300">{{ $group }}</p>
                                        <ul class="mt-2">
                                            @foreach ($links as [$label, $href])
                                                <li class="border-b border-white/10 last:border-b-0"><a href="{{ $href }}" target="_blank" rel="noopener" class="block py-3 text-[15px] font-light text-white/85 transition-all hover:pl-1.5 hover:text-gold-300">{{ $label }}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-white/15 pt-5 text-[13px]">
                                <p class="font-light text-white/60">These services are provided by RAG Holdings and open on ragroup.ae.</p>
                                <a href="{{ $servicesUrl }}" target="_blank" rel="noopener" class="flex items-center gap-1.5 font-semibold text-gold-300 transition hover:text-white">All services <x-icon name="external" class="size-3.5" /></a>
                            </div>
                        </div>
                    </div>
                </div>
                @foreach ($nav as [$label, $href])
                    <a href="{{ $href }}" class="transition hover:text-gold-300 {{ request()->is(ltrim($href, '/').'*') ? 'text-gold-300' : '' }}">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                {{-- On phones these two are round icon buttons beside the menu button; they grow labels on wider screens. --}}
                <a href="/360-view" class="inline-flex size-11 shrink-0 items-center justify-center gap-2 rounded-full border border-white/20 text-[13px] font-semibold text-white transition hover:text-gold-300 lg:size-auto lg:rounded-none lg:border-0" aria-label="360 View virtual tour"><x-icon-360 /> <span class="hidden lg:inline">360 View</span></a>
                <a href="/#cost-calculator" class="inline-flex size-11 shrink-0 items-center justify-center gap-2 rounded-full border border-gold-400/50 text-[13px] font-semibold text-gold-300 transition hover:bg-gold-400/10 md:size-auto md:rounded-[0.9rem] md:px-4 md:py-2.5" aria-label="Cost Calculator"><x-icon name="calc" class="size-5 md:size-4" /> <span class="hidden md:inline">Cost Calculator</span></a>
                <x-tour-button class="btn-gold !px-5 !py-2.5 !text-[13px] hidden sm:inline-flex">Book a free tour</x-tour-button>
                <button type="button" class="grid size-11 cursor-pointer place-items-center rounded-full border border-white/20 xl:hidden" @click="menu = true" aria-label="Open menu"><x-icon name="menu" /></button>
            </div>
        </div>
    </header>

    {{-- Mobile menu --}}
    <div x-show="menu" x-cloak class="fixed inset-0 z-[60] xl:hidden" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="absolute inset-0 bg-navy-950/70" x-show="menu" x-transition.opacity @click="menu = false"></div>
        <div class="absolute inset-y-0 right-0 flex w-[88%] max-w-sm flex-col overflow-y-auto bg-navy-900 p-6 text-white" x-show="menu" x-transition:enter="transition duration-300" x-transition:enter-start="translate-x-full" x-transition:leave="transition duration-200" x-transition:leave-end="translate-x-full">
            <div class="flex items-center justify-between">
                <img src="/images/logo.png" alt="RAG Biz HQ" width="400" height="333" class="h-12 w-auto">
                <button type="button" class="grid size-11 cursor-pointer place-items-center rounded-full border border-white/20" @click="menu = false" aria-label="Close menu"><x-icon name="x" /></button>
            </div>
            <p class="mt-8 text-[11px] font-bold tracking-[0.25em] text-gold-400 uppercase">Office Space</p>
            <div class="mt-2 grid">
                @foreach ($offices as $slug => $office)
                    <a href="/{{ $slug }}" class="border-b border-white/10 py-3 font-display text-xl">{{ $office['label'] }}</a>
                @endforeach
            </div>
            <div class="mt-6 grid gap-1 text-[15px] font-semibold">
                <div x-data="{ open: false }">
                    <button type="button" @click="open = !open" :aria-expanded="open" class="flex w-full cursor-pointer items-center justify-between py-2">Services <x-icon name="chevron" class="size-4 transition" ::class="open && 'rotate-180'" /></button>
                    <div x-show="open" x-cloak class="mb-2 grid gap-4 border-l border-white/15 pt-1 pl-4">
                        @foreach ($services as $group => $links)
                            <div>
                                <p class="text-[11px] font-bold tracking-[0.2em] text-gold-400 uppercase">{{ $group }}</p>
                                <div class="mt-1 grid text-sm font-normal text-white/80">
                                    @foreach ($links as [$label, $href])
                                        <a href="{{ $href }}" target="_blank" rel="noopener" class="py-1.5">{{ $label }}</a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                        <a href="{{ $servicesUrl }}" target="_blank" rel="noopener" class="flex items-center gap-1.5 text-sm text-gold-300">All services <x-icon name="external" class="size-3.5" /></a>
                    </div>
                </div>
                @foreach ($nav as [$label, $href])
                    <a href="{{ $href }}" class="py-2">{{ $label }}</a>
                @endforeach
            </div>
            <div class="mt-auto grid gap-3 pt-8">
                <x-tour-button class="btn-gold w-full" @click="menu = false">Book a free tour</x-tour-button>
                <a href="{{ tel(setting('phone_landline')) }}" class="btn-ghost w-full"><x-icon name="phone" class="size-4" /> {{ setting('phone_landline') }}</a>
            </div>
        </div>
    </div>

    <main id="main">
        {{ $slot }}
    </main>

    <footer class="relative isolate overflow-hidden bg-navy-950 text-white/70">
        <x-section-bg image="/images/space/corridor.jpg" />
        <div class="container-site grid gap-12 py-16 lg:grid-cols-[1.3fr_1fr_1fr_1.2fr]">
            <div>
                <img src="/images/logo.png" alt="RAG Biz HQ Business Centre" width="400" height="333" class="h-24 w-auto" loading="lazy">
                <p class="mt-6 max-w-xs text-sm leading-relaxed">A business centre on Sheikh Zayed Road, run by RAG Holdings. {{ setting('clients_served') }} clients served since {{ setting('since_year') }}.</p>
                <p class="mt-5 inline-flex items-center gap-2 rounded-full border border-gold-400/40 px-3.5 py-1.5 text-[11px] font-bold tracking-widest text-gold-300 uppercase"><x-icon name="award" class="size-3.5" /> Certified incubator</p>
            </div>
            <div>
                <p class="text-[11px] font-bold tracking-[0.25em] text-gold-400 uppercase">Office Space</p>
                <ul class="mt-5 grid gap-3 text-sm">
                    @foreach ($offices as $slug => $office)
                        <li><a href="/{{ $slug }}" class="transition hover:text-gold-300">{{ $office['label'] }}</a></li>
                    @endforeach
                    <li><a href="/#cost-calculator" class="transition hover:text-gold-300">Cost Calculator</a></li>
                    <li><a href="/360-view" class="transition hover:text-gold-300">360 View</a></li>
                </ul>
            </div>
            <div>
                <p class="text-[11px] font-bold tracking-[0.25em] text-gold-400 uppercase">Company</p>
                <ul class="mt-5 grid gap-3 text-sm">
                    <li><a href="/about-us" class="transition hover:text-gold-300">About Us</a></li>
                    <li><a href="/gallery" class="transition hover:text-gold-300">Gallery</a></li>
                    <li><a href="/podcast" class="transition hover:text-gold-300">The Founders Table Podcast</a></li>
                    <li><a href="/news-events" class="transition hover:text-gold-300">News &amp; Events</a></li>
                    <li><a href="/blog" class="transition hover:text-gold-300">Blog</a></li>
                    <li><a href="{{ $setupUrl }}" target="_blank" rel="noopener" class="transition hover:text-gold-300">Business setup at RAG Holdings</a></li>
                    <li><a href="/privacy-policy" class="transition hover:text-gold-300">Privacy Policy</a></li>
                </ul>
            </div>
            <div>
                <p class="text-[11px] font-bold tracking-[0.25em] text-gold-400 uppercase">Visit us</p>
                <ul class="mt-5 grid gap-4 text-sm">
                    <li class="flex gap-3"><x-icon name="pin" class="mt-0.5 size-4 shrink-0 text-gold-400" /> {{ setting('address') }}</li>
                    <li class="flex gap-3"><x-icon name="phone" class="mt-0.5 size-4 shrink-0 text-gold-400" /> <span><a href="{{ tel(setting('phone_landline')) }}" class="hover:text-gold-300">{{ setting('phone_landline') }}</a><br><a href="{{ tel(setting('phone_mobile')) }}" class="hover:text-gold-300">{{ setting('phone_mobile') }}</a></span></li>
                    <li class="flex gap-3"><x-icon name="mail" class="mt-0.5 size-4 shrink-0 text-gold-400" /> <a href="mailto:{{ setting('email') }}" class="hover:text-gold-300">{{ setting('email') }}</a></li>
                    <li class="flex gap-3"><x-icon name="clock" class="mt-0.5 size-4 shrink-0 text-gold-400" /> 24/7 access for clients</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="container-site flex flex-col items-center justify-between gap-3 py-6 text-xs text-white/50 sm:flex-row">
                <p>&copy; {{ date('Y') }} RAG Biz HQ Business Centre. Part of <a href="https://www.ragroup.ae/" target="_blank" rel="noopener" class="hover:text-gold-300">RAG Holdings</a>.</p>
                <p>Sheikh Zayed Road, Dubai</p>
            </div>
        </div>
    </footer>

    {{-- WhatsApp --}}
    <a href="{{ tel(setting('phone_mobile')) }}" aria-label="Call us on {{ setting('phone_mobile') }}" class="call-float group fixed right-5 bottom-[5.75rem] z-40 flex h-14 max-sm:right-3 max-sm:bottom-[4.75rem] max-sm:scale-[.86] max-sm:origin-bottom-right flex-row-reverse items-center rounded-full text-navy-900 shadow-xl shadow-black/25">
        <span class="call-float-rings" aria-hidden="true"></span>
        <span class="relative grid size-14 shrink-0 place-items-center rounded-full"><x-icon name="phone" class="call-float-icon size-6" /></span>
        <span class="relative grid grid-cols-[0fr] transition-[grid-template-columns] duration-500 ease-out group-hover:grid-cols-[1fr] group-focus-visible:grid-cols-[1fr]">
            <span class="overflow-hidden whitespace-nowrap"><span class="block pl-6 text-sm leading-tight font-bold"><span class="block text-[10px] font-bold tracking-[0.14em] uppercase opacity-70">Call us</span>{{ setting('phone_mobile') }}</span></span>
        </span>
    </a>
    <button type="button" data-back-to-top aria-label="Back to top" class="back-to-top fixed right-[1.65rem] bottom-[10.25rem] z-40 max-sm:!hidden grid size-11 cursor-pointer place-items-center rounded-full border border-white/25 bg-navy-900/85 text-white shadow-lg shadow-black/25 backdrop-blur hover:border-gold-300 hover:text-gold-300"><x-icon name="arrow" class="size-4 -rotate-90" /></button>
    <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp" class="wa-pulse fixed right-5 bottom-5 z-40 grid size-14 max-sm:right-3 max-sm:bottom-3 max-sm:size-12 place-items-center rounded-full bg-[#25D366] text-white shadow-xl shadow-black/25 transition hover:scale-105">
        <x-icon name="whatsapp" class="size-7" />
    </a>

    {{-- Lead popup: tour, quote and business setup enquiries --}}
    <div x-data="{ open: false, title: 'Book a free tour', focusFirst() { let n = 0; const t = setInterval(() => { const f = this.$el.querySelector('input:not([tabindex]), select'); if ((f && f.offsetParent) || ++n > 40) { clearInterval(t); f?.focus() } }, 50) } }"
         @open-tour.window="open = true; title = $event.detail.title || 'Book a free tour'; focusFirst()"
         @keydown.escape.window="open = false"
         x-show="open" x-cloak class="fixed inset-0 z-[70] overflow-y-auto" role="dialog" aria-modal="true" :aria-label="title">
        <div class="fixed inset-0 bg-navy-950/80 backdrop-blur-sm" x-show="open" x-transition.opacity @click="open = false"></div>
        <div class="relative mx-auto my-4 w-[94%] max-w-5xl sm:my-10" x-show="open" x-trap.inert.noscroll="open" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="opacity-0 translate-y-6 scale-[.98]">
            <div class="grid overflow-hidden rounded-[1.75rem] rounded-tl-[5rem] bg-navy-900 shadow-2xl shadow-black/50 md:grid-cols-[minmax(0,0.75fr)_minmax(0,1fr)]">
                <div class="relative hidden md:block">
                    <img src="/images/space/reception.jpg" alt="Reception desk at RAG Biz HQ" class="absolute inset-0 size-full object-cover" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-950/85 via-navy-950/10 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-8 text-white">
                        <p class="eyebrow-light">RAG Biz HQ</p>
                        <p class="mt-2 text-lg leading-snug font-bold">Sheikh Zayed Road, Dubai</p>
                        <p class="mt-1 text-sm text-white/70">{{ setting('clients_served') }} clients served since {{ setting('since_year') }}</p>
                    </div>
                </div>
                <div class="relative px-6 py-9 text-white sm:px-10 sm:py-11">
                    <button type="button" @click="open = false" class="absolute top-4 right-4 grid size-10 cursor-pointer place-items-center rounded-full border border-white/20 transition hover:rotate-90 hover:border-gold-300 hover:text-gold-300" aria-label="Close"><x-icon name="x" class="size-5" /></button>
                    <p class="pr-12 text-3xl leading-tight font-extrabold tracking-tight sm:text-4xl" x-text="title"></p>
                    <p class="mt-2 mb-7 text-sm text-white/65">Leave your details and our team will call you back.</p>
                    <livewire:enquiry-form source="tour" :modal="true" />
                </div>
            </div>
        </div>
    </div>
</body>
</html>
