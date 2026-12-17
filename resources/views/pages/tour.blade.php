@php
    // Full-screen virtual tour. A hosted tour link wins, then uploaded 360° panoramas, then the centre's photos.
    $photos = [
        ['Reception', '/images/space/reception.jpg'],
        ['Lounge', '/images/space/lounge.jpg'],
        ['Offices corridor', '/images/space/corridor.jpg'],
        ['Window desks', '/images/space/window-desks.jpg'],
        ['Café', '/images/space/cafe.jpg'],
        ['Phone booths', '/images/space/phone-booth.jpg'],
        ['Library', '/images/space/library.jpg'],
        ['Community Arena', '/images/space/arena.jpg'],
    ];
    $mode = $embed !== '' ? 'embed' : ($scenes->isNotEmpty() ? 'pano' : 'photos');
    // Real panoramas wrap the full 360°. Ordinary photos are shown as a partial panorama you can still drag around in.
    $viewerScenes = $mode === 'pano'
        ? $scenes->map(fn ($s) => ['id' => 's'.$s->id, 'title' => $s->title, 'image' => $s->image, 'full' => true])->values()
        : collect($photos)->map(fn ($p, $i) => ['id' => 'p'.$i, 'title' => $p[0], 'image' => $p[1], 'full' => false])->values();
    $metaTitle = $seo?->seo_title ?? '360 View | RAG Biz HQ';
    $mapUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode((string) setting('map_query'));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $metaTitle }}</title>
    @if ($seo?->meta_description)<meta name="description" content="{{ $seo->meta_description }}">@endif
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="RAG Biz HQ">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ url('/images/space/reception.jpg') }}">
    <meta name="theme-color" content="#001024">
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=montserrat:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if ($mode !== 'embed')
        <link rel="stylesheet" href="/vendor/pannellum/pannellum.css">
        <script src="/vendor/pannellum/pannellum.js" defer></script>
    @endif
    <style>
        .tour-hotspot { width: 0; height: 0; cursor: pointer; }
        .tour-hotspot > span {
            position: absolute; left: -38px; top: -24px; width: 76px; height: 48px; display: grid; place-items: center;
            border: 3px solid #fff; border-radius: 50%; color: #fff; background: rgba(0, 16, 36, .18);
            box-shadow: 0 2px 14px rgba(0, 0, 0, .45); transition: transform .2s, border-color .2s, color .2s;
        }
        .tour-hotspot:hover > span { transform: scale(1.12); border-color: #dcbc7a; color: #dcbc7a; }
        .tour-hotspot svg { width: 26px; height: 26px; }
        .pnlm-container { background: #000a18; }
        .pnlm-load-box { display: none !important; }
        .tour-strip { scrollbar-width: thin; scrollbar-color: rgba(255, 255, 255, .35) transparent; }
    </style>
</head>
<body class="h-dvh overflow-hidden bg-navy-950 text-white">
    <div class="flex h-dvh flex-col"
         @if ($mode !== 'embed') x-data="tour360(@js($viewerScenes))" @keydown.escape.window="menu = false" @else x-data="{ menu: false, ready: true }" @endif>

        {{-- Top bar --}}
        <header class="relative z-30 flex h-14 shrink-0 items-center justify-between gap-1 border-b border-white/10 bg-navy-900 px-3 shadow-lg shadow-black/40 sm:px-5">
            <a href="/" class="flex shrink-0 items-center" aria-label="RAG Biz HQ home">
                <img src="/images/logo.png" alt="RAG Biz HQ Business Centre" width="400" height="333" class="h-10 w-auto">
            </a>
            <h1 class="sr-only">360 View of RAG Biz HQ</h1>

            <nav class="flex items-center sm:gap-10" aria-label="Contact">
                <a href="{{ tel(setting('phone_landline')) }}" class="grid size-10 place-items-center rounded-full transition hover:bg-white/10 hover:text-gold-300" aria-label="Call {{ setting('phone_landline') }}" title="Call us"><x-icon name="phone" class="size-5" /></a>
                <a href="/" class="hidden size-10 place-items-center rounded-full transition hover:bg-white/10 hover:text-gold-300 min-[420px]:grid" aria-label="Back to the website" title="Website">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.600 3.800 9s-1.300 6.400-3.800 9c-2.500-2.600-3.800-5.600-3.800-9S9.500 5.600 12 3Z"/></svg>
                </a>
                <a href="{{ $mapUrl }}" target="_blank" rel="noopener" class="grid size-10 place-items-center rounded-full transition hover:bg-white/10 hover:text-gold-300" aria-label="Find us on Google Maps" title="Location"><x-icon name="pin" class="size-5" /></a>
            </nav>

            <div class="flex items-center gap-1 sm:gap-4">
                <a href="/contact-us" class="btn-gold !hidden !px-4 !py-2 !text-xs sm:!inline-flex">Book a free tour</a>
                @if ($mode !== 'embed')
                    <button type="button" @click="menu = !menu" :aria-expanded="menu" class="cursor-pointer px-2 py-2 text-xs font-bold tracking-[0.12em] transition hover:text-gold-300">MENU</button>
                @endif
                <a href="/" aria-label="Exit the 360 view and go to the homepage" class="flex items-center gap-1.5 rounded-full border border-white/30 px-3 py-1.5 text-xs font-bold tracking-[0.12em] transition hover:border-gold-300 hover:bg-white/10 hover:text-gold-300"><x-icon name="x" class="size-3.5" />EXIT</a>
            </div>

            @if ($mode !== 'embed')
                <div x-show="menu" x-cloak x-transition.opacity.duration.150ms @click.outside="menu = false" class="absolute top-full right-0 max-h-[calc(100dvh-3.5rem)] w-64 overflow-y-auto shadow-2xl shadow-black/50">
                    <template x-for="scene in scenes" :key="scene.id">
                        <button type="button" @click="go(scene.id); menu = false" class="block w-full cursor-pointer border-b border-navy-900/15 px-4 py-2.5 text-right text-xs font-bold transition" :class="current.id === scene.id ? 'bg-navy-900 text-gold-300' : 'bg-white/95 text-navy-900 hover:bg-gold-200'" x-text="scene.title"></button>
                    </template>
                </div>
            @endif
        </header>

        <main class="relative min-h-0 flex-1">
            @if ($mode === 'embed')
                <iframe src="{{ $embed }}" title="360 virtual tour of RAG Biz HQ" class="block size-full" allow="fullscreen; xr-spatial-tracking; gyroscope; accelerometer" allowfullscreen></iframe>
            @else
                <div x-ref="pano" class="size-full" role="application" aria-label="360 degree view. Drag or use the arrow keys to look around."></div>

                {{-- Loading splash --}}
                <div class="absolute inset-0 z-20 grid place-items-center bg-navy-950 transition-opacity duration-700" :class="ready && 'pointer-events-none opacity-0'" :aria-hidden="ready">
                    <div class="text-center">
                        <img src="/images/logo.png" alt="" width="400" height="333" class="mx-auto h-24 w-auto animate-pulse">
                        <p class="mt-5 text-[11px] font-bold tracking-[0.3em] text-gold-300 uppercase">Loading 360 View</p>
                    </div>
                </div>

                {{-- Current area --}}
                <div class="pointer-events-none absolute top-4 left-4 z-10 flex items-center gap-2 rounded-xl border border-white/15 bg-navy-950/60 px-3.5 py-2 text-xs font-semibold backdrop-blur" x-show="ready" x-cloak>
                    <x-icon-360 class="h-5 w-auto" /> <span x-text="current.title"></span>
                </div>

                {{-- Round controls, bottom left --}}
                <div class="absolute left-3 z-10 flex flex-col gap-2 transition-all duration-300 sm:left-4" :class="strip ? 'bottom-[7.25rem]' : 'bottom-4'" x-show="ready" x-cloak>
                    <button type="button" @click="toggleRotate()" class="grid size-10 cursor-pointer place-items-center rounded-full border-2 border-white/80 bg-navy-950/40 backdrop-blur transition hover:border-gold-300 hover:text-gold-300" :aria-label="rotating ? 'Pause auto-rotate' : 'Start auto-rotate'" :title="rotating ? 'Pause' : 'Play'">
                        <svg x-show="rotating" class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
                        <svg x-show="!rotating" class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.500v13a1 1 0 0 0 1.500.86l10.500-6.500a1 1 0 0 0 0-1.720L9.500 4.640A1 1 0 0 0 8 5.500Z"/></svg>
                    </button>
                    <button type="button" @click="viewer && viewer.toggleFullscreen()" class="grid size-10 cursor-pointer place-items-center rounded-full border-2 border-white/80 bg-navy-950/40 backdrop-blur transition hover:border-gold-300 hover:text-gold-300" aria-label="Full screen" title="Full screen">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
                    </button>
                </div>

                {{-- Thumbnail strip --}}
                <div class="absolute inset-x-0 bottom-0 z-10 transition-transform duration-300" :class="strip ? '' : 'translate-y-full'" x-show="ready" x-cloak>
                    <button type="button" x-show="strip" @click="strip = false" class="absolute -top-11 right-3 grid size-9 cursor-pointer place-items-center border border-white/70 bg-navy-950/85 transition hover:border-gold-300 hover:text-gold-300 sm:right-4" aria-label="Hide thumbnails"><x-icon name="x" class="size-5" /></button>
                    <div class="tour-strip flex gap-3 overflow-x-auto bg-navy-950/75 px-3 pt-2.5 pb-2 backdrop-blur-sm sm:px-4" x-ref="strip">
                        <template x-for="scene in scenes" :key="scene.id">
                            <button type="button" @click="go(scene.id)" :data-scene="scene.id" class="group w-[92px] shrink-0 cursor-pointer text-center sm:w-[104px]" :aria-pressed="current.id === scene.id">
                                <span class="block overflow-hidden border-2 transition" :class="current.id === scene.id ? 'border-gold-300' : 'border-white/80 group-hover:border-gold-200'">
                                    <img :src="scene.image" alt="" class="h-[58px] w-full object-cover sm:h-[66px]" loading="lazy">
                                </span>
                                <span class="mt-1.5 block truncate text-[11px] font-bold" :class="current.id === scene.id ? 'text-gold-300' : 'text-white'" x-text="scene.title"></span>
                            </button>
                        </template>
                    </div>
                </div>
                <button type="button" x-show="ready && !strip" x-cloak @click="strip = true" class="absolute right-3 bottom-4 z-10 cursor-pointer border border-white/70 bg-navy-950/85 px-3 py-2 text-[11px] font-bold tracking-[0.1em] transition hover:border-gold-300 hover:text-gold-300 sm:right-4">THUMBNAIL</button>
            @endif
        </main>
    </div>

    @if ($mode !== 'embed')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('tour360', (scenes) => ({
                    scenes, current: scenes[0], viewer: null, ready: false, menu: false, strip: true, rotating: true,
                    init() {
                        const start = () => {
                            if (!window.pannellum) return setTimeout(start, 50);
                            const chevron = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 15 7-7 7 7"/></svg>';
                            // Photos only cover part of the sphere, so cap the zoom-out to what fits this screen's shape (tall phones need a narrower view).
                            const box = this.$refs.pano.getBoundingClientRect();
                            const wide = Math.min(68, (2 * Math.atan(Math.tan(35 * Math.PI / 180) * (box.width / box.height)) * 180) / Math.PI);
                            const config = {};
                            scenes.forEach((s, i) => {
                                const next = scenes[(i + 1) % scenes.length];
                                // A floor arrow that walks on to the next area, as in a guided tour.
                                const hotSpots = scenes.length > 1 ? [{
                                    pitch: s.full ? -20 : -10, yaw: 0, type: 'scene', sceneId: next.id, cssClass: 'tour-hotspot',
                                    createTooltipFunc: (el) => { el.innerHTML = '<span>' + chevron + '</span>'; el.setAttribute('title', 'Go to ' + next.title); },
                                }] : [];
                                config[s.id] = s.full
                                    ? { type: 'equirectangular', panorama: s.image, hfov: 105, hotSpots }
                                    // 3:2 photo mapped onto a 110° × 73° slice of the sphere, with the view clamped to stay inside it
                                    : { type: 'equirectangular', panorama: s.image, haov: 110, vaov: 73.3, vOffset: 0, hfov: wide, minHfov: Math.min(35, wide * 0.6), maxHfov: wide, minYaw: -55, maxYaw: 55, minPitch: -36.6, maxPitch: 36.6, backgroundColor: [0, 0.04, 0.09], hotSpots };
                            });
                            this.viewer = pannellum.viewer(this.$refs.pano, {
                                default: { firstScene: scenes[0].id, autoLoad: true, autoRotate: this.speed(scenes[0]), autoRotateInactivityDelay: 3000, sceneFadeDuration: 1000, showControls: false, compass: false, keyboardZoom: true, mouseZoom: true },
                                scenes: config,
                            });
                            this.viewer.on('load', () => { this.ready = true; });
                            this.viewer.on('error', () => { this.ready = true; });
                            this.viewer.on('scenechange', (id) => {
                                this.current = scenes.find((s) => s.id === id) ?? this.current;
                                this.$nextTick(() => this.$refs.strip?.querySelector('[data-scene="' + id + '"]')?.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' }));
                                if (this.rotating) this.viewer.startAutoRotate(this.speed(this.current)); else this.viewer.stopAutoRotate();
                            });
                        };
                        start();
                    },
                    speed(scene) { return scene.full ? -2 : -1.2; },
                    go(id) { if (this.viewer && id !== this.current.id) this.viewer.loadScene(id); },
                    toggleRotate() {
                        this.rotating = !this.rotating;
                        if (!this.viewer) return;
                        this.rotating ? this.viewer.startAutoRotate(this.speed(this.current)) : this.viewer.stopAutoRotate();
                    },
                }));
            });
        </script>
    @endif
    @livewireScripts
</body>
</html>
