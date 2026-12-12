{{-- Renders builder sections. $sections: cleaned list. $firstIsTop: the first section sits under the navbar (custom pages). --}}
@php
    $tones = ['white' => 'bg-white', 'grey' => 'bg-sand', 'navy' => 'bg-navy-900 text-white'];
    // In the builder preview, marks text that can be typed over directly on the page.
    $bf = fn (string $field) => empty($preview) ? '' : ' data-bf="'.$field.'"';
@endphp
@foreach ($sections as $section)
    @continue($section['hidden'] && empty($preview))
    @php
        $d = $section['data'];
        $sid = $section['id'];
        $dim = '';
        $tone = $tones[$d['tone'] ?? 'white'] ?? 'bg-white';
        $dark = ($d['tone'] ?? '') === 'navy';
        $h = ! empty($useH1) && $loop->first ? 'h1' : 'h2';
    @endphp
    @switch($section['type'])
        @case('hero')
            <section data-bsec="{{ $sid }}"@if ($section['hidden']) data-bhidden="1"@endif class="relative isolate overflow-hidden bg-navy-900 text-white {{ $dim }}">
                @if ($d['image'])<img src="{{ $d['image'] }}" alt="" class="absolute inset-0 -z-20 size-full object-cover opacity-80">@endif
                <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-950/85 via-navy-950/50 to-navy-950/10"></div>
                <div class="container-site py-20 sm:py-28">
                    @if ($d['eyebrow'])<p class="eyebrow-light"{!! $bf('eyebrow') !!}>{{ $d['eyebrow'] }}</p>@endif
                    <{{ $h }} class="display mt-4 max-w-4xl text-3xl leading-[1.05] sm:text-5xl"{!! $bf('title') !!}>{{ $d['title'] }}</{{ $h }}>
                    @if ($d['text'])<p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/80"{!! $bf('text') !!}>{{ $d['text'] }}</p>@endif
                    @if ($d['button'])
                        <div class="mt-9">
                            @if ($d['link'])<a href="{{ $d['link'] }}" class="btn-gold !px-8 !py-4 !text-base">{{ $d['button'] }} <x-icon name="arrow" class="size-4" /></a>
                            @else<x-tour-button :title="$d['button']" class="btn-gold !px-8 !py-4 !text-base">{{ $d['button'] }} <x-icon name="arrow" class="size-4" /></x-tour-button>@endif
                        </div>
                    @endif
                </div>
            </section>
            @break

        @case('text')
            <section data-bsec="{{ $sid }}"@if ($section['hidden']) data-bhidden="1"@endif class="{{ $tone }} py-20 sm:py-24 {{ $dim }}">
                <div class="container-site">
                    <div class="max-w-3xl {{ $d['align'] === 'center' ? 'mx-auto text-center' : '' }}">
                        @if ($d['eyebrow'])<p class="{{ $dark ? 'eyebrow-light' : 'eyebrow' }} {{ $d['align'] === 'center' ? 'justify-center' : '' }}"{!! $bf('eyebrow') !!}>{{ $d['eyebrow'] }}</p>@endif
                        @if ($d['heading'])<{{ $h }} class="h2 mt-4 {{ $dark ? '!text-white' : '' }}"{!! $bf('heading') !!}>{{ $d['heading'] }}</{{ $h }}>@endif
                        <div class="{{ $dark ? 'copy-dark text-white/80' : 'prose-site' }} mt-6">{!! $d['body'] !!}</div>
                    </div>
                </div>
            </section>
            @break

        @case('split')
            <section data-bsec="{{ $sid }}"@if ($section['hidden']) data-bhidden="1"@endif class="bg-white py-20 sm:py-24 {{ $dim }}">
                <div class="container-site grid items-center gap-12 lg:grid-cols-2">
                    <div class="{{ $d['side'] === 'left' ? 'lg:order-2' : '' }}">
                        @if ($d['eyebrow'])<p class="eyebrow"{!! $bf('eyebrow') !!}>{{ $d['eyebrow'] }}</p>@endif
                        @if ($d['heading'])<{{ $h }} class="h2 mt-4"{!! $bf('heading') !!}>{{ $d['heading'] }}</{{ $h }}>@endif
                        <div class="prose-site mt-6">{!! $d['body'] !!}</div>
                        @if ($d['button'])
                            <div class="mt-8">
                                @if ($d['link'])<a href="{{ $d['link'] }}" class="btn-navy !px-8 !py-3.5">{{ $d['button'] }} <x-icon name="arrow" class="size-4" /></a>
                                @else<x-tour-button :title="$d['button']" class="btn-navy !px-8 !py-3.5">{{ $d['button'] }} <x-icon name="arrow" class="size-4" /></x-tour-button>@endif
                            </div>
                        @endif
                    </div>
                    @if ($d['image'])<img src="{{ $d['image'] }}" alt="{{ $d['heading'] }}" loading="lazy" class="aspect-[4/3] w-full rounded-3xl object-cover shadow-xl shadow-navy-900/10">@endif
                </div>
            </section>
            @break

        @case('cards')
            <section data-bsec="{{ $sid }}"@if ($section['hidden']) data-bhidden="1"@endif class="{{ $tone }} py-20 sm:py-24 {{ $dim }}">
                <div class="container-site">
                    <div class="max-w-3xl">
                        @if ($d['eyebrow'])<p class="{{ $dark ? 'eyebrow-light' : 'eyebrow' }}"{!! $bf('eyebrow') !!}>{{ $d['eyebrow'] }}</p>@endif
                        @if ($d['heading'])<{{ $h }} class="h2 mt-4 {{ $dark ? '!text-white' : '' }}"{!! $bf('heading') !!}>{{ $d['heading'] }}</{{ $h }}>@endif
                        @if ($d['intro'])<p class="mt-5 text-lg leading-relaxed {{ $dark ? 'text-white/75' : 'text-ink/70' }}"{!! $bf('intro') !!}>{{ $d['intro'] }}</p>@endif
                    </div>
                    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($d['items'] as $i => $item)
                            <div class="rounded-[1.75rem] border p-8 {{ $dark ? 'border-white/10 bg-white/5' : 'border-navy-900/10 bg-white' }}">
                                <p class="gold-text-deep text-3xl font-extrabold">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</p>
                                <h3 class="mt-4 text-xl font-bold {{ $dark ? 'text-white' : 'text-navy-900' }}"{!! $bf('items.'.$loop->index.'.title') !!}>{{ $item['title'] }}</h3>
                                <p class="mt-2 leading-relaxed {{ $dark ? 'text-white/70' : 'text-ink/70' }}"{!! $bf('items.'.$loop->index.'.text') !!}>{{ $item['text'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
            @break

        @case('features')
            <section data-bsec="{{ $sid }}"@if ($section['hidden']) data-bhidden="1"@endif class="bg-white py-20 sm:py-24 {{ $dim }}">
                <div class="container-site grid gap-14 lg:grid-cols-2 lg:items-center">
                    <div>
                        @if ($d['eyebrow'])<p class="eyebrow"{!! $bf('eyebrow') !!}>{{ $d['eyebrow'] }}</p>@endif
                        @if ($d['heading'])<{{ $h }} class="h2 mt-4"{!! $bf('heading') !!}>{{ $d['heading'] }}</{{ $h }}>@endif
                        <ul class="mt-9 grid gap-4">
                            @foreach ($d['items'] as $item)
                                <li class="flex items-start gap-4 rounded-2xl border border-navy-900/10 bg-white p-5">
                                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-navy-900 text-gold-300"><x-feature-icon :text="$item['text']" class="size-4" /></span>
                                    <span class="pt-0.5 text-[1.05rem] font-medium text-navy-900"{!! $bf('items.'.$loop->index.'.text') !!}>{{ $item['text'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @if ($d['image'])<img src="{{ $d['image'] }}" alt="{{ $d['heading'] }}" loading="lazy" class="aspect-[4/3] w-full rounded-3xl object-cover shadow-xl shadow-navy-900/10">@endif
                </div>
            </section>
            @break

        @case('stats')
            <section data-bsec="{{ $sid }}"@if ($section['hidden']) data-bhidden="1"@endif class="bg-navy-900 py-14 text-white {{ $dim }}">
                <div class="container-site grid grid-cols-2 gap-y-8 lg:grid-cols-{{ max(2, min(4, count($d['items']))) }}">
                    @foreach ($d['items'] as $item)
                        <div class="border-l border-white/15 pl-5">
                            <p class="gold-text text-4xl font-extrabold tracking-tight"{!! $bf('items.'.$loop->index.'.value') !!}>{{ $item['value'] }}</p>
                            <p class="mt-2 text-[11px] font-bold tracking-[0.18em] text-white/70 uppercase"{!! $bf('items.'.$loop->index.'.label') !!}>{{ $item['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
            @break

        @case('gallery')
            <section data-bsec="{{ $sid }}"@if ($section['hidden']) data-bhidden="1"@endif class="bg-sand py-20 sm:py-24 {{ $dim }}">
                <div class="container-site">
                    @if ($d['eyebrow'])<p class="eyebrow"{!! $bf('eyebrow') !!}>{{ $d['eyebrow'] }}</p>@endif
                    @if ($d['heading'])<{{ $h }} class="h2 mt-4"{!! $bf('heading') !!}>{{ $d['heading'] }}</{{ $h }}>@endif
                    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($d['items'] as $item)
                            @continue(! $item['image'])
                            <figure class="relative overflow-hidden rounded-3xl">
                                <img src="{{ $item['image'] }}" alt="{{ $item['caption'] }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                                @if ($item['caption'])<figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-navy-950/90 to-transparent p-5 pt-12 text-sm font-semibold text-white"{!! $bf('items.'.$loop->index.'.caption') !!}>{{ $item['caption'] }}</figcaption>@endif
                            </figure>
                        @endforeach
                    </div>
                </div>
            </section>
            @break

        @case('faq')
            <section data-bsec="{{ $sid }}"@if ($section['hidden']) data-bhidden="1"@endif class="bg-white py-20 sm:py-24 {{ $dim }}">
                <div class="container-site max-w-4xl">
                    @if ($d['eyebrow'])<p class="eyebrow"{!! $bf('eyebrow') !!}>{{ $d['eyebrow'] }}</p>@endif
                    @if ($d['heading'])<{{ $h }} class="h2 mt-4"{!! $bf('heading') !!}>{{ $d['heading'] }}</{{ $h }}>@endif
                    <div class="mt-10">
                        <x-faq :faqs="collect($d['items'])->filter(fn ($f) => $f['question'] !== '')->map(fn ($f) => (object) ['question' => $f['question'], 'answer' => nl2br(e($f['answer']))])->values()" />
                    </div>
                </div>
            </section>
            @break

        @case('cta')
            <div data-bsec="{{ $sid }}"@if ($section['hidden']) data-bhidden="1"@endif class="{{ $dim }}"><x-cta-band :title="$d['title']" :text="$d['text']" :button="$d['button'] ?: 'Book a free tour'" :image="$d['image'] ?: '/images/space/corridor.jpg'" /></div>
            @break

        @case('html')
            <section data-bsec="{{ $sid }}"@if ($section['hidden']) data-bhidden="1"@endif class="{{ $dim }}">{!! $d['html'] !!}</section>
            @break
    @endswitch
@endforeach
