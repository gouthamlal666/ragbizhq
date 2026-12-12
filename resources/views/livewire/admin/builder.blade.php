@php
    $custom = $page->isCustom();
    $selIndex = $sel && str_starts_with($sel, 's:') ? collect($sections)->search(fn ($s) => 's:'.$s['id'] === $sel) : false;
    $current = $selIndex !== false ? $sections[$selIndex] : null;
    $selItem = collect($items)->firstWhere('key', $sel);
    $style = $sel ? ($styles[$sel] ?? []) : [];
    $iconBtn = 'grid size-7 shrink-0 cursor-pointer place-items-center rounded-md text-slate-400 transition hover:bg-white/10 hover:text-white disabled:cursor-default disabled:opacity-30';
    $lbl = 'mb-1.5 block text-[11px] font-semibold tracking-wide text-slate-500 uppercase';
@endphp
<div class="flex h-dvh flex-col bg-slate-200"
     x-data="{
        device: 'desktop', known: '', drag: null, dragType: null, over: null,
        left: window.innerWidth >= 1024, nav: window.innerWidth >= 1280,
        widths: { desktop: '100%', tablet: '768px', mobile: '390px' },
        init() {
            window.addEventListener('message', (event) => {
                if (event.origin !== location.origin || event.data?.src !== 'page-builder') return;
                const m = event.data;
                if (m.type === 'ready') { const json = JSON.stringify(m.builtin); if (json !== this.known) { this.known = json; $wire.setBuiltins(m.builtin); } }
                if (m.type === 'select') { $wire.select(m.key); this.post({ key: m.key, scroll: false }); if (window.innerWidth >= 1024) this.left = true; }
                if (m.type === 'text') { $wire.pickText(m.from); this.left = true; }
                if (m.type === 'image') { $wire.pickImage(m.from); this.left = true; }
                if (m.type === 'textEdit') $wire.inlineText(m.from, m.to);
                if (m.type === 'field') $wire.setField(m.id, m.field, m.value);
                if (m.type === 'action') {
                    if (m.action === 'up') $wire.moveKey(m.key, -1);
                    if (m.action === 'down') $wire.moveKey(m.key, 1);
                    if (m.action === 'duplicate') $wire.duplicate(m.key);
                    if (m.action === 'remove') $wire.removeKey(m.key);
                    if (m.action === 'add') { $wire.startAdd(m.key); this.left = true; }
                }
            });
            this.$nextTick(() => this.post({ type: 'hello' }));
            window.addEventListener('keydown', (event) => { if ((event.metaKey || event.ctrlKey) && event.key === 's') { event.preventDefault(); $wire.save(); } });
        },
        refresh() { this.$refs.frame.contentWindow.location.reload(); },
        post(detail) { this.$refs.frame.contentWindow.postMessage({ src: 'page-builder-host', ...detail }, location.origin); },
        pick(key) { $wire.select(key); this.post({ key }); },
        dropOn(key) {
            if (this.dragType) { $wire.add(this.dragType, key); }
            else if (this.drag && this.drag !== key) {
                const keys = [...this.$refs.list.querySelectorAll('[data-key]')].map((el) => el.dataset.key).filter((k) => k !== this.drag);
                keys.splice(key === null ? keys.length : keys.indexOf(key) + 1, 0, this.drag);
                $wire.reorder(keys);
            }
            this.drag = this.dragType = this.over = null;
        },
     }"
     @builder-refresh.window="refresh()">

    {{-- ============ top bar ============ --}}
    <header class="flex h-14 shrink-0 items-center gap-2 bg-[#0b1220] px-3 text-white sm:gap-3">
        <a href="{{ route('admin.pages') }}" class="grid size-9 shrink-0 place-items-center rounded-lg text-white/70 hover:bg-white/10 hover:text-white" title="Back to pages" aria-label="Back to pages"><x-icon name="arrow" class="size-4 rotate-180" /></a>
        <button type="button" @click="left = !left" class="grid size-9 shrink-0 cursor-pointer place-items-center rounded-lg hover:bg-white/10" :class="left ? 'bg-white/10 text-gold-300' : 'text-white/70'" title="Elements and settings" aria-label="Elements and settings"><x-icon name="plus" class="size-4" /></button>
        <div class="min-w-0 border-l border-white/10 pl-3">
            <p class="truncate text-sm font-bold">{{ $page->label }}</p>
            <p class="truncate text-[11px] {{ $dirty ? 'text-gold-300' : 'text-white/50' }}">
                <span wire:loading.remove>{{ $dirty ? 'Unsaved changes' : 'All changes saved' }}</span><span wire:loading>Updating…</span>
            </p>
        </div>
        <div class="mx-auto hidden rounded-lg bg-white/10 p-0.5 md:flex" role="group" aria-label="Preview size">
            @foreach (['desktop' => 'Desktop', 'tablet' => 'Tablet', 'mobile' => 'Mobile'] as $key => $name)
                <button type="button" @click="device = '{{ $key }}'" class="cursor-pointer rounded-md px-3 py-1.5 text-xs font-semibold transition" :class="device === '{{ $key }}' ? 'bg-white !text-navy-900' : 'text-white/70 hover:text-white'">{{ $name }}</button>
            @endforeach
        </div>
        <div class="ml-auto flex shrink-0 items-center gap-1 sm:gap-2">
            @if ($dirty)<button type="button" wire:click="discard" wire:confirm="Discard everything you changed since the last save?" class="cursor-pointer rounded-lg px-2.5 py-2 text-xs font-semibold text-white/70 hover:bg-white/10 hover:text-white">Discard</button>@endif
            <a href="{{ $page->path }}" target="_blank" class="hidden rounded-lg px-2.5 py-2 text-xs font-semibold text-white/80 hover:bg-white/10 hover:text-white sm:block">View page</a>
            <a href="{{ route('admin.pages.edit', $page) }}" class="hidden rounded-lg px-2.5 py-2 text-xs font-semibold text-white/80 hover:bg-white/10 hover:text-white lg:block">SEO &amp; settings</a>
            <button type="button" @click="nav = !nav" class="cursor-pointer rounded-lg px-2.5 py-2 text-xs font-semibold hover:bg-white/10" :class="nav ? 'bg-white/10 text-gold-300' : 'text-white/80'">Navigator</button>
            @if ($custom && $page->status === 'draft')
                <button type="button" wire:click="save" class="hidden cursor-pointer rounded-lg border border-white/25 px-3 py-2 text-xs font-semibold hover:bg-white/10 sm:block">Save draft</button>
                <button type="button" wire:click="save(true)" class="cursor-pointer rounded-lg bg-emerald-500 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-400">Publish</button>
            @else
                <button type="button" wire:click="save" class="cursor-pointer rounded-lg px-4 py-2 text-sm font-bold text-white {{ $dirty ? 'bg-emerald-500 hover:bg-emerald-400' : 'bg-white/15' }}">{{ $dirty ? 'Update' : 'Saved' }}</button>
            @endif
        </div>
    </header>

    <div class="relative flex min-h-0 flex-1">
        {{-- ============ left panel: elements, or the settings of what is selected ============ --}}
        <aside x-show="left" x-cloak class="z-20 flex w-[19.5rem] max-w-[88vw] shrink-0 flex-col bg-[#111a2c] text-slate-200 shadow-xl max-lg:absolute max-lg:inset-y-0 max-lg:left-0">
            @if ($pick)
                <div class="flex items-center gap-2 border-b border-white/10 px-4 py-3">
                    <button type="button" wire:click="$set('pick', null)" class="{{ $iconBtn }}" aria-label="Back"><x-icon name="arrow" class="size-4 rotate-180" /></button>
                    <p class="text-sm font-bold text-white">{{ $pick['kind'] === 'image' ? 'Edit photo' : 'Edit text' }}</p>
                </div>
                <div class="min-h-0 flex-1 overflow-y-auto bg-white p-4 text-slate-800" wire:key="pick-{{ md5($pick['from']) }}">
                    <div class="grid gap-4">
                        @if ($pick['kind'] === 'text')
                            <div><p class="{{ $lbl }}">Original</p><p class="rounded-lg bg-slate-50 p-3 text-xs leading-relaxed text-slate-500">{{ $pick['from'] }}</p></div>
                            <div><label class="{{ $lbl }}" for="pick-to">New text</label><textarea id="pick-to" rows="5" wire:model="pick.to" class="a-input"></textarea></div>
                            <p class="text-[11px] leading-relaxed text-slate-400">This text sits beside links or bold words, so it is edited here. If the same text appears more than once on this page, every copy changes.</p>
                        @else
                            <img src="{{ $pick['to'] }}" alt="" class="aspect-video w-full rounded-xl border border-slate-200 object-cover">
                            <x-admin.image-field label="New photo" model="pick.to" target="pick" :value="$pick['to']" :photos="$photos" />
                            @error('upload')<p class="text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                        @endif
                        @error('pick.to')<p class="text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                        <div class="flex gap-2"><button type="button" wire:click="applyPick" class="a-btn flex-1">Apply</button><button type="button" wire:click="$set('pick', null)" class="a-btn-light">Cancel</button></div>
                    </div>
                </div>

            @elseif ($sel && $selItem)
                <div class="flex items-center gap-2 border-b border-white/10 px-4 py-3">
                    <button type="button" wire:click="select(null)" class="{{ $iconBtn }}" title="All elements" aria-label="All elements"><x-icon name="menu" class="size-4" /></button>
                    <p class="min-w-0 flex-1 truncate text-sm font-bold text-white">Edit {{ $current ? $types[$current['type']]['label'] : 'section' }}</p>
                </div>
                <div class="grid grid-cols-2 border-b border-white/10 text-xs font-semibold" role="tablist">
                    @foreach (['content' => 'Content', 'style' => 'Style'] as $key => $name)
                        <button type="button" role="tab" wire:click="$set('editTab', '{{ $key }}')" class="cursor-pointer border-b-2 py-3 transition {{ $editTab === $key ? 'border-gold-400 text-white' : 'border-transparent text-slate-400 hover:text-white' }}">{{ $name }}</button>
                    @endforeach
                </div>
                <div class="min-h-0 flex-1 overflow-y-auto bg-white text-slate-800" wire:key="edit-{{ $sel }}-{{ $editTab }}">
                    @if ($editTab === 'content')
                        <div class="grid gap-4 p-4">
                            @error('upload')<p class="rounded-lg bg-red-50 px-3 py-2 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
                            @if ($current)
                                @php $def = $types[$current['type']]; $base = "sections.{$selIndex}.data"; @endphp
                                @foreach ($def['fields'] as $key => $field)
                                    @php [$label, $kind] = $field; $fid = "f-{$current['id']}-{$key}"; @endphp
                                    @if ($kind === 'text' || $kind === 'url')
                                        <div><label class="{{ $lbl }}" for="{{ $fid }}">{{ $label }}</label><input id="{{ $fid }}" type="text" wire:model.live.debounce.600ms="{{ $base }}.{{ $key }}" class="a-input"></div>
                                    @elseif ($kind === 'textarea')
                                        <div><label class="{{ $lbl }}" for="{{ $fid }}">{{ $label }}</label><textarea id="{{ $fid }}" rows="3" wire:model.live.debounce.600ms="{{ $base }}.{{ $key }}" class="a-input"></textarea></div>
                                    @elseif ($kind === 'html')
                                        <div><label class="{{ $lbl }}" for="{{ $fid }}">{{ $label }}</label><textarea id="{{ $fid }}" rows="8" wire:model.live.debounce.800ms="{{ $base }}.{{ $key }}" class="a-input font-mono !text-xs" spellcheck="false"></textarea></div>
                                    @elseif ($kind === 'image')
                                        <x-admin.image-field :label="$label" :model="$base.'.'.$key" :target="$selIndex.'.data.'.$key" :value="$current['data'][$key]" :photos="$photos" />
                                    @elseif (str_starts_with($kind, 'select:'))
                                        <div><label class="{{ $lbl }}" for="{{ $fid }}">{{ $label }}</label>
                                            <select id="{{ $fid }}" wire:model.live="{{ $base }}.{{ $key }}" class="a-input">@foreach (explode('|', substr($kind, 7)) as $option)<option value="{{ $option }}">{{ ucfirst($option) }}</option>@endforeach</select>
                                        </div>
                                    @elseif ($kind === 'items')
                                        <div>
                                            <p class="{{ $lbl }}">{{ $label }}</p>
                                            <div class="grid gap-2">
                                                @foreach ($current['data'][$key] as $r => $row)
                                                    <details wire:key="row-{{ $current['id'] }}-{{ $key }}-{{ $r }}" class="group rounded-lg border border-slate-200 bg-slate-50" @if ($loop->first) open @endif>
                                                        <summary class="flex cursor-pointer items-center gap-1 px-3 py-2 text-xs font-semibold text-slate-700 marker:content-none">
                                                            <span class="min-w-0 flex-1 truncate">{{ \Illuminate\Support\Str::limit(trim((string) collect($row)->first(fn ($v) => $v !== '' && ! str_starts_with($v, '/'))), 34) ?: 'Item '.($r + 1) }}</span>
                                                            <button type="button" wire:click.prevent="moveItem('{{ $current['id'] }}', '{{ $key }}', {{ $r }}, -1)" class="grid size-6 cursor-pointer place-items-center rounded text-slate-400 hover:bg-slate-200 hover:text-slate-900 disabled:opacity-30" @disabled($r === 0) aria-label="Move up"><x-icon name="chevron" class="size-3 rotate-180" /></button>
                                                            <button type="button" wire:click.prevent="moveItem('{{ $current['id'] }}', '{{ $key }}', {{ $r }}, 1)" class="grid size-6 cursor-pointer place-items-center rounded text-slate-400 hover:bg-slate-200 hover:text-slate-900 disabled:opacity-30" @disabled($r === count($current['data'][$key]) - 1) aria-label="Move down"><x-icon name="chevron" class="size-3" /></button>
                                                            <button type="button" wire:click.prevent="removeItem('{{ $current['id'] }}', '{{ $key }}', {{ $r }})" class="grid size-6 cursor-pointer place-items-center rounded text-slate-400 hover:bg-red-50 hover:text-red-600" aria-label="Remove"><x-icon name="x" class="size-3" /></button>
                                                        </summary>
                                                        <div class="grid gap-2 border-t border-slate-200 p-3">
                                                            @foreach ($field[2] as $sub => [$subLabel, $subKind])
                                                                @if ($subKind === 'image')
                                                                    <x-admin.image-field :label="$subLabel" :model="$base.'.'.$key.'.'.$r.'.'.$sub" :target="$selIndex.'.data.'.$key.'.'.$r.'.'.$sub" :value="$row[$sub]" />
                                                                @elseif ($subKind === 'textarea')
                                                                    <textarea rows="2" wire:model.live.debounce.600ms="{{ $base }}.{{ $key }}.{{ $r }}.{{ $sub }}" class="a-input" placeholder="{{ $subLabel }}" aria-label="{{ $subLabel }}"></textarea>
                                                                @else
                                                                    <input type="text" wire:model.live.debounce.600ms="{{ $base }}.{{ $key }}.{{ $r }}.{{ $sub }}" class="a-input" placeholder="{{ $subLabel }}" aria-label="{{ $subLabel }}">
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    </details>
                                                @endforeach
                                            </div>
                                            <button type="button" wire:click="addItem('{{ $current['id'] }}', '{{ $key }}')" class="a-btn-light mt-2 w-full !text-xs">+ Add item</button>
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                <p class="text-sm font-bold text-slate-900">{{ $selItem['title'] }}</p>
                                <p class="text-sm leading-relaxed text-slate-600">This section is part of the site’s design. To change it:</p>
                                <ul class="grid list-disc gap-2 pl-5 text-sm leading-relaxed text-slate-600">
                                    <li><strong>Click any text</strong> in the preview and type over it.</li>
                                    <li><strong>Click a photo</strong> to swap it.</li>
                                    <li>Use the <strong>Style</strong> tab for colours, spacing and where it shows.</li>
                                    <li>Move or remove it with the buttons below, the handle on the page, or the Navigator.</li>
                                </ul>
                            @endif
                        </div>
                    @else
                        <div class="grid gap-5 p-4">
                            <div class="grid grid-cols-2 gap-3">
                                @foreach (['bg' => 'Background', 'color' => 'Text colour'] as $key => $name)
                                    <div>
                                        <span class="{{ $lbl }}">{{ $name }}</span>
                                        <div class="flex items-center gap-2">
                                            <input type="color" value="{{ $style[$key] ?? ($key === 'bg' ? '#ffffff' : '#001024') }}" wire:change="$set('styles.{{ $sel }}.{{ $key }}', $event.target.value)" class="size-9 shrink-0 cursor-pointer rounded-lg border border-slate-300 bg-white p-0.5" aria-label="{{ $name }}">
                                            @if (isset($style[$key]))<button type="button" wire:click="$set('styles.{{ $sel }}.{{ $key }}', '')" class="cursor-pointer text-[11px] font-semibold text-slate-500 hover:text-red-600">Clear</button>@else<span class="text-[11px] text-slate-400">Default</span>@endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                @foreach (['pt' => 'Space above (px)', 'pb' => 'Space below (px)'] as $key => $name)
                                    <div><label class="{{ $lbl }}" for="st-{{ $key }}">{{ $name }}</label><input id="st-{{ $key }}" type="number" min="0" max="400" step="4" wire:model.live.debounce.500ms="styles.{{ $sel }}.{{ $key }}" class="a-input" placeholder="Default"></div>
                                @endforeach
                            </div>
                            <div>
                                <span class="{{ $lbl }}">Text alignment</span>
                                <div class="grid grid-cols-4 gap-1 rounded-lg bg-slate-100 p-1 text-xs font-semibold">
                                    @foreach (['' => 'Default', 'left' => 'Left', 'center' => 'Centre', 'right' => 'Right'] as $value => $name)
                                        <button type="button" wire:click="$set('styles.{{ $sel }}.align', '{{ $value }}')" class="cursor-pointer rounded-md py-1.5 {{ ($style['align'] ?? '') === $value ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-900' }}">{{ $name }}</button>
                                    @endforeach
                                </div>
                            </div>
                            <div>
                                <span class="{{ $lbl }}">Responsive</span>
                                <div class="grid gap-2 text-sm text-slate-700">
                                    @foreach (['hide_desktop' => 'Hide on desktop', 'hide_tablet' => 'Hide on tablet', 'hide_mobile' => 'Hide on mobile'] as $key => $name)
                                        <label class="flex cursor-pointer items-center justify-between rounded-lg border border-slate-200 px-3 py-2">{{ $name }}<input type="checkbox" wire:model.live="styles.{{ $sel }}.{{ $key }}" class="size-4 accent-navy-900"></label>
                                    @endforeach
                                </div>
                            </div>
                            @if ($style)<button type="button" wire:click="resetStyle('{{ $sel }}')" class="cursor-pointer text-left text-xs font-semibold text-slate-500 hover:text-red-600">Reset all style settings for this section</button>@endif
                        </div>
                    @endif
                </div>
                <div class="grid grid-cols-5 border-t border-white/10 text-[11px] font-semibold">
                    <button type="button" wire:click="moveKey('{{ $sel }}', -1)" class="cursor-pointer py-3 text-slate-300 hover:bg-white/10 hover:text-white">Up</button>
                    <button type="button" wire:click="moveKey('{{ $sel }}', 1)" class="cursor-pointer py-3 text-slate-300 hover:bg-white/10 hover:text-white">Down</button>
                    <button type="button" wire:click="duplicate('{{ $sel }}')" @disabled(! $current) class="cursor-pointer py-3 text-slate-300 hover:bg-white/10 hover:text-white disabled:cursor-default disabled:opacity-30">Copy</button>
                    <button type="button" wire:click="toggleKey('{{ $sel }}')" class="cursor-pointer py-3 text-slate-300 hover:bg-white/10 hover:text-white">{{ $selItem['off'] ? ($current ? 'Show' : 'Restore') : ($current ? 'Hide' : 'Remove') }}</button>
                    <button type="button" wire:click="removeKey('{{ $sel }}')" @disabled(! $current) class="cursor-pointer py-3 text-red-300 hover:bg-red-500/20 hover:text-red-200 disabled:cursor-default disabled:opacity-30">Delete</button>
                </div>

            @else
                <div class="border-b border-white/10 px-4 py-3">
                    <p class="text-sm font-bold text-white">Elements</p>
                    <p class="mt-0.5 text-[11px] leading-relaxed text-slate-400">{{ $insertAfter ? 'Pick one to add it below the section you chose.' : 'Click to add, or drag onto the Navigator.' }}</p>
                </div>
                <div class="min-h-0 flex-1 overflow-y-auto p-3">
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ($types as $key => $type)
                            <button type="button" wire:click="add('{{ $key }}')" draggable="true" @dragstart="dragType = '{{ $key }}'; drag = null; nav = true" @dragend="dragType = null; over = null" title="{{ $type['hint'] }}"
                                    class="flex cursor-grab flex-col items-center gap-2 rounded-lg border border-white/10 bg-white/5 px-2 py-4 text-center transition hover:border-gold-400 hover:bg-white/10 active:cursor-grabbing">
                                <x-icon :name="$type['icon']" class="size-6 text-slate-300" />
                                <span class="text-[11px] font-semibold text-slate-200">{{ $type['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                    <ul class="mt-5 grid gap-2 border-t border-white/10 pt-4 text-[11px] leading-relaxed text-slate-400">
                        <li>Click text on the page and type to change it.</li>
                        <li>Click a photo to swap it.</li>
                        <li>Hover a section for its handle: move, add, copy, remove.</li>
                        <li>Nothing reaches visitors until you press Update. Ctrl/⌘ S also saves.</li>
                    </ul>
                </div>
            @endif
        </aside>

        {{-- ============ preview ============ --}}
        <main class="min-w-0 flex-1 overflow-auto p-2 sm:p-4" wire:ignore>
            <div class="mx-auto h-full overflow-hidden rounded-lg bg-white shadow-xl transition-[max-width] duration-300" :style="'max-width:' + widths[device]">
                <iframe x-ref="frame" src="{{ $page->path }}?builder=1" title="Page preview" class="size-full border-0" @load="post({ type: 'hello' })"></iframe>
            </div>
        </main>

        {{-- ============ navigator ============ --}}
        <aside x-show="nav" x-cloak class="z-20 flex w-72 max-w-[88vw] shrink-0 flex-col border-l border-slate-300 bg-white shadow-xl max-xl:absolute max-xl:inset-y-0 max-xl:right-0">
            <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
                <p class="text-sm font-bold text-slate-900">Navigator <span class="ml-1 font-normal text-slate-400">{{ count($items) }}</span></p>
                <button type="button" @click="nav = false" class="grid size-7 cursor-pointer place-items-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-900" aria-label="Close navigator"><x-icon name="x" class="size-3.5" /></button>
            </div>
            <div class="min-h-0 flex-1 overflow-y-auto p-2" x-ref="list" @dragover.prevent @drop.prevent="dropOn(null)">
                @forelse ($items as $i => $item)
                    <div wire:key="nav-{{ $item['key'] }}" data-key="{{ $item['key'] }}" draggable="true"
                         @dragstart="drag = '{{ $item['key'] }}'; dragType = null" @dragend="drag = null; over = null" @dragover.prevent.stop="over = '{{ $item['key'] }}'" @drop.prevent.stop="dropOn('{{ $item['key'] }}')"
                         class="group flex items-center gap-1.5 rounded-lg border-b-2 px-1.5 py-1.5 {{ $sel === $item['key'] ? 'bg-blue-50' : 'hover:bg-slate-50' }}" :class="over === '{{ $item['key'] }}' ? 'border-blue-500' : 'border-transparent'">
                        <span class="cursor-grab text-slate-300 group-hover:text-slate-500" aria-hidden="true">⋮⋮</span>
                        <button type="button" @click="pick('{{ $item['key'] }}')" class="flex min-w-0 flex-1 cursor-pointer items-center gap-2 text-left">
                            <span class="grid size-7 shrink-0 place-items-center rounded-md {{ $item['custom'] ? 'bg-navy-900 text-gold-300' : 'bg-slate-100 text-slate-500' }}"><x-icon :name="$item['icon']" class="size-3.5" /></span>
                            <span class="min-w-0">
                                <span class="block truncate text-[13px] font-semibold {{ $item['off'] ? 'text-slate-400 line-through' : 'text-slate-800' }}">{{ $item['title'] }}</span>
                                <span class="block text-[10px] text-slate-400">{{ $item['off'] ? ($item['custom'] ? 'Hidden' : 'Removed') : $item['sub'] }}</span>
                            </span>
                        </button>
                        <button type="button" wire:click="moveKey('{{ $item['key'] }}', -1)" @disabled($i === 0) class="hidden size-6 cursor-pointer place-items-center rounded text-slate-400 group-hover:grid hover:bg-slate-200 hover:text-slate-900 disabled:!hidden" aria-label="Move up"><x-icon name="chevron" class="size-3 rotate-180" /></button>
                        <button type="button" wire:click="moveKey('{{ $item['key'] }}', 1)" @disabled($i === count($items) - 1) class="hidden size-6 cursor-pointer place-items-center rounded text-slate-400 group-hover:grid hover:bg-slate-200 hover:text-slate-900 disabled:!hidden" aria-label="Move down"><x-icon name="chevron" class="size-3" /></button>
                        <button type="button" wire:click="toggleKey('{{ $item['key'] }}')" class="shrink-0 cursor-pointer rounded px-1.5 py-1 text-[10px] font-bold uppercase {{ $item['off'] ? 'text-blue-600 hover:bg-blue-50' : 'text-slate-400 hover:bg-slate-200 hover:text-slate-900' }}">{{ $item['off'] ? ($item['custom'] ? 'Show' : 'Restore') : ($item['custom'] ? 'Hide' : 'Remove') }}</button>
                    </div>
                @empty
                    <p class="px-3 py-6 text-center text-xs leading-relaxed text-slate-400">{{ $custom ? 'This page is empty. Add an element from the left panel.' : 'Loading the page…' }}</p>
                @endforelse

                @if (! $custom && $overrides)
                    <p class="px-2 pt-5 pb-1.5 text-[10px] font-bold tracking-[0.18em] text-slate-400 uppercase">Text and photo changes</p>
                    @foreach ($overrides as $k => $o)
                        <div wire:key="ov-{{ $k }}-{{ md5($o['from']) }}" class="flex items-start gap-2 rounded-lg px-2 py-1.5 hover:bg-slate-50">
                            <x-icon :name="$o['kind'] === 'image' ? 'play' : 'doc'" class="mt-0.5 size-3.5 shrink-0 text-slate-400" />
                            <p class="min-w-0 flex-1 truncate text-xs text-slate-600" title="{{ $o['to'] }}">{{ $o['kind'] === 'image' ? basename($o['to']) : $o['to'] }}</p>
                            <button type="button" wire:click="removeOverride({{ $k }})" class="shrink-0 cursor-pointer text-[10px] font-bold text-slate-400 uppercase hover:text-red-600">Undo</button>
                        </div>
                    @endforeach
                @endif
            </div>
            <p class="border-t border-slate-200 px-4 py-2.5 text-[11px] leading-relaxed text-slate-400">Drag rows to reorder. Drag an element here to add it below a row.</p>
        </aside>
    </div>
</div>
