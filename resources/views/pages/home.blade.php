@php
    $setup = 'https://www.ragroup.ae/services/business-setup-in-dubai/';
    $slides = [
        ['/images/space/corridor.jpg', 'The illuminated RAG sign in the corridor at RAG Biz HQ'],
        ['/images/space/lounge.jpg', 'A furnished lounge beside glass offices at RAG Biz HQ'],
        ['/images/space/arena.jpg', 'The Community Arena at RAG Biz HQ'],
    ];
    $why = [
        ['clock', '24/7 access', 'Come in early, stay late or work at the weekend. Your office keeps your hours.'],
        ['pin', 'Easy to reach', "Business Bay Metro is about nine minutes on foot, and there's parking at the building."],
        ['heart', 'Wellness at work', 'Our Community Arena has hosted yoga, mat Pilates and dance fitness sessions for Dubai 30x30.'],
        ['doc', 'Licence help in-house', 'Need a trade licence or visas too? The <a href="'.$setup.'" target="_blank" rel="noopener">business setup team at RAG Holdings</a> handles both.'],
    ];
    $steps = [
        ['Book a tour', 'Visit at a time that suits you, early or late.'],
        ['Pick your space', 'Choose a private office, Closed Flexi cabin, co-working desk or virtual office.'],
        ['Get your quote', 'We send a written quote based on your team size and how long you stay.'],
        ['Move in', 'Sign, get your access and start work.'],
    ];
    $gallery = [
        ['/images/space/reception.jpg', 'Reception desk', 'lg:col-span-2 lg:row-span-2'],
        ['/images/space/cafe.jpg', 'In-house café', ''],
        ['/images/space/window-desks.jpg', 'Window desks on the shared floor', ''],
        ['/images/space/phone-booth.jpg', 'Phone booths for private calls', ''],
        ['/images/space/library.jpg', 'Library and games corner', ''],
    ];
@endphp
<x-layouts.site :seo="$seo">
    {{-- HERO --}}
    <section class="relative isolate overflow-hidden bg-navy-950 text-white"
             x-data="{ slide: 0, total: 3, timer: null, paused: false, go(i) { this.slide = (i + this.total) % this.total }, play() { if (this.paused) return; this.timer = setInterval(() => this.go(this.slide + 1), 6500) }, stop() { clearInterval(this.timer) }, toggle() { this.paused = !this.paused; this.stop(); this.play() } }"
             x-init="paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches; play()" @mouseenter="stop()" @mouseleave="stop(); play()"
             aria-roledescription="carousel" aria-label="RAG Biz HQ highlights">
        @foreach ($slides as $i => [$src, $alt])
            <img src="{{ $src }}" alt="{{ $alt }}" class="absolute inset-0 -z-20 size-full object-cover transition-opacity duration-1000 {{ $i > 0 ? 'opacity-0' : '' }}" :class="slide === {{ $i }} ? '!opacity-100' : '!opacity-0'" @if ($i > 0) loading="lazy" @else fetchpriority="high" @endif>
        @endforeach
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-950/85 via-navy-950/45 to-transparent"></div>
        <div class="absolute inset-x-0 bottom-0 -z-10 h-28 bg-gradient-to-t from-navy-950/70 to-transparent"></div>

        <div class="container-site grid min-h-[620px] items-center py-20 lg:min-h-[720px] lg:grid-cols-[1fr_320px] lg:gap-12">
            <div class="relative max-w-3xl">
                <p class="eyebrow-light rise">Sheikh Zayed Road, Dubai</p>

                <div class="mt-6 grid">
                    <div class="col-start-1 row-start-1 transition duration-700" :class="slide === 0 ? 'opacity-100' : 'pointer-events-none translate-y-3 opacity-0'" :aria-hidden="slide !== 0">
                        <h1 class="display rise rise-2 text-4xl leading-[1.02] sm:text-6xl lg:text-[4.25rem]">Office Space for <span class="gold-text">Rent in Dubai</span></h1>
                        <p class="copy-dark rise rise-3 mt-7 max-w-xl text-lg leading-relaxed text-white/80">Private offices, <a href="/closed-flexi">Closed Flexi cabins</a> and <a href="/coworking-space">co-working desks</a> at RAG Biz HQ on Sheikh Zayed Road. 24/7 access, near Business Bay Metro.</p>
                    </div>
                    <div x-cloak class="col-start-1 row-start-1 transition duration-700" :class="slide === 1 ? 'opacity-100' : 'pointer-events-none translate-y-3 opacity-0'" :aria-hidden="slide !== 1">
                        <p class="display text-4xl leading-[1.02] sm:text-6xl lg:text-[4.25rem]">Your team's office, <span class="gold-text">ready on day one</span></p>
                        <p class="mt-7 max-w-xl text-lg leading-relaxed text-white/80">Furnished, connected and looked after by our reception team.</p>
                    </div>
                    <div x-cloak class="col-start-1 row-start-1 transition duration-700" :class="slide === 2 ? 'opacity-100' : 'pointer-events-none translate-y-3 opacity-0'" :aria-hidden="slide !== 2">
                        <p class="display text-4xl leading-[1.02] sm:text-6xl lg:text-[4.25rem]">Wellness built into <span class="gold-text">your working day</span></p>
                        <p class="mt-7 max-w-xl text-lg leading-relaxed text-white/80">Community Arena sessions, a podcast studio for clients and 24/7 access.</p>
                    </div>
                </div>

                <div class="mt-9 flex flex-wrap items-center gap-4">
                    <x-tour-button class="btn-gold !px-8 !py-4 !text-base">Book a free tour <x-icon name="arrow" class="size-4" /></x-tour-button>
                    <a href="#office-spaces" class="btn-ghost !px-7 !py-4 !text-base">See the spaces</a>
                </div>

                <div class="mt-12 flex items-center gap-3 sm:gap-4">
                    <button type="button" @click="go(slide - 1)" class="grid size-10 shrink-0 cursor-pointer sm:size-11 place-items-center rounded-full border border-white/30 bg-navy-950/30 backdrop-blur-sm transition hover:border-gold-300 hover:text-gold-300 active:scale-95" aria-label="Previous slide"><x-icon name="arrow" class="size-4 rotate-180" /></button>
                    <button type="button" @click="go(slide + 1)" class="mr-1 grid size-10 shrink-0 cursor-pointer sm:size-11 place-items-center rounded-full border border-white/30 bg-navy-950/30 backdrop-blur-sm transition hover:border-gold-300 hover:text-gold-300 active:scale-95" aria-label="Next slide"><x-icon name="arrow" class="size-4" /></button>
                    @foreach ($slides as $i => $s)
                        <button type="button" @click="go({{ $i }})" class="group flex cursor-pointer items-center gap-2 py-2" aria-label="Show slide {{ $i + 1 }}" :aria-current="slide === {{ $i }}">
                            <span class="text-xs font-bold tabular-nums transition" :class="slide === {{ $i }} ? 'text-gold-300' : 'text-white/40'">0{{ $i + 1 }}</span>
                            <span class="block h-px transition-all duration-500" :class="slide === {{ $i }} ? 'w-14 bg-gold-300' : 'w-6 bg-white/30 group-hover:bg-white/60'"></span>
                        </button>
                    @endforeach
                    <button type="button" @click="toggle()" class="ml-1 grid size-10 shrink-0 cursor-pointer place-items-center rounded-full border border-white/30 bg-navy-950/30 backdrop-blur-sm transition hover:border-gold-300 hover:text-gold-300 active:scale-95 sm:size-11" :aria-label="paused ? 'Play the slideshow' : 'Pause the slideshow'" :aria-pressed="paused">
                        <svg x-show="!paused" viewBox="0 0 24 24" fill="currentColor" class="size-4" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
                        <svg x-show="paused" x-cloak viewBox="0 0 24 24" fill="currentColor" class="ml-0.5 size-4" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.52.86l11.1-6.86a1 1 0 0 0 0-1.72L9.52 4.28A1 1 0 0 0 8 5.14Z"/></svg>
                    </button>
                </div>
            </div>

            {{-- Side rail --}}
            <aside class="rise rise-3 hidden rounded-3xl border border-white/15 bg-navy-950/60 p-7 backdrop-blur-md lg:block" aria-label="Contact">
                <p class="text-[11px] font-bold tracking-[0.25em] text-gold-400 uppercase">Talk to us</p>
                <ul class="mt-5 grid gap-5 text-sm">
                    <li><span class="block text-xs text-white/50">Landline</span><a href="{{ tel(setting('phone_landline')) }}" class="text-lg font-semibold transition hover:text-gold-300">{{ setting('phone_landline') }}</a></li>
                    <li><span class="block text-xs text-white/50">Call support</span><a href="{{ tel(setting('phone_mobile')) }}" class="text-lg font-semibold transition hover:text-gold-300">{{ setting('phone_mobile') }}</a></li>
                    <li><span class="block text-xs text-white/50">Email</span><a href="mailto:{{ setting('email') }}" class="text-lg font-semibold transition hover:text-gold-300">{{ setting('email') }}</a></li>
                </ul>
                <x-tour-button class="btn-gold mt-7 w-full">Book a free tour</x-tour-button>
            </aside>
        </div>
    </section>

    {{-- NUMBERS + RECOGNITION (one row) --}}
    <section class="relative isolate overflow-hidden bg-navy-900 text-white" aria-label="RAG Biz HQ in numbers">
        <x-section-bg image="/images/space/window-desks.jpg" />
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(50%_120%_at_0%_0%,rgba(201,162,87,0.14),transparent)]"></div>
        <div class="container-site grid items-center gap-10 py-14 lg:grid-cols-[1fr_1.1fr] lg:py-16 xl:grid-cols-[minmax(0,0.95fr)_minmax(0,1.7fr)_auto] xl:gap-10">
            <div>
                <h2 class="font-display text-3xl leading-tight xl:text-[1.9rem]">Your workspace on <span class="gold-text">Sheikh Zayed Road.</span></h2>
                <p class="mt-4 max-w-sm text-[15px] leading-relaxed text-white/70">Private offices, Closed Flexi cabins and co-working desks in one building, run by RAG Holdings.</p>
            </div>

            <dl class="grid grid-cols-2 gap-y-9 sm:grid-cols-4">
                @foreach ([['users', setting('clients_served'), 'Clients served'], ['home', setting('since_year'), 'Serving since'], ['clock', '24/7', 'Access'], ['star', setting('google_rating'), 'Google rating']] as [$icon, $big, $small])
                    @php $plus = str_ends_with($big, '+'); @endphp
                    <div class="flex flex-col border-l border-white/15 px-5 xl:px-6">
                        @if ($icon === 'star')<span class="grid size-10 place-items-center rounded-xl bg-white shadow-lg shadow-black/20"><x-icon-google class="size-5" /></span>@else<span class="grid size-10 place-items-center rounded-xl border border-gold-400/30 bg-gold-400/10 text-gold-300"><x-icon :name="$icon" class="size-5" /></span>@endif
                        <dd class="mt-5 text-3xl font-medium tracking-tight whitespace-nowrap xl:text-[2.1rem]"><span @if (in_array($icon, ['users', 'star'])) data-countup @endif>{{ $plus ? substr($big, 0, -1) : $big }}</span>@if ($plus)<span class="font-light text-gold-300">+</span>@endif</dd>
                        <dt class="mt-2.5 text-[11px] font-bold tracking-[0.14em] uppercase">{{ $small }}</dt>
                    </div>
                @endforeach
            </dl>

            <div class="flex items-center gap-4 lg:col-span-2 xl:col-span-1 xl:border-l xl:border-white/15 xl:pl-8" role="group" aria-label="Recognition">
                <div class="grid h-32 w-[5.5rem] place-items-center rounded-2xl bg-white p-2.5 shadow-xl shadow-black/30">
                    <img src="/images/badges/gptw-certified.webp" alt="Great Place To Work Certified, June 2026 to June 2027, UAE" width="400" height="683" class="size-full object-contain">
                </div>
                <div class="grid size-32 place-items-center rounded-2xl bg-white p-2.5 shadow-xl shadow-black/30">
                    <img src="/images/badges/best-workplaces-me-2026.jpg" alt="Best Workplaces in the Middle East 2026, Great Place To Work" width="600" height="600" class="size-full object-contain">
                </div>
            </div>
        </div>
    </section>

    {{-- OFFICE SPACES --}}
    <section id="office-spaces" class="py-24">
        <div class="container-site">
            <div class="grid items-end gap-8 lg:grid-cols-2">
                <div>
                    <p class="eyebrow">Office Spaces</p>
                    <h2 class="h2 mt-4">Office Space at RAG Biz HQ</h2>
                    <p class="mt-3 font-display text-2xl gold-text-deep">Pick the space that fits your team today.</p>
                </div>
                <p class="text-lg leading-relaxed text-ink/70">Every space is furnished and connected. You also get meeting rooms, a reception team and 24/7 access. When you grow, move to a bigger space in the same building.</p>
            </div>

            <div class="mt-14 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($offices as $slug => $office)
                    <article class="group relative flex min-h-[460px] flex-col justify-end overflow-hidden rounded-3xl bg-navy-900 text-white">
                        <img src="{{ $office['image'] }}" alt="{{ $office['image_alt'] }}" loading="lazy" class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-950 via-navy-950/60 to-transparent"></div>
                        <span class="absolute top-6 left-6 font-display text-sm text-gold-300">0{{ $loop->iteration }}</span>
                        <div class="relative p-7">
                            <h3 class="display text-3xl">{{ $office['label'] }}</h3>
                            <p class="copy-dark mt-3 text-sm leading-relaxed text-white/80">{!! $office['card'] !!}</p>
                            <a href="/{{ $slug }}" class="mt-3 inline-flex min-h-11 items-center gap-2 text-sm font-bold text-gold-300 transition-all group-hover:gap-3.5" aria-label="Explore {{ $office['label'] }}">Explore <x-icon name="arrow" class="size-4" /></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- WHY --}}
    <section class="bg-sand py-24">
        <div class="container-site grid gap-14 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
            <div class="relative">
                <img src="/images/space/lounge.jpg" alt="Lounge seating outside the glass offices at RAG Biz HQ" loading="lazy" class="aspect-[4/5] w-full rounded-3xl object-cover">
                <img src="/images/space/cafe.jpg" alt="The in-house café at RAG Biz HQ" loading="lazy" class="absolute -right-4 -bottom-8 hidden aspect-square w-52 rounded-2xl border-8 border-sand object-cover sm:block lg:-right-10">
            </div>
            <div>
                <p class="eyebrow">Why RAG Biz HQ</p>
                <h2 class="h2 mt-4">Why Teams Choose Us</h2>
                <div class="mt-10 grid gap-x-8 gap-y-10 sm:grid-cols-2">
                    @foreach ($why as [$icon, $title, $text])
                        <div>
                            <span class="grid size-12 place-items-center rounded-2xl bg-navy-900 text-gold-300"><x-icon :name="$icon" class="size-6" /></span>
                            <h3 class="mt-5 text-lg font-bold text-navy-900">{{ $title }}</h3>
                            <p class="copy mt-2 leading-relaxed text-ink/70">{!! $text !!}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- HOW IT WORKS --}}
    <section class="relative isolate overflow-hidden py-24">
        <x-section-bg image="/images/space/lounge.jpg" tone="light" />
        <div class="container-site">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow">How it works</p>
                <h2 class="h2 mt-4">How to Get Your Office</h2>
                <p class="mt-4 text-lg text-ink/70">Four steps, and our team walks you through each one.</p>
            </div>
            <ol class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as $i => [$title, $text])
                    <li class="relative rounded-3xl border border-navy-900/10 bg-white p-8">
                        <span class="display gold-text text-6xl">0{{ $i + 1 }}</span>
                        <h3 class="mt-4 text-xl font-bold text-navy-900">{{ $title }}</h3>
                        <p class="mt-2 leading-relaxed text-ink/70">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- CORPORATE VIDEO: centred. The player loads only when someone presses play. --}}
    <section id="corporate-video" class="relative isolate overflow-hidden bg-navy-950 py-14 text-center text-white lg:py-16" x-data="{ play: false }" aria-label="RAG corporate video">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(50%_60%_at_50%_0%,rgba(201,162,87,0.16),transparent_70%)]" aria-hidden="true"></div>

        <div class="container-site">
            <p class="eyebrow-light justify-center">Corporate video</p>
            <h2 class="display mt-3 text-3xl leading-[1.05] sm:text-4xl lg:text-5xl">Building Tomorrow <span class="gold-text">Together</span></h2>
            <p class="mx-auto mt-3 max-w-xl leading-relaxed text-white/70">Watch the RAG Holdings corporate video to see who we are and how we work.</p>

            <div class="relative mx-auto mt-8 aspect-video w-full overflow-hidden rounded-2xl bg-black shadow-2xl ring-1 shadow-black/50 ring-gold-400/40 sm:rounded-3xl" style="max-width: min(60rem, calc(58vh * 16 / 9))">
                <button type="button" x-show="!play" @click="play = true" class="group absolute inset-0 block size-full cursor-pointer" aria-label="Play the RAG corporate video">
                    <img src="https://i.ytimg.com/vi/BVARHh4HPbA/maxresdefault.jpg" alt="RAG corporate video: Building Tomorrow Together" width="1280" height="720" loading="lazy" class="size-full object-cover transition duration-[1400ms] ease-out group-hover:scale-[1.03]">
                    <span class="absolute inset-0 bg-[radial-gradient(120%_90%_at_50%_40%,transparent_45%,rgba(0,10,24,0.55))]" aria-hidden="true"></span>
                    <span class="absolute inset-0 grid place-items-center">
                        <span class="play-pulse relative grid size-14 place-items-center rounded-full text-navy-950 shadow-2xl shadow-black/50 transition duration-300 group-hover:scale-110 sm:size-20" style="background-image: var(--gold-sheen)">
                            <svg viewBox="0 0 24 24" fill="currentColor" class="ml-0.5 size-6 sm:ml-1 sm:size-8" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.52.86l11.1-6.86a1 1 0 0 0 0-1.72L9.52 4.28A1 1 0 0 0 8 5.14Z"/></svg>
                        </span>
                    </span>
                </button>
                <template x-if="play">
                    <iframe src="https://www.youtube-nocookie.com/embed/BVARHh4HPbA?autoplay=1&rel=0" title="RAG Corporate Video: Building Tomorrow Together" allow="accelerometer; autoplay; encrypted-media; picture-in-picture" allowfullscreen class="absolute inset-0 size-full"></iframe>
                </template>
            </div>

            <a href="https://www.youtube.com/watch?v=BVARHh4HPbA" target="_blank" rel="noopener" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-gold-300 transition hover:text-white">Watch on YouTube <x-icon name="external" class="size-3.5" /></a>
        </div>
    </section>

    {{-- TYPES OF BUSINESS SETUP (prices come from Admin > Settings; an empty price hides that line) --}}
    @php
        $setupTypes = [
            ['Mainland', 'mainland', setting('setup_price_mainland'), ['100% Business Ownership', 'Investor Visa Options', 'Corporate Banking Assistance', 'No Corporate Taxes', 'Flexible Office Locations', 'Flexibility to Trade Anywhere', 'Free Consultation']],
            ['Offshore', 'offshore', setting('setup_price_offshore'), ['100% Business Ownership', 'Corporate Banking Assistance', 'No Corporate Taxes', 'Robust Legal Framework', 'Visa Assistance', 'Free Consultation']],
            ['Free Zone', 'free-zone', setting('setup_price_free_zone'), ['IFZA, Creative City Fujairah', 'Meydan, Ajman Free Zone', 'RAKEZ, Sharjah Media City', 'Hamriyah, JAFZA', '100% Ownership', 'Visa Assistance', 'Free Consultation']],
        ];
    @endphp
    <section id="business-setup" class="bg-white py-24">
        <div class="container-site">
            <div class="mx-auto max-w-3xl text-center">
                <p class="eyebrow justify-center">Business setup</p>
                <h2 class="h2 mt-4">Type of <span class="gold-text-deep">Business Setup in Dubai</span></h2>
                <p class="mt-5 text-lg leading-relaxed text-ink/70">Before you dive into setting up, you need to understand which type of business setup you really need.</p>
            </div>
            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($setupTypes as [$name, $slug, $price, $points])
                    <div x-data="{ open: false }" @click="open = !open" @mouseenter="open = true" @mouseleave="open = false" @focusin="open = true" @focusout="open = false"
                         class="setup-card relative isolate h-[32rem] cursor-pointer sm:h-[34rem] sm:max-lg:last:col-span-2 sm:max-lg:last:mx-auto sm:max-lg:last:w-[calc(50%-0.75rem)] overflow-hidden rounded-[1.75rem] rounded-tl-[6rem] bg-navy-900 text-white shadow-xl shadow-navy-900/15" :class="open && 'is-open'">
                        <img src="/images/setup/{{ $slug }}.jpg" alt="{{ $name }} business setup in Dubai" loading="lazy" class="setup-card-photo absolute inset-0 -z-20 size-full object-cover">
                        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-navy-950/80 via-navy-900/35 to-navy-900/25"></div>
                        <div class="setup-card-front absolute inset-0 grid place-items-center p-8 text-center">
                            <div>
                                <h3 class="text-3xl font-extrabold tracking-tight uppercase">{{ $name }}</h3>
                                <span class="mx-auto mt-4 block h-0.5 w-12 bg-gold-400"></span>
                                <p class="mt-4 text-xs font-bold tracking-[0.2em] text-white/75 uppercase lg:hidden">Tap for details</p>
                            </div>
                        </div>
                        <div class="setup-card-back absolute inset-0 flex flex-col items-center justify-center overflow-y-auto bg-navy-900 px-6 py-8 text-center sm:px-8">
                            <h3 class="text-2xl font-extrabold tracking-tight uppercase">{{ $name }}</h3>
                            @if (filled($price))
                                <p class="mt-5 text-sm text-white/70">Starting from just</p>
                                <p class="gold-text mt-1 text-4xl font-extrabold tracking-tight">{{ $price }}</p>
                            @endif
                            <ul class="mt-6 space-y-2 text-left text-[15px] text-white/85">
                                @foreach ($points as $point)
                                    <li class="flex gap-2.5"><x-feature-icon :text="$point" class="mt-0.5 size-[1.1rem] shrink-0 text-gold-400" />{{ $point }}</li>
                                @endforeach
                            </ul>
                            <button type="button" @click.stop="$dispatch('open-tour', { source: 'setup', title: 'Let’s take the first step?', interest: '{{ $name }} setup' })" class="btn btn-gold mt-8 cursor-pointer">Avail now <x-icon name="arrow" class="size-4" /></button>
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="mt-8 text-center text-sm text-ink/60">Business setup is handled by <a href="{{ $setup }}" target="_blank" rel="noopener" class="font-semibold text-navy-900 underline decoration-gold-400 underline-offset-4">RAG Holdings</a>.</p>
        </div>
    </section>

    {{-- COST CALCULATOR --}}
    <section id="cost-calculator" class="grain relative isolate overflow-hidden bg-navy-900 py-24 text-white">
        <x-section-bg image="/images/space/corridor.jpg" />
        <div class="absolute -top-40 -right-40 -z-10 size-[520px] rounded-full bg-gold-500/15 blur-3xl"></div>
        <div class="container-site relative z-10 grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:items-center">
            <div>
                <p class="eyebrow-light">Cost Calculator</p>
                <p class="display mt-4 text-4xl leading-[1.08] sm:text-5xl">Need a trade licence with your office? Get a cost estimate below.</p>
                <p class="mt-5 text-white/70">Answer six short questions. The business setup team at RAG Holdings will send you an estimate.</p>
            </div>
            <livewire:cost-calculator />
        </div>
    </section>

    {{-- NOT SURE --}}
    <section class="py-24">
        <div class="container-site">
            <div class="grid items-center gap-10 rounded-[2rem] border border-gold-400/40 bg-white p-9 sm:p-14 lg:grid-cols-[1fr_auto]">
                <div class="max-w-2xl">
                    <h2 class="h2">Not Sure Which Space Fits?</h2>
                    <p class="mt-4 text-lg leading-relaxed text-ink/70">Tell us how many people need a desk and the hours you keep. We'll show you a few options on your tour, then send a written quote.</p>
                </div>
                <x-tour-button source="quote" title="Get a quote" class="btn-navy !px-9 !py-4 !text-base">Get a quote <x-icon name="arrow" class="size-4" /></x-tour-button>
            </div>
        </div>
    </section>

    {{-- ABOUT --}}
    <section class="bg-white py-24">
        <div class="container-site grid gap-14 lg:grid-cols-2 lg:items-center">
            <div>
                <p class="eyebrow">About us</p>
                <h2 class="h2 mt-4">RAG Biz HQ</h2>
                <p class="mt-6 text-lg leading-relaxed text-ink/75">We are a business centre on Sheikh Zayed Road, run by RAG Holdings. RAG has served 9,500+ clients since 2013, across business setup and workspaces. If you are looking for office space for rent in Dubai with real support behind it, start here. We are also moving towards becoming one of Dubai's first longevity-inspired business centres.</p>
                <a href="/about-us" class="btn-navy mt-8">More about us <x-icon name="arrow" class="size-4" /></a>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <img src="/images/space/reception.jpg" alt="The reception desk at RAG Biz HQ" loading="lazy" class="col-span-2 aspect-[16/9] w-full rounded-3xl object-cover">
                <img src="/images/space/arena.jpg" alt="Community Arena seating" loading="lazy" class="aspect-[4/3] w-full rounded-3xl object-cover">
                <img src="/images/space/library.jpg" alt="Library corner with a pool table" loading="lazy" class="aspect-[4/3] w-full rounded-3xl object-cover">
            </div>
        </div>
    </section>

    {{-- CLIENTS --}}
    <section class="border-y border-navy-900/10 bg-white py-16">
        <div class="container-site text-center">
            <p class="eyebrow">Our clients</p>
            <h2 class="h2 mt-4">Companies That Work With RAG</h2>
        </div>
        <div class="mt-10 overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_12%,black_88%,transparent)]">
            <div class="marquee flex w-max items-center gap-16 pr-16">
                @foreach ([1, 2] as $pass)
                    @foreach (range(1, 8) as $n)
                        <img src="/images/clients/{{ $n }}.jpg" alt="{{ $pass === 1 ? 'Client logo' : '' }}" @if ($pass === 2) aria-hidden="true" @endif loading="lazy" class="h-16 w-auto object-contain opacity-80 grayscale transition hover:opacity-100 hover:grayscale-0">
                    @endforeach
                @endforeach
            </div>
        </div>
    </section>

    {{-- REVIEWS --}}
    @if ($testimonials->isNotEmpty())
        <section class="py-24">
            <div class="container-site">
                <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
                    <div>
                        <p class="eyebrow">What clients say</p>
                        <h2 class="h2 mt-4">What Our Clients Say</h2>
                    </div>
                    <a href="{{ setting('google_reviews_url') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-3 rounded-full border border-navy-900/15 bg-white px-5 py-3 text-sm font-semibold text-navy-900 transition hover:border-gold-500">
                        <x-icon-google class="size-5 shrink-0" />
                        <span class="flex text-gold-500">@foreach (range(1, 5) as $s)<svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9z"/></svg>@endforeach</span>
                        {{ setting('google_rating') }} on Google. Read the reviews.
                    </a>
                </div>
                <div class="mt-12 grid gap-6 lg:grid-cols-3">
                    @foreach ($testimonials as $t)
                        <figure class="flex flex-col rounded-3xl bg-navy-900 p-9 text-white">
                            <span class="font-display text-7xl leading-none text-gold-400" aria-hidden="true">&ldquo;</span>
                            <blockquote class="-mt-4 font-display text-[1.35rem] leading-snug">{{ $t->quote }}</blockquote>
                            <figcaption class="mt-auto flex items-center gap-3 pt-8">
                                <span class="grid size-10 place-items-center rounded-full bg-gold-400 text-sm font-bold text-navy-950">{{ Str::substr($t->name, 0, 1) }}</span>
                                <span><span class="block text-sm font-bold">{{ $t->name }}</span><span class="block text-xs text-white/50">{{ $t->source }}</span></span>
                                @if (Str::contains($t->source, 'Google', true))<span class="ml-auto grid size-9 shrink-0 place-items-center rounded-full bg-white" title="Google review"><x-icon-google class="size-[18px]" /></span>@endif
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- LEADERS: shown once marketing supplies current clips (Admin > Settings) --}}
    @if ($leaderVideos)
        <section class="bg-sand py-24">
            <div class="container-site">
                <h2 class="h2 text-center">RAG Through the Eyes of Leaders</h2>
                <div class="mt-12 grid gap-6 {{ count($leaderVideos) > 1 ? 'lg:grid-cols-2' : 'mx-auto max-w-4xl' }}">
                    @foreach ($leaderVideos as $id)
                        <div class="aspect-video overflow-hidden rounded-3xl bg-navy-950">
                            <iframe src="https://www.youtube-nocookie.com/embed/{{ $id }}" title="RAG through the eyes of leaders" loading="lazy" allow="accelerometer; encrypted-media; picture-in-picture" allowfullscreen class="size-full"></iframe>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- GALLERY --}}
    <section id="gallery" class="relative isolate overflow-hidden bg-navy-950 py-24 text-white">
        <x-section-bg image="/images/space/arena.jpg" />
        <div class="container-site">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="eyebrow-light">Gallery</p>
                    <h2 class="display mt-4 text-4xl sm:text-5xl">Take a Look Inside</h2>
                </div>
                <a href="/gallery" class="btn-ghost">View the full gallery <x-icon name="arrow" class="size-4" /></a>
            </div>
            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:auto-rows-[230px] lg:grid-cols-4">
                @foreach ($gallery as [$src, $alt, $span])
                    <a href="/gallery" class="group relative block overflow-hidden rounded-3xl {{ $span }}" aria-label="{{ $alt }}: open the gallery">
                        <img src="{{ $src }}" alt="{{ $alt }} at RAG Biz HQ" loading="lazy" class="size-full object-cover transition duration-700 group-hover:scale-105">
                        <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-navy-950/90 to-transparent p-5 pt-12 text-sm font-semibold">{{ $alt }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FAQS --}}
    <section class="py-24">
        <div class="container-site grid gap-12 lg:grid-cols-[0.7fr_1.3fr]">
            <div>
                <p class="eyebrow">Good to know</p>
                <h2 class="h2 mt-4">FAQs</h2>
                <p class="mt-4 text-ink/70">Still have a question? Call {{ setting('phone_landline') }} or <a href="/contact-us" class="link">send us a message</a>.</p>
            </div>
            <x-faq :faqs="$faqs" />
        </div>
    </section>

    {{-- GROUP --}}
    <section class="relative isolate overflow-hidden bg-sand py-24">
        <x-section-bg image="/images/space/reception.jpg" tone="light" />
        <div class="container-site grid gap-12 lg:grid-cols-2 lg:items-center">
            <div>
                <p class="eyebrow">Our companies</p>
                <h2 class="h2 mt-4">Part of RAG Holdings</h2>
                <p class="copy mt-6 text-lg leading-relaxed text-ink/75">We are one of three RAG business centres in Dubai. The others are <a href="https://www.ragroup.ae/rag-tower/" target="_blank" rel="noopener">RAG Tower</a> in Al Barsha and <a href="https://www.ragroup.ae/rag-global-business-hub/" target="_blank" rel="noopener">RAG Global Business Hub</a> in Al Qusais. RAG Holdings also runs business setup, PRO services and market research.</p>
            </div>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                @foreach (range(1, 5) as $n)
                    <div class="grid h-28 place-items-center rounded-2xl bg-white p-5"><img src="/images/group/logo{{ $n }}.png" alt="RAG group company logo" width="320" height="93" loading="lazy" class="max-h-full w-auto object-contain"></div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- BLOG --}}
    @if ($posts->isNotEmpty())
        <section class="py-24">
            <div class="container-site">
                <div class="flex items-end justify-between gap-6">
                    <div>
                        <p class="eyebrow">Latest from our blog</p>
                        <h2 class="h2 mt-4">From Our Blog</h2>
                    </div>
                    <a href="/blog" class="btn-outline hidden sm:inline-flex">All articles <x-icon name="arrow" class="size-4" /></a>
                </div>
                <div class="mt-12 grid gap-7 md:grid-cols-3">
                    @foreach ($posts as $post)<x-post-card :post="$post" />@endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-band title="Book a Free Tour" text="See the offices in person and get a written quote for your team." />
</x-layouts.site>
