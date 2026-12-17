@php
    $newCount = \App\Models\Enquiry::where('status', 'new')->count();
    $menu = [
        ['Overview', [
            ['admin.dashboard', 'Dashboard', 'home'],
            ['admin.enquiries', 'Enquiries', 'inbox'],
        ]],
        ['Content', [
            ['admin.pages', 'Pages', 'doc'],
            ['admin.posts', 'Blog & News', 'message'],
            ['admin.episodes', 'Podcast', 'mic'],
            ['admin.faqs', 'FAQs', 'question'],
            ['admin.testimonials', 'Reviews', 'star'],
            ['admin.tour', '360 View', 'play'],
        ]],
        ['SEO', [
            ['admin.seo', 'SEO audit', 'search'],
            ['admin.redirects', 'Redirects', 'redirect'],
            ['admin.seo-settings', 'SEO settings', 'shield'],
        ]],
        ['Site', [
            ['admin.settings', 'Settings', 'cog'],
        ]],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ?? 'Admin' }} | RAG Biz HQ Admin</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=montserrat:300,400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body text-slate-900" x-data="{ nav: false, mini: localStorage.getItem('admin-mini') === '1' }" x-init="$watch('mini', (v) => localStorage.setItem('admin-mini', v ? '1' : '0'))" :class="mini && 'is-mini'">
    <a href="#admin-main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold">Skip to content</a>
    <div class="flex min-h-dvh">
        <div x-show="nav" x-cloak x-transition.opacity class="fixed inset-0 z-30 bg-navy-950/60 backdrop-blur-sm lg:hidden" @click="nav = false"></div>
        <aside class="admin-side fixed inset-y-0 left-0 z-40 flex w-[17rem] max-w-[86vw] -translate-x-full flex-col text-white transition-[transform,width] duration-300 lg:translate-x-0" :class="nav && '!translate-x-0'">
            <div class="flex h-[4.5rem] shrink-0 items-center justify-between gap-2 px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3">
                    <img src="/images/logo.png" alt="RAG Biz HQ" width="400" height="333" class="h-10 w-auto shrink-0">
                    <span class="side-label rounded-md bg-gold-400/15 px-2 py-1 text-[9px] font-bold tracking-[0.22em] text-gold-300 uppercase">Admin</span>
                </a>
                <button type="button" class="grid size-9 cursor-pointer place-items-center rounded-lg text-white/70 hover:bg-white/10 lg:hidden" @click="nav = false" aria-label="Close menu"><x-icon name="x" class="size-4" /></button>
            </div>
            <nav class="flex-1 overflow-y-auto px-3 pb-4" aria-label="Admin">
                @foreach ($menu as [$group, $items])
                    <p class="side-label mt-5 mb-1.5 px-3 text-[10px] font-bold tracking-[0.22em] text-white/35 uppercase">{{ $group }}</p>
                    <div class="side-rule mx-3 mt-4 mb-2 hidden border-t border-white/10"></div>
                    @foreach ($items as [$route, $label, $icon])
                        @php $active = request()->routeIs($route, $route.'.*') || ($route === 'admin.pages' && request()->routeIs('admin.builder')); @endphp
                        <a href="{{ route($route) }}" wire:navigate.hover title="{{ $label }}" class="side-link group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $active ? 'is-active text-white' : 'text-white/65 hover:bg-white/[0.06] hover:text-white' }}" @if ($active) aria-current="page" @endif>
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg transition {{ $active ? 'bg-gold-400 text-navy-950' : 'bg-white/[0.06] text-white/70 group-hover:text-gold-300' }}"><x-icon :name="$icon" class="size-4" /></span>
                            <span class="side-label truncate">{{ $label }}</span>
                            @if ($route === 'admin.enquiries' && $newCount)<span class="side-badge ml-auto rounded-full bg-gold-400 px-2 py-0.5 text-[10px] font-extrabold text-navy-950">{{ $newCount }}</span>@endif
                        </a>
                    @endforeach
                @endforeach
            </nav>
            <div class="shrink-0 border-t border-white/10 p-3">
                <a href="/" target="_blank" title="View website" class="side-link flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-white/65 hover:bg-white/[0.06] hover:text-white"><span class="grid size-8 shrink-0 place-items-center"><x-icon name="external" class="size-4" /></span><span class="side-label">View website</span></a>
                <button type="button" @click="mini = !mini" class="side-link hidden w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-white/65 hover:bg-white/[0.06] hover:text-white lg:flex" :title="mini ? 'Expand menu' : 'Collapse menu'">
                    <span class="grid size-8 shrink-0 place-items-center transition" :class="mini && 'rotate-180'"><x-icon name="arrow" class="size-4 rotate-180" /></span><span class="side-label">Collapse menu</span>
                </button>
            </div>
        </aside>

        <div class="admin-main flex min-w-0 flex-1 flex-col transition-[padding] duration-300 lg:pl-[17rem]">
            <header class="sticky top-0 z-20 flex h-[4.5rem] items-center justify-between gap-3 border-b border-slate-200/70 bg-white/80 px-4 backdrop-blur-xl sm:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" class="grid size-10 shrink-0 cursor-pointer place-items-center rounded-xl border border-slate-200 bg-white text-slate-700 lg:hidden" @click="nav = true" aria-label="Open menu"><x-icon name="menu" /></button>
                    <div class="min-w-0">
                        <p class="hidden text-[11px] font-semibold tracking-wider text-slate-400 uppercase sm:block">RAG Biz HQ · {{ now()->format('l, j F Y') }}</p>
                        <h1 class="truncate text-lg font-bold tracking-tight text-navy-900 sm:text-xl">{{ $title ?? 'Admin' }}</h1>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <a href="{{ route('admin.enquiries') }}" wire:navigate.hover class="relative grid size-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-navy-900/30 hover:text-navy-900" aria-label="Enquiries{{ $newCount ? ', '.$newCount.' new' : '' }}" title="Enquiries">
                        <x-icon name="inbox" class="size-[18px]" />
                        @if ($newCount)<span class="absolute -top-1.5 -right-1.5 grid min-w-5 place-items-center rounded-full bg-gold-400 px-1 text-[10px] font-extrabold text-navy-950 ring-2 ring-white">{{ $newCount > 99 ? '99+' : $newCount }}</span>@endif
                    </a>
                    <a href="/" target="_blank" class="hidden h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-semibold text-slate-600 transition hover:border-navy-900/30 hover:text-navy-900 md:flex"><x-icon name="external" class="size-4" /> View site</a>
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                        <button type="button" @click="open = !open" class="flex h-10 cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 bg-white pr-2.5 pl-1.5 transition hover:border-navy-900/30" :aria-expanded="open" aria-haspopup="true">
                            <span class="grid size-7 place-items-center rounded-lg bg-navy-900 text-xs font-bold text-gold-300">{{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="hidden max-w-36 truncate text-sm font-semibold text-slate-700 sm:block">{{ auth()->user()->name }}</span>
                            <x-icon name="chevron" class="size-3.5 text-slate-400" />
                        </button>
                        <div x-show="open" x-cloak x-transition.origin.top.right class="absolute right-0 mt-2 w-60 overflow-hidden rounded-2xl border border-slate-200 bg-white p-1.5 shadow-xl shadow-navy-900/10">
                            <p class="truncate px-3 pt-2 pb-2.5 text-xs text-slate-500">{{ auth()->user()->email }}</p>
                            <a href="{{ route('admin.account') }}" wire:navigate.hover class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100"><x-icon name="lock" class="size-4" /> Account &amp; password</a>
                            <a href="{{ route('admin.settings') }}" wire:navigate.hover class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100"><x-icon name="cog" class="size-4" /> Site settings</a>
                            <form method="POST" action="{{ route('admin.logout') }}" class="mt-1 border-t border-slate-100 pt-1">@csrf
                                <button class="flex w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-50"><x-icon name="logout" class="size-4" /> Sign out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            <main id="admin-main" class="admin-content flex-1 p-4 sm:p-8">{{ $slot }}</main>
        </div>
    </div>

    {{-- Toast --}}
    <div x-data="{ show: false, message: '', timer: null }" @toast.window="message = $event.detail.message ?? $event.detail[0]?.message ?? 'Saved'; show = true; clearTimeout(timer); timer = setTimeout(() => show = false, 2600)"
         x-show="show" x-cloak x-transition role="status" class="fixed right-4 bottom-4 left-4 z-50 flex items-center gap-3 rounded-2xl bg-navy-900 px-5 py-3.5 text-sm font-semibold text-white shadow-2xl shadow-navy-900/30 sm:right-6 sm:bottom-6 sm:left-auto">
        <span class="grid size-6 place-items-center rounded-full bg-gold-400 text-navy-950"><x-icon name="check" class="size-3.5" /></span> <span x-text="message"></span>
    </div>
</body>
</html>
