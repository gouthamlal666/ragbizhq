@props(['title', 'eyebrow' => null, 'image' => '/images/space/corridor.jpg', 'crumbs' => []])
<section class="relative isolate overflow-hidden bg-navy-900 text-white">
    <img src="{{ $image }}" alt="" class="absolute inset-0 -z-20 size-full object-cover opacity-80">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-950/85 via-navy-950/50 to-navy-950/10"></div>
    <div class="container-site py-20 sm:py-28">
        @if ($crumbs)
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold tracking-wide text-white/60">
                <a href="/" class="hover:text-gold-300">Home</a>
                @foreach ($crumbs as [$label, $href])
                    <span aria-hidden="true">/</span>
                    @if ($href)<a href="{{ $href }}" class="hover:text-gold-300">{{ $label }}</a>@else<span class="text-white/80">{{ $label }}</span>@endif
                @endforeach
            </nav>
        @endif
        @if ($eyebrow)<p class="eyebrow-light rise">{{ $eyebrow }}</p>@endif
        <h1 class="display rise rise-2 mt-4 max-w-4xl text-3xl leading-[1.05] sm:text-5xl">{{ $title }}</h1>
        @if (trim($slot))<div class="copy-dark rise rise-3 mt-6 max-w-2xl text-lg leading-relaxed text-white/80">{{ $slot }}</div>@endif
    </div>
</section>
