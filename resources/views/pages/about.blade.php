@php
    $values = [
        ['Creative', "We look for a better way to solve each client's problem."],
        ['Customer Centric', 'We start with what you need, not with what we sell.'],
        ['Spirited Nature', 'We bring energy to every job, big or small.'],
        ['Dynamic', 'Rules and markets change. We change with them, quickly.'],
        ['Leadership', 'Each person on our team owns their work and makes the call.'],
        ['Result Oriented', 'We measure ourselves by what our clients get done.'],
    ];
    $team = [
        ['Rassal Ahmed', 'Founder & CEO'],
        ['Mohammed Aslam', 'Co-Founder & Managing Director'],
        ['Mohammed Rafi', 'Director, Business'],
        ['Lubna Azeem', 'Director, Operations'],
        ['Johnson A.R.', 'Chief Financial Officer'],
        ['Deeraj Rao', 'Group Marketing Head'],
    ];
@endphp
<x-layouts.site :seo="$seo">
    <x-page-hero title="About Us" eyebrow="RAG Biz HQ" image="/images/space/reception.jpg" :crumbs="[['About Us', null]]" />

    <section class="py-24">
        <div class="container-site grid gap-14 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
            <div>
                <p class="eyebrow">Who we are</p>
                <h2 class="h2 mt-4">About RAG Biz HQ</h2>
                <div class="copy mt-7 grid gap-5 text-lg leading-relaxed text-ink/75">
                    <p>RAG Biz HQ is a business centre on Sheikh Zayed Road, run by <a href="https://www.ragroup.ae/about/" target="_blank" rel="noopener">RAG Holdings</a>. RAG started in Doha, Qatar in 2013 and has been in Dubai since 2015. Since 2013, we have served 9,500+ clients across business setup and workspaces.</p>
                    <p>Here you'll find <a href="/private-office">private offices</a>, <a href="/closed-flexi">Closed Flexi cabins</a>, <a href="/coworking-space">co-working desks</a> and <a href="/virtual-office">virtual offices</a>. Clients get 24/7 access, meeting rooms, a podcast studio and our Community Arena. We are also a certified incubator.</p>
                    <p>We are moving towards becoming one of Dubai's first longevity-inspired business centres. In late 2026, the Community Arena hosted Dubai 30x30 sessions in yoga, mat Pilates and dance fitness.</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <img src="/images/space/corridor.jpg" alt="The illuminated RAG sign at RAG Biz HQ" class="col-span-2 aspect-[16/10] w-full rounded-3xl object-cover">
                <div class="rounded-3xl bg-navy-900 p-7 text-white"><p class="display gold-text text-5xl">{{ setting('clients_served') }}</p><p class="mt-2 text-xs font-bold tracking-[0.2em] uppercase">clients served</p></div>
                <div class="rounded-3xl bg-white p-7"><p class="display text-5xl text-navy-900">{{ setting('since_year') }}</p><p class="mt-2 text-xs font-bold tracking-[0.2em] text-gold-700 uppercase">Since</p></div>
            </div>
        </div>
    </section>

    {{-- Founder messages --}}
    <section class="relative isolate overflow-hidden bg-navy-900 py-24 text-white">
        <x-section-bg image="/images/space/reception.jpg" />
        <div class="container-site grid gap-8 lg:grid-cols-2">
            @foreach ([
                ['A Word From Our Founder', "I started RAG in Doha in 2013 to make it easier for people to start and run a business. This centre is where that idea plays out every day. Founders get a proper office, a team that handles the paperwork and people to learn from. If you're starting out in Dubai, come and see us.", 'Rassal Ahmed', 'Founder & CEO', '/images/ceo.webp'],
                ['A Word From Our Managing Director', 'I care most about the first step. Many young people have a business idea and nobody to show them how to start. Here, we sit with them, plan the setup and give them a place to work. Watching first-time founders grow is my favourite part of the job.', 'Mohammed Aslam', 'Co-Founder & Managing Director', '/images/chairman.webp'],
            ] as [$heading, $message, $name, $role, $photo])
                <figure class="relative flex flex-col overflow-hidden rounded-3xl border border-white/10 bg-white/[0.04] p-9 sm:p-11">
                    <h3 class="text-xs font-bold tracking-[0.25em] text-gold-400 uppercase">{{ $heading }}</h3>
                    <blockquote class="mt-6 font-display text-lg leading-snug sm:text-2xl lg:text-[1.7rem]">&ldquo;{{ $message }}&rdquo;</blockquote>
                    <figcaption class="mt-auto flex items-center gap-4 pt-9">
                        <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy" class="size-16 rounded-full bg-navy-700 object-cover object-top">
                        <span><span class="block font-bold">{{ $name }}</span><span class="block text-sm text-white/60">{{ $role }}</span></span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </section>

    {{-- Vision / mission --}}
    <section class="py-24">
        <div class="container-site grid gap-6 md:grid-cols-2">
            <div class="rounded-3xl border border-navy-900/10 bg-white p-10">
                <h3 class="eyebrow">Vision</h3>
                <p class="display mt-5 text-3xl leading-tight text-navy-900">To be the business centre that Dubai founders recommend to each other.</p>
            </div>
            <div class="rounded-3xl border border-navy-900/10 bg-white p-10">
                <h3 class="eyebrow">Mission</h3>
                <p class="display mt-5 text-3xl leading-tight text-navy-900">To give every client a ready office, clear advice and a team that gets things done.</p>
            </div>
        </div>
    </section>

    {{-- Values --}}
    <section class="relative isolate overflow-hidden bg-sand py-24">
        <x-section-bg image="/images/space/library.jpg" tone="light" />
        <div class="container-site">
            <p class="eyebrow">What we stand for</p>
            <h2 class="h2 mt-4">Our Values</h2>
            <div class="mt-12 grid gap-px overflow-hidden rounded-3xl bg-navy-900/10 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($values as $i => [$title, $text])
                    <div class="bg-cream p-9">
                        <span class="font-display text-sm text-gold-700">0{{ $i + 1 }}</span>
                        <h3 class="display mt-3 text-2xl text-navy-900">{{ $title }}</h3>
                        <p class="mt-3 leading-relaxed text-ink/70">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Leadership --}}
    <section class="py-24">
        <div class="container-site">
            <p class="eyebrow">The team</p>
            <h2 class="h2 mt-4">Our Leadership</h2>
            <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($team as [$name, $role])
                    <li class="flex items-center gap-5 rounded-2xl border border-navy-900/10 bg-white p-6">
                        <span class="grid size-14 shrink-0 place-items-center rounded-full bg-navy-900 font-display text-lg text-gold-300">{{ collect(explode(' ', $name))->map(fn ($p) => $p[0])->take(2)->implode('') }}</span>
                        <span><span class="block text-lg font-bold text-navy-900">{{ $name }}</span><span class="block text-sm text-ink/60">{{ $role }}</span></span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-cta-band title="Want to see where we work?" text="Book a free tour of RAG Biz HQ." image="/images/space/lounge.jpg" />
</x-layouts.site>
