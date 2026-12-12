<div x-data="{
        tab: 'content', seo: null, busy: false, failed: '', showAll: false,
        async check() {
            this.busy = true; this.failed = '';
            try {
                this.seo = await window.seoFetch({ path: @js($page->path), keyword: $wire.form.focus_keyword });
                $wire.storeScore(this.seo.score, this.seo.checks.filter((c) => !c.ok));
            } catch (e) { this.failed = e.message; }
            this.busy = false;
        },
     }" x-init="check()" @seo-recheck.window="check()">
    <x-admin.seo-analyser />

    <form wire:submit="save">
        <div class="mb-5 flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.pages') }}" wire:navigate class="text-sm font-semibold text-navy-900 hover:underline">&larr; All pages</a>
            <div class="ml-auto flex items-center gap-2">
                <a href="{{ $page->path }}" target="_blank" class="a-btn-light">{{ $page->status === 'draft' ? 'Preview' : 'View page' }}</a>
                @if ($page->isCustom())
                    <select wire:model="form.status" class="a-input !w-auto" aria-label="Status"><option value="published">Published</option><option value="draft">Draft</option></select>
                @else
                    <span class="a-badge bg-emerald-100 text-emerald-700">Published</span>
                @endif
                <button type="submit" class="a-btn" wire:loading.attr="disabled" wire:target="save">Save</button>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <div class="grid gap-6">
                <div class="a-card grid gap-4 p-6">
                    <div><label class="a-label" for="pe-label">Title</label><input id="pe-label" type="text" wire:model="form.label" class="a-input !text-base !font-semibold">@error('form.label')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror</div>
                    <div>
                        <label class="a-label" for="pe-slug">URL</label>
                        <div class="flex items-center rounded-lg border border-slate-300 bg-slate-50">
                            <span class="px-3 font-mono text-xs text-slate-500">{{ request()->getHost() }}/</span>
                            <input id="pe-slug" type="text" wire:model="form.slug" class="a-input !rounded-l-none !border-0 !border-l !border-slate-300 disabled:bg-slate-100 disabled:text-slate-500" @disabled(! $page->isCustom())>
                        </div>
                        @error('form.slug')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                        <p class="mt-1.5 text-xs text-slate-500">{{ $page->isCustom() ? 'Changing the URL automatically adds a 301 redirect from the old address.' : 'This is a built-in page, so its URL is fixed.' }}</p>
                    </div>
                </div>

                <div>
                    <div class="flex gap-1 border-b border-slate-200 text-sm font-semibold" role="tablist">
                        @foreach (['content' => 'Content', 'seo' => 'SEO', 'social' => 'Social sharing', 'headings' => 'Headings'] as $key => $name)
                            <button type="button" role="tab" @click="tab = '{{ $key }}'" :aria-selected="tab === '{{ $key }}'" class="-mb-px cursor-pointer border-b-2 px-4 py-2.5 transition" :class="tab === '{{ $key }}' ? 'border-navy-900 text-navy-900' : 'border-transparent text-slate-500 hover:text-slate-800'">{{ $name }}</button>
                        @endforeach
                    </div>

                    <div x-show="tab === 'content'" class="a-card mt-5 flex flex-wrap items-center gap-5 p-6">
                        <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-gold-400/20 text-gold-700"><x-icon name="monitor" class="size-6" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-slate-900">Edit the page content</p>
                            <p class="mt-0.5 text-sm text-slate-500">Open the page builder to change text, images and sections, with a live preview of the real page.</p>
                        </div>
                        @if ($page->key === 'tour')
                            <a href="{{ route('admin.tour') }}" wire:navigate class="a-btn">Manage 360 View</a>
                        @else
                            <a href="{{ route('admin.builder', $page) }}" class="a-btn !bg-gold-400 !text-navy-950 hover:!bg-gold-300">Open page builder</a>
                        @endif
                    </div>

                    <div x-show="tab === 'seo'" x-cloak class="a-card mt-5 grid gap-4 p-6" x-data="{ t: $wire.entangle('form.seo_title'), d: $wire.entangle('form.meta_description') }">
                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                            <p class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">Google preview</p>
                            <p class="mt-2 truncate text-xs text-slate-500">{{ url($page->path) }}</p>
                            <p class="truncate text-lg text-[#1a0dab]" x-text="t || 'Page title'"></p>
                            <p class="line-clamp-2 text-sm text-slate-600" x-text="d || 'Meta description'"></p>
                        </div>
                        <div><label class="a-label flex justify-between" for="pe-t">SEO title <span :class="(t || '').length > 65 ? 'text-red-600' : 'text-slate-400'" x-text="(t || '').length + ' / 65'"></span></label><input id="pe-t" type="text" x-model="t" class="a-input">@error('form.seo_title')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror</div>
                        <div><label class="a-label flex justify-between" for="pe-d">Meta description <span :class="(d || '').length > 160 ? 'text-red-600' : 'text-slate-400'" x-text="(d || '').length + ' / 160'"></span></label><textarea id="pe-d" x-model="d" rows="3" class="a-input"></textarea></div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div><label class="a-label" for="pe-f">Focus keyword</label><input id="pe-f" type="text" wire:model="form.focus_keyword" class="a-input" placeholder="office space for rent in dubai"></div>
                            <div><label class="a-label" for="pe-k">Other keywords (for your reference)</label><input id="pe-k" type="text" wire:model="form.keywords" class="a-input"></div>
                        </div>
                        <div><label class="a-label" for="pe-c">Canonical URL <span class="font-normal text-slate-400">(leave empty to use this page's own address)</span></label><input id="pe-c" type="url" wire:model="form.canonical_url" class="a-input" placeholder="{{ url($page->path) }}">@error('form.canonical_url')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror</div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 p-3.5"><input type="checkbox" wire:model="form.robots_index" class="mt-0.5 size-4 accent-navy-900"><span><span class="block text-sm font-semibold text-slate-900">Let search engines index this page</span><span class="text-xs text-slate-500">Untick to add “noindex”, which keeps the page out of Google.</span></span></label>
                            <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 p-3.5"><input type="checkbox" wire:model="form.in_sitemap" class="mt-0.5 size-4 accent-navy-900"><span><span class="block text-sm font-semibold text-slate-900">Include in sitemap.xml</span><span class="text-xs text-slate-500">Draft and noindex pages are always left out.</span></span></label>
                        </div>
                    </div>

                    <div x-show="tab === 'social'" x-cloak class="a-card mt-5 grid gap-4 p-6">
                        <p class="text-sm text-slate-500">What WhatsApp, LinkedIn and Facebook show when someone shares this page. Empty fields fall back to the SEO title, description and the site's default image.</p>
                        <div><label class="a-label" for="pe-ot">Sharing title</label><input id="pe-ot" type="text" wire:model="form.og_title" class="a-input"></div>
                        <div><label class="a-label" for="pe-od">Sharing description</label><textarea id="pe-od" wire:model="form.og_description" rows="2" class="a-input"></textarea></div>
                        <div>
                            <label class="a-label" for="pe-oi">Sharing image <span class="font-normal text-slate-400">(1200 × 630 works best)</span></label>
                            <div class="flex flex-wrap items-center gap-3">
                                @if ($form['og_image'])<img src="{{ $form['og_image'] }}" alt="" class="h-16 w-28 rounded-lg border border-slate-200 object-cover">@endif
                                <input id="pe-oi" type="text" wire:model="form.og_image" class="a-input min-w-0 flex-1" placeholder="/images/space/corridor.jpg">
                                <label class="a-btn-light cursor-pointer">Upload<input type="file" wire:model="ogUpload" accept="image/jpeg,image/png,image/webp" class="sr-only"></label>
                            </div>
                            @error('form.og_image')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                            @error('ogUpload')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div x-show="tab === 'headings'" x-cloak class="a-card mt-5 p-6">
                        <p class="text-sm text-slate-500">The heading outline Google reads on this page. There should be one H1, with H2 and H3 beneath it.</p>
                        <ul class="mt-4 grid gap-1.5">
                            <template x-for="(h, i) in (seo?.headings || [])" :key="i">
                                <li class="flex items-baseline gap-3 text-sm" :style="'padding-left:' + ((h.level - 1) * 1.25) + 'rem'">
                                    <span class="a-badge shrink-0" :class="h.level === 1 ? 'bg-navy-900 text-gold-300' : 'bg-slate-100 text-slate-500'" x-text="'H' + h.level"></span>
                                    <span class="text-slate-800" x-text="h.text"></span>
                                </li>
                            </template>
                        </ul>
                        <p x-show="seo && !seo.headings.length" class="mt-4 text-sm text-slate-400">No headings found on this page.</p>
                    </div>
                </div>
            </div>

            <aside class="grid content-start gap-6">
                <div class="a-card p-6">
                    <div class="flex items-center gap-4">
                        <span class="grid size-16 shrink-0 place-items-center rounded-full border-4 text-xl font-extrabold" :class="!seo ? 'border-slate-200 text-slate-400' : (seo.score >= 80 ? 'border-emerald-300 text-emerald-600' : (seo.score >= 60 ? 'border-amber-300 text-amber-600' : 'border-red-300 text-red-600'))" x-text="seo ? seo.score : '…'"></span>
                        <div>
                            <p class="font-bold text-slate-900">SEO score</p>
                            <p class="text-xs text-slate-500" x-text="seo ? (seo.errors + ' error' + (seo.errors === 1 ? '' : 's') + ' · ' + seo.warnings + ' warning' + (seo.warnings === 1 ? '' : 's') + ' · ' + seo.words + ' words') : 'Checking the page…'"></p>
                        </div>
                    </div>
                    <p x-show="failed" x-cloak class="mt-3 text-xs font-medium text-red-600" x-text="failed"></p>
                    <ul class="mt-4 grid gap-2" x-show="seo">
                        <template x-for="(c, i) in (seo?.checks || []).filter((c) => showAll || !c.ok)" :key="i">
                            <li class="flex gap-2.5 text-[13px] leading-snug">
                                <span class="mt-1 size-2 shrink-0 rounded-full" :class="c.level === 'error' ? 'bg-red-500' : (c.level === 'warning' ? 'bg-amber-400' : 'bg-emerald-500')"></span>
                                <span class="text-slate-700" x-text="c.text"></span>
                            </li>
                        </template>
                    </ul>
                    <p x-show="seo && !showAll && !seo.errors && !seo.warnings" class="mt-2 text-sm text-emerald-700">Everything passes.</p>
                    <div class="mt-5 flex gap-2">
                        <button type="button" @click="showAll = !showAll" class="a-btn-light flex-1 !text-xs" x-text="showAll ? 'Show problems only' : 'Show all checks'"></button>
                        <button type="button" @click="check()" class="a-btn-light !text-xs" :disabled="busy" x-text="busy ? 'Checking…' : 'Re-check'"></button>
                    </div>
                    <p class="mt-3 text-[11px] text-slate-400">The score reads the saved page. Save your changes, then it re-checks.</p>
                </div>

                <div class="a-card p-6 text-sm">
                    <p class="font-bold text-slate-900">Details</p>
                    <dl class="mt-3 grid gap-2.5">
                        <div class="flex justify-between gap-4"><dt class="text-slate-500">Type</dt><dd class="font-semibold text-slate-800">{{ $page->isCustom() ? 'Made in the builder' : 'Built-in page' }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-slate-500">Last saved</dt><dd class="font-semibold text-slate-800">{{ $page->updated_at?->format('d M Y, H:i') }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-slate-500">In sitemap</dt><dd class="font-semibold text-slate-800">{{ $page->in_sitemap && $page->robots_index && $page->status === 'published' ? 'Yes' : 'No' }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-slate-500">Unpublished edits</dt><dd class="font-semibold text-slate-800">{{ $page->hasUnpublishedChanges() ? 'Yes' : 'No' }}</dd></div>
                    </dl>
                </div>
            </aside>
        </div>
    </form>
</div>
