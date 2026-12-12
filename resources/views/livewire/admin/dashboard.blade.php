@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $tints = ['from-gold-400/25 text-gold-600', 'from-sky-400/20 text-sky-600', 'from-emerald-400/20 text-emerald-600', 'from-violet-400/20 text-violet-600'];
    $ring = 2 * M_PI * 42;
@endphp
<div class="grid gap-5 sm:gap-6">
    {{-- Welcome --}}
    <section class="relative isolate overflow-hidden rounded-3xl bg-navy-900 p-6 text-white shadow-xl shadow-navy-900/20 sm:p-8">
        <img src="/images/space/reception.jpg" alt="" class="absolute inset-0 -z-20 size-full object-cover opacity-25">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-950 via-navy-950/85 to-navy-900/40"></div>
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-xl">
                <p class="text-[11px] font-bold tracking-[0.22em] text-gold-300 uppercase">{{ now()->format('l, j F') }}</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">{{ $greeting }}, {{ Str::before(auth()->user()->name, ' ') }}.</h2>
                <p class="mt-2 text-sm leading-relaxed text-white/75">
                    @if ($stats[0][1]) You have <strong class="text-white">{{ $stats[0][1] }} new {{ Str::plural('enquiry', $stats[0][1]) }}</strong> waiting for a reply{{ $today ? ', '.$today.' of them from today' : '' }}.
                    @else No enquiries are waiting for a reply. @endif
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.enquiries') }}" wire:navigate class="inline-flex items-center gap-2 rounded-xl bg-gold-400 px-4 py-2.5 text-sm font-bold text-navy-950 transition hover:bg-gold-300"><x-icon name="inbox" class="size-4" /> Open inbox</a>
                <a href="{{ route('admin.pages') }}" wire:navigate class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-2.5 text-sm font-semibold backdrop-blur transition hover:bg-white/20"><x-icon name="doc" class="size-4" /> Edit pages</a>
                <a href="{{ route('admin.posts.create') }}" wire:navigate class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-2.5 text-sm font-semibold backdrop-blur transition hover:bg-white/20"><x-icon name="plus" class="size-4" /> New post</a>
            </div>
        </div>
    </section>

    {{-- Numbers --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        @foreach ($stats as $i => [$label, $value, $hint, $icon, $link])
            <a href="{{ $link }}" wire:navigate class="a-card group relative overflow-hidden p-4 transition hover:-translate-y-0.5 hover:shadow-lg sm:p-6">
                <div class="absolute -top-10 -right-10 size-32 rounded-full bg-gradient-to-br {{ $tints[$i] }} to-transparent opacity-70 blur-xl transition group-hover:opacity-100"></div>
                <div class="relative flex items-start justify-between gap-2">
                    <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">{{ $label }}</p>
                    <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-navy-900 text-gold-300 sm:size-10"><x-icon :name="$icon" class="size-[18px]" /></span>
                </div>
                <p class="relative mt-2 text-3xl font-extrabold tracking-tight text-navy-900 tabular-nums sm:text-4xl">{{ number_format($value) }}</p>
                <p class="relative mt-1 flex flex-wrap items-center gap-x-2 text-xs text-slate-500">
                    {{ $hint }}
                    @if ($i === 1 && $trend !== null)<span class="font-bold {{ $trend >= 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ $trend >= 0 ? '▲' : '▼' }} {{ abs($trend) }}% vs previous 30</span>@endif
                </p>
            </a>
        @endforeach
    </div>

    <div class="grid gap-5 sm:gap-6 xl:grid-cols-3">
        <div class="a-card p-5 sm:p-6 xl:col-span-2">
            <div class="flex items-center justify-between gap-3">
                <div><h2 class="font-bold text-navy-900">Enquiries, last 30 days</h2><p class="text-xs text-slate-500">Hover a bar for the day’s total.</p></div>
                <a href="{{ route('admin.enquiries') }}" wire:navigate class="shrink-0 rounded-lg px-2.5 py-1.5 text-xs font-bold text-navy-700 hover:bg-slate-100">View all</a>
            </div>
            <div class="mt-8 flex h-52 items-end gap-[3px] border-b border-slate-200 sm:gap-1.5" role="img" aria-label="Bar chart of enquiries per day over the last 30 days">
                @foreach ($days as $day)
                    <div class="group relative flex h-full flex-1 items-end">
                        <div class="w-full rounded-t-md transition {{ $day['total'] ? 'bg-gradient-to-t from-navy-900 to-navy-700 group-hover:from-gold-600 group-hover:to-gold-400' : 'bg-slate-200' }}" style="height: {{ $day['total'] ? max(6, round($day['total'] / $maxDay * 100)) : 2 }}%"></div>
                        <span class="pointer-events-none absolute -top-7 left-1/2 z-10 hidden -translate-x-1/2 rounded-md bg-navy-950 px-2 py-1 text-[10px] font-bold whitespace-nowrap text-white group-hover:block">{{ $day['date']->format('j M') }}: {{ $day['total'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex justify-between text-[11px] text-slate-400"><span>{{ $days->first()['date']->format('j M') }}</span><span>{{ $days->last()['date']->format('j M') }}</span></div>
        </div>

        {{-- SEO health --}}
        <div class="a-card p-5 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-bold text-navy-900">SEO health</h2>
                <a href="{{ route('admin.seo') }}" wire:navigate class="shrink-0 rounded-lg px-2.5 py-1.5 text-xs font-bold text-navy-700 hover:bg-slate-100">Run audit</a>
            </div>
            @if ($seoAverage !== null)
                <div class="mt-5 flex items-center gap-5">
                    <div class="relative size-28 shrink-0">
                        <svg viewBox="0 0 100 100" class="size-full -rotate-90" aria-hidden="true">
                            <circle cx="50" cy="50" r="42" fill="none" stroke="#e2e8f0" stroke-width="10" />
                            <circle cx="50" cy="50" r="42" fill="none" stroke="{{ $seoAverage >= 80 ? '#059669' : ($seoAverage >= 60 ? '#d97706' : '#dc2626') }}" stroke-width="10" stroke-linecap="round" stroke-dasharray="{{ $ring }}" stroke-dashoffset="{{ $ring * (1 - $seoAverage / 100) }}" />
                        </svg>
                        <p class="absolute inset-0 grid place-items-center text-2xl font-extrabold text-navy-900 tabular-nums">{{ $seoAverage }}</p>
                    </div>
                    <p class="text-sm leading-relaxed text-slate-600">Average score across your pages, out of 100. {{ $seoAverage >= 80 ? 'In good shape.' : 'Some pages need attention.' }}</p>
                </div>
                <p class="mt-6 text-[11px] font-bold tracking-wider text-slate-500 uppercase">Lowest scoring pages</p>
                <ul class="mt-2 grid gap-1">
                    @foreach ($seoWeak as $p)
                        <li><a href="{{ route('admin.pages.edit', $p) }}" wire:navigate class="flex items-center justify-between gap-3 rounded-lg px-2 py-1.5 text-sm hover:bg-slate-50"><span class="truncate text-slate-700">{{ $p->label }}</span><span class="a-badge {{ $p->seo_score >= 80 ? 'bg-emerald-50 text-emerald-700' : ($p->seo_score >= 60 ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">{{ $p->seo_score }}</span></a></li>
                    @endforeach
                </ul>
            @else
                <p class="mt-5 text-sm leading-relaxed text-slate-600">No pages have been scored yet. Run the audit to check every page.</p>
            @endif
        </div>
    </div>

    <div class="grid gap-5 sm:gap-6 xl:grid-cols-3">
        <div class="a-card overflow-hidden xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 sm:px-6">
                <h2 class="font-bold text-navy-900">Latest enquiries</h2>
                <a href="{{ route('admin.enquiries') }}" wire:navigate class="rounded-lg px-2.5 py-1.5 text-xs font-bold text-navy-700 hover:bg-slate-100">Open inbox</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($recent as $e)
                    <li class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-slate-50 sm:gap-4 sm:px-6">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-navy-900/5 text-sm font-bold text-navy-900">{{ Str::upper(Str::substr($e->name, 0, 1)) }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $e->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $e->space_type ?: (\App\Models\Enquiry::SOURCES[$e->source] ?? $e->source) }} · {{ $e->email }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <x-admin.status :status="$e->status" />
                            <p class="mt-1 text-[11px] whitespace-nowrap text-slate-400">{{ $e->created_at->diffForHumans(short: true) }}</p>
                        </div>
                    </li>
                @empty
                    <li class="px-6 py-12 text-center text-sm text-slate-500">No enquiries yet.</li>
                @endforelse
            </ul>
        </div>

        <div class="grid content-start gap-5 sm:gap-6">
            <div class="a-card p-5 sm:p-6">
                <h2 class="font-bold text-navy-900">Where enquiries come from</h2>
                @php $sourceTotal = max(1, $bySource->sum()); @endphp
                <ul class="mt-5 grid gap-4">
                    @foreach ($bySource as $source => $total)
                        <li>
                            <div class="flex justify-between text-sm"><span class="font-semibold text-slate-700">{{ \App\Models\Enquiry::SOURCES[$source] ?? ucfirst($source) }}</span><span class="tabular-nums text-slate-500">{{ $total }}</span></div>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-gradient-to-r from-navy-900 to-gold-500" style="width: {{ round($total / $sourceTotal * 100) }}%"></div></div>
                        </li>
                    @endforeach
                </ul>
                @if ($bySpace->isNotEmpty())
                    <h2 class="mt-8 font-bold text-navy-900">Most requested, last 6 months</h2>
                    <ul class="mt-3 grid gap-2 text-sm">
                        @foreach ($bySpace as $space => $total)
                            <li class="flex justify-between gap-3"><span class="truncate text-slate-700">{{ $space }}</span><span class="font-semibold tabular-nums text-slate-900">{{ $total }}</span></li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <div class="a-card p-5 sm:p-6">
                <h2 class="font-bold text-navy-900">Old URLs still being visited</h2>
                <ul class="mt-3 grid gap-2 text-sm">
                    @forelse ($topRedirects as $r)
                        <li class="flex justify-between gap-3"><span class="truncate font-mono text-xs text-slate-700">{{ $r->from_path }}</span><span class="font-semibold tabular-nums">{{ $r->hits }}</span></li>
                    @empty
                        <li class="text-slate-500">No redirect hits recorded yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
