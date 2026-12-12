@php
    $isPage = $type === 'page';
    $scorePath = $post && ! $isPage ? $post->path : null;
    $prefix = $isPage ? '/' : ($type === 'news' ? '/news/' : '/blog/');
    $err = 'mt-1 text-xs font-medium text-red-600';
    $tool = 'cursor-pointer rounded-md px-2.5 py-1.5 text-[13px] font-medium text-slate-700 transition hover:bg-slate-200 hover:text-navy-900';
    $seg = fn (string $on) => "cursor-pointer rounded-lg border px-4 py-2.5 text-sm font-semibold transition";
@endphp
<div x-data="postEditor({ path: @js($scorePath) })" @seo-recheck.window="check()" @editor-image.window="insertImage($event.detail.url, '')">
    <x-admin.seo-analyser />
    <x-admin.post-editor-script />

    @if (session('saved'))<p class="mb-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800" role="status">{{ session('saved') }}</p>@endif

    <form wire:submit="save">
        <div class="mb-5 flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.posts') }}" wire:navigate class="text-sm font-semibold text-navy-900 hover:underline">&larr; All posts</a>
            <div class="ml-auto flex items-center gap-2">
                @if ($scorePath)<a href="{{ $scorePath }}?preview=1" target="_blank" class="px-3 text-sm font-semibold text-navy-900 hover:underline">Preview</a>@endif
                <select wire:model="status" class="a-input !w-auto" aria-label="Status"><option value="draft">Draft</option><option value="published">Published</option></select>
                <button type="submit" class="a-btn" wire:loading.attr="disabled" wire:target="save">Save</button>
            </div>
        </div>

        @if ($errors->any())<p class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">Not saved yet. {{ $errors->first() }}</p>@endif

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
            {{-- ================= main column ================= --}}
            <div class="grid min-w-0 content-start gap-6">
                <div class="a-card grid gap-4 p-6">
                    <div>
                        <label class="a-label" for="pf-title">Title</label>
                        <input id="pf-title" type="text" wire:model.blur="title" class="a-input !text-base !font-semibold">
                        @error('title')<p class="{{ $err }}">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="a-label" for="pf-slug">URL</label>
                        <div class="flex items-center rounded-lg border border-slate-300 bg-slate-50">
                            <span class="px-3 font-mono text-xs whitespace-nowrap text-slate-500">{{ request()->getHost() }}{{ $prefix }}</span>
                            <input id="pf-slug" type="text" wire:model="slug" class="a-input !rounded-l-none !border-0 !border-l !border-slate-300 font-mono !text-xs">
                        </div>
                        @error('slug')<p class="{{ $err }}">{{ $message }}</p>@enderror
                        <p class="mt-1.5 text-xs text-slate-500">{{ $post && ! $isPage ? 'Changing the URL automatically adds a 301 redirect from the old address.' : 'Lowercase words joined with hyphens. Filled in from the title.' }}</p>
                    </div>
                </div>

                <div class="min-w-0">
                    <div class="flex gap-1 border-b border-slate-200 text-sm font-semibold" role="tablist">
                        @foreach (['content' => 'Content', 'seo' => 'SEO', 'faq' => 'FAQ', 'headings' => 'Headings'] as $key => $name)
                            <button type="button" role="tab" @click="tab = '{{ $key }}'" :aria-selected="tab === '{{ $key }}'" class="-mb-px cursor-pointer border-b-2 px-4 py-2.5 transition" :class="tab === '{{ $key }}' ? 'border-navy-900 text-navy-900' : 'border-transparent text-slate-500 hover:text-slate-800'">{{ $name }}</button>
                        @endforeach
                    </div>

                    {{-- ---------- Content ---------- --}}
                    <div x-show="tab === 'content'" class="a-card mt-5 grid gap-5 p-6">
                        <div>
                            <label class="a-label" for="pf-excerpt">Excerpt</label>
                            <textarea id="pf-excerpt" wire:model="excerpt" rows="2" class="a-input"></textarea>
                            <p class="mt-1.5 text-xs text-slate-500">Shown on blog cards and used as the description when no meta description is set.</p>
                            @error('excerpt')<p class="{{ $err }}">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <p class="a-label">Article</p>
                            <div class="overflow-hidden rounded-xl border border-slate-300" wire:ignore>
                                <div class="flex flex-wrap items-center gap-0.5 border-b border-slate-200 bg-slate-50 px-2 py-1.5" x-show="!htmlMode" role="toolbar" aria-label="Formatting">
                                    <button type="button" @mousedown.prevent @click="cmd('bold')" class="{{ $tool }} !font-bold" title="Bold">B</button>
                                    <button type="button" @mousedown.prevent @click="cmd('italic')" class="{{ $tool }} italic" title="Italic">I</button>
                                    <button type="button" @mousedown.prevent @click="block('h2')" class="{{ $tool }}">H2</button>
                                    <button type="button" @mousedown.prevent @click="block('h3')" class="{{ $tool }}">H3</button>
                                    <button type="button" @mousedown.prevent @click="block('p')" class="{{ $tool }}">Paragraph</button>
                                    <button type="button" @mousedown.prevent @click="cmd('insertUnorderedList')" class="{{ $tool }}">&bull; List</button>
                                    <button type="button" @mousedown.prevent @click="cmd('insertOrderedList')" class="{{ $tool }}">1. List</button>
                                    <button type="button" @mousedown.prevent @click="block('blockquote')" class="{{ $tool }}">Quote</button>
                                    <button type="button" @mousedown.prevent @click="openBar('link')" class="{{ $tool }}" :class="bar === 'link' && 'bg-slate-200'">Link</button>
                                    <button type="button" @mousedown.prevent @click="cmd('unlink')" class="{{ $tool }}">Unlink</button>
                                    <button type="button" @mousedown.prevent @click="openBar('image')" class="{{ $tool }}" :class="bar === 'image' && 'bg-slate-200'">Image</button>
                                    <button type="button" @mousedown.prevent @click="clearFormat()" class="{{ $tool }} ml-auto !text-slate-500">Clear formatting</button>
                                </div>
                                <div x-show="bar && !htmlMode" x-cloak class="border-b border-slate-200 bg-white px-3 py-2.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <input x-ref="barUrl" type="text" x-model="barUrl" @keydown.enter.prevent="applyBar()" class="a-input min-w-[14rem] flex-1 !py-1.5 !text-xs" :placeholder="bar === 'link' ? 'https://… or /contact-us' : 'Image address: https://… or /storage/…'" :aria-label="bar === 'link' ? 'Link address' : 'Image address'">
                                        <input x-show="bar === 'image'" type="text" x-model="barAlt" @keydown.enter.prevent="applyBar()" class="a-input !w-48 !py-1.5 !text-xs" placeholder="Alt text" aria-label="Image alt text">
                                        <button type="button" @click="applyBar()" class="a-btn !px-3 !py-1.5 !text-xs" x-text="bar === 'link' ? 'Add link' : 'Insert'"></button>
                                        <template x-if="bar === 'image'">
                                            <span class="flex gap-2">
                                                <button type="button" @click="bar = null; openPicker('inline')" class="a-btn-light !px-3 !py-1.5 !text-xs">From library</button>
                                                <label class="a-btn-light cursor-pointer !px-3 !py-1.5 !text-xs">Upload<input type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="upload('inline', $event); bar = null"></label>
                                            </span>
                                        </template>
                                        <button type="button" @click="bar = null" class="text-xs font-semibold text-slate-500 hover:text-navy-900">Cancel</button>
                                    </div>
                                    <p x-show="barError" x-text="barError" class="{{ $err }}"></p>
                                </div>
                                <div x-ref="editor" x-show="!htmlMode" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Article" @input.debounce.250ms="sync()" @blur="sync()" @keyup="keep()" @mouseup="keep()"
                                     class="prose-site max-h-[70vh] min-h-[22rem] max-w-none overflow-y-auto bg-white px-6 py-5 focus:outline-none [&>*:first-child]:!mt-0"></div>
                                <textarea x-show="htmlMode" x-cloak x-model="html" @input.debounce.250ms="fromHtml()" rows="22" spellcheck="false" aria-label="Article HTML" class="block w-full border-0 bg-slate-900 p-5 font-mono text-xs leading-relaxed text-slate-100 focus:outline-none"></textarea>
                            </div>
                            <button type="button" @click="toggleHtml()" class="mt-2.5 cursor-pointer text-xs font-semibold text-slate-500 hover:text-navy-900" x-text="htmlMode ? '← Back to the visual editor' : 'Advanced: edit article HTML'"></button>
                            @error('body')<p class="{{ $err }}">{{ $message }}</p>@enderror
                            @error('upload')<p class="{{ $err }}">{{ $message }}</p>@enderror
                        </div>

                        @unless ($isPage)
                            <div>
                                <label class="a-label" for="pf-video">YouTube video ID <span class="font-normal text-slate-400">(optional)</span></label>
                                <input id="pf-video" type="text" wire:model="video_id" class="a-input max-w-xs font-mono !text-xs" placeholder="dQw4w9WgXcQ">
                                <p class="mt-1.5 text-xs text-slate-500">When set, the video takes the place of the featured image at the top of the post.</p>
                                @error('video_id')<p class="{{ $err }}">{{ $message }}</p>@enderror
                            </div>
                        @endunless
                    </div>

                    {{-- ---------- SEO ---------- --}}
                    <div x-show="tab === 'seo'" x-cloak class="mt-5 grid gap-6">
                        <div class="a-card p-6">
                            <label class="a-label" for="pf-kw">Focus keywords</label>
                            <input id="pf-kw" type="text" wire:model="focus_keyword" class="a-input" placeholder="office space in dubai, serviced office">
                            <p class="mt-1.5 text-xs text-slate-500">Separate with commas. The first one is the main keyword the SEO score checks. Not shown on the website.</p>
                        </div>

                        <div class="a-card p-6">
                            <p class="text-[11px] font-bold tracking-[0.16em] text-slate-400 uppercase">Google preview</p>
                            <p class="mt-3 text-sm text-slate-600">{{ request()->getHost() }} › {{ trim($prefix, '/') }}{{ $isPage ? '' : ' › ' }}<span x-text="$wire.slug"></span></p>
                            <p class="mt-0.5 text-xl leading-snug text-[#1a0dab]" x-text="$wire.seo_title || ($wire.title ? $wire.title + ' | RAG Biz HQ' : 'Post title')"></p>
                            <p class="mt-1 max-w-2xl text-sm leading-relaxed text-slate-600" x-text="$wire.meta_description || $wire.excerpt || 'Add a meta description to control this text.'"></p>
                        </div>

                        <div class="a-card grid gap-4 p-6">
                            <div>
                                <div class="flex items-baseline justify-between"><label class="a-label" for="pf-seot">SEO title</label><span class="text-xs" :class="($wire.seo_title || '').length > 60 ? 'font-bold text-red-600' : 'text-slate-400'" x-text="($wire.seo_title || '').length + ' / 60'"></span></div>
                                <input id="pf-seot" type="text" wire:model="seo_title" class="a-input" placeholder="Leave empty to use the post title">
                            </div>
                            <div>
                                <div class="flex items-baseline justify-between"><label class="a-label" for="pf-md">Meta description</label><span class="text-xs" :class="($wire.meta_description || '').length > 160 ? 'font-bold text-red-600' : 'text-slate-400'" x-text="($wire.meta_description || '').length + ' / 160'"></span></div>
                                <textarea id="pf-md" wire:model="meta_description" rows="3" class="a-input"></textarea>
                            </div>
                            <div>
                                <label class="a-label" for="pf-canon">Canonical URL</label>
                                <input id="pf-canon" type="text" wire:model="seo.canonical" class="a-input font-mono !text-xs" placeholder="{{ url($prefix.($slug ?: 'your-post')) }}">
                                <p class="mt-1.5 text-xs text-slate-500">Leave empty to point at this page. Only set another URL if this page duplicates it.</p>
                                @error('seo.canonical')<p class="{{ $err }}">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="a-card grid gap-5 p-6">
                            <div><p class="font-bold text-slate-900">Search engine indexing</p><p class="text-sm text-slate-500">Controls the robots meta tag shown below.</p></div>
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <p class="a-label">Show in search results</p>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" @click="$wire.$set('seo.index', true, false)" class="{{ $seg('') }}" :class="$wire.seo.index ? 'border-navy-900 bg-navy-900 text-white' : 'border-slate-300 bg-white text-slate-700'">Index</button>
                                        <button type="button" @click="$wire.$set('seo.index', false, false)" class="{{ $seg('') }}" :class="!$wire.seo.index ? 'border-navy-900 bg-navy-900 text-white' : 'border-slate-300 bg-white text-slate-700'">No index</button>
                                    </div>
                                </div>
                                <div>
                                    <p class="a-label">Follow links on this page</p>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" @click="$wire.$set('seo.follow', true, false)" class="{{ $seg('') }}" :class="$wire.seo.follow ? 'border-navy-900 bg-navy-900 text-white' : 'border-slate-300 bg-white text-slate-700'">Follow</button>
                                        <button type="button" @click="$wire.$set('seo.follow', false, false)" class="{{ $seg('') }}" :class="!$wire.seo.follow ? 'border-navy-900 bg-navy-900 text-white' : 'border-slate-300 bg-white text-slate-700'">No follow</button>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-x-7 gap-y-2 text-sm text-slate-700">
                                <label class="flex cursor-pointer items-center gap-2"><input type="checkbox" wire:model="seo.noarchive" class="size-4 accent-navy-900"> No archive (no cached copy)</label>
                                <label class="flex cursor-pointer items-center gap-2"><input type="checkbox" wire:model="seo.nosnippet" class="size-4 accent-navy-900"> No snippet</label>
                                <label class="flex cursor-pointer items-center gap-2"><input type="checkbox" wire:model="seo.noimageindex" class="size-4 accent-navy-900"> Don’t index images</label>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-3">
                                <div><label class="a-label" for="pf-ms">Max snippet length</label><input id="pf-ms" type="number" min="-1" wire:model="seo.max_snippet" class="a-input">@error('seo.max_snippet')<p class="{{ $err }}">{{ $message }}</p>@enderror</div>
                                <div><label class="a-label" for="pf-mv">Max video preview (sec)</label><input id="pf-mv" type="number" min="-1" wire:model="seo.max_video_preview" class="a-input">@error('seo.max_video_preview')<p class="{{ $err }}">{{ $message }}</p>@enderror</div>
                                <div><label class="a-label" for="pf-mi">Max image preview</label><select id="pf-mi" wire:model="seo.max_image_preview" class="a-input"><option value="large">Large</option><option value="standard">Standard</option><option value="none">None</option></select></div>
                            </div>
                            <p class="text-xs text-slate-500">−1 means no limit.</p>
                            <code class="block rounded-lg bg-slate-900 px-4 py-3 font-mono text-xs text-emerald-300">&lt;meta name="robots" content="<span x-text="robots()"></span>"&gt;</code>
                            <div>
                                <label class="a-label" for="pf-si">Extra images for the sitemap</label>
                                <textarea id="pf-si" wire:model="seo.sitemap_images" rows="3" class="a-input font-mono !text-xs" placeholder="One image URL per line" spellcheck="false"></textarea>
                                <p class="mt-1.5 text-xs text-slate-500">Listed in the image sitemap for this URL. One full https image URL per line. The featured image is always included.</p>
                            </div>
                        </div>

                        <div class="a-card grid gap-4 p-6">
                            <div class="flex items-center justify-between gap-4"><p class="font-bold text-slate-900">Social sharing (Facebook, LinkedIn, X)</p><button type="button" wire:click="useFeaturedForSharing" class="cursor-pointer text-xs font-semibold text-navy-900 hover:underline">Use featured image</button></div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div><label class="a-label" for="pf-ogt">Share title</label><input id="pf-ogt" type="text" wire:model="seo.og_title" class="a-input" placeholder="Uses the SEO title when empty"></div>
                                <div><label class="a-label" for="pf-xt">X title</label><input id="pf-xt" type="text" wire:model="seo.x_title" class="a-input" placeholder="Uses the share title when empty"></div>
                                <div><label class="a-label" for="pf-ogd">Share description</label><textarea id="pf-ogd" wire:model="seo.og_description" rows="3" class="a-input"></textarea></div>
                                <div><label class="a-label" for="pf-xd">X description</label><textarea id="pf-xd" wire:model="seo.x_description" rows="3" class="a-input"></textarea></div>
                                <div><label class="a-label" for="pf-ogi">Share image URL</label><input id="pf-ogi" type="text" wire:model="seo.og_image" class="a-input font-mono !text-xs" placeholder="Uses the featured image when empty">@error('seo.og_image')<p class="{{ $err }}">{{ $message }}</p>@enderror</div>
                                <div><label class="a-label" for="pf-xi">X image URL</label><input id="pf-xi" type="text" wire:model="seo.x_image" class="a-input font-mono !text-xs" placeholder="Uses the share image when empty">@error('seo.x_image')<p class="{{ $err }}">{{ $message }}</p>@enderror</div>
                            </div>
                            <div><label class="a-label" for="pf-oga">Share image alt text</label><input id="pf-oga" type="text" wire:model="seo.og_image_alt" class="a-input"></div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div><label class="a-label" for="pf-ogty">Content type (og:type)</label><select id="pf-ogty" wire:model="seo.og_type" class="a-input"><option value="article">Article</option><option value="website">Website</option></select></div>
                                <div><label class="a-label" for="pf-xc">X card style</label><select id="pf-xc" wire:model="seo.x_card" class="a-input"><option value="summary_large_image">Large image</option><option value="summary">Small image</option></select></div>
                            </div>
                            <div><label class="a-label" for="pf-sec">Article section</label><input id="pf-sec" type="text" wire:model="seo.section" class="a-input" placeholder="News &amp; Blog"></div>
                        </div>

                        <div class="a-card p-6">
                            <label class="a-label" for="pf-notes">SEO team notes</label>
                            <textarea id="pf-notes" wire:model="seo.notes" rows="3" class="a-input" placeholder="Internal notes, e.g. target keywords, last optimisation date"></textarea>
                            <p class="mt-1.5 text-xs text-slate-500">Only visible in the dashboard.</p>
                        </div>

                        <div class="a-card p-6">
                            <label class="a-label" for="pf-schema">Schema markup (JSON-LD)</label>
                            <textarea id="pf-schema" wire:model="seo.schema" rows="10" class="a-input font-mono !text-xs" spellcheck="false" placeholder='{ "@@context": "https://schema.org", "@@type": "Article" }'></textarea>
                            <p class="mt-1.5 text-xs text-slate-500">Optional extra structured data. The post already outputs Article, author and FAQ markup on its own, so leave this empty unless your SEO team has something to add.</p>
                            @error('seo.schema')<p class="{{ $err }}">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    {{-- ---------- FAQ ---------- --}}
                    <div x-show="tab === 'faq'" x-cloak class="a-card mt-5 grid gap-5 p-6">
                        <div><p class="font-bold text-slate-900">FAQ section</p><p class="text-sm text-slate-500">Questions and answers shown in a section at the end of this post. Google also reads them as FAQ structured data. Leave it empty for no FAQ section.</p></div>
                        <div><label class="a-label" for="pf-faqt">Section title</label><input id="pf-faqt" type="text" wire:model="faq_title" class="a-input" placeholder="Frequently asked questions"></div>
                        @foreach ($faqs as $i => $faq)
                            <div wire:key="faq-{{ $i }}" class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="mb-2.5 flex items-center gap-3">
                                    <p class="flex-1 text-sm font-semibold text-slate-600">Question {{ $i + 1 }}</p>
                                    <button type="button" wire:click="moveFaq({{ $i }}, -1)" class="cursor-pointer px-1 text-slate-500 hover:text-navy-900 disabled:cursor-default disabled:opacity-30" @disabled($i === 0) aria-label="Move up">&uarr;</button>
                                    <button type="button" wire:click="moveFaq({{ $i }}, 1)" class="cursor-pointer px-1 text-slate-500 hover:text-navy-900 disabled:cursor-default disabled:opacity-30" @disabled($i === count($faqs) - 1) aria-label="Move down">&darr;</button>
                                    <button type="button" wire:click="removeFaq({{ $i }})" class="cursor-pointer text-sm font-semibold text-red-600 hover:underline">Remove</button>
                                </div>
                                <input type="text" wire:model="faqs.{{ $i }}.q" class="a-input !font-semibold" placeholder="The question" aria-label="Question {{ $i + 1 }}">
                                <textarea wire:model="faqs.{{ $i }}.a" rows="3" class="a-input mt-2.5" placeholder="The answer" aria-label="Answer {{ $i + 1 }}"></textarea>
                            </div>
                        @endforeach
                        <button type="button" wire:click="addFaq" class="cursor-pointer rounded-xl border border-dashed border-slate-300 py-3 text-sm font-semibold text-navy-900 transition hover:border-navy-900 hover:bg-slate-50">+ Add a question</button>
                        <p class="text-xs text-slate-500">Answers can include links: &lt;a href="/contact-us"&gt;contact us&lt;/a&gt;. A question without an answer is not shown.</p>
                    </div>

                    {{-- ---------- Headings ---------- --}}
                    <div x-show="tab === 'headings'" x-cloak class="mt-5 grid gap-5">
                        <div class="a-card p-6">
                            <p class="text-sm leading-relaxed text-slate-600">Choose the level of each heading in this post. Use H2 for section titles and H3 to H6 for smaller titles inside them. The post title is always the page’s single H1. Changes go live when you click <strong>Save</strong>.</p>
                            <div class="mt-4 flex flex-wrap gap-2 text-sm font-semibold">
                                <span class="rounded-full px-3.5 py-1.5" :class="oneH1() ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'" x-text="oneH1() ? 'One H1 heading' : 'More than one H1 heading'"></span>
                                <span class="rounded-full px-3.5 py-1.5" :class="noSkips() ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'" x-text="noSkips() ? 'No skipped levels' : 'A heading level is skipped'"></span>
                            </div>
                        </div>
                        <div class="a-card divide-y divide-slate-100">
                            <div class="flex items-center gap-4 px-6 py-3"><span class="a-input !w-20 bg-slate-100 text-center font-bold text-slate-500">H1</span><p class="min-w-0 flex-1 truncate text-sm text-slate-800" x-text="$wire.title || 'Post title'"></p><span class="text-xs text-slate-400">Post title</span></div>
                            <template x-for="h in heads" :key="h.i + '-' + h.level">
                                <div class="flex items-center gap-4 py-3 pr-6" :style="'padding-left:' + (1.5 + (h.level - 1) * 1.1) + 'rem'">
                                    <select class="a-input !w-20 font-bold" :value="h.level" @change="setLevel(h.i, $event.target.value)" :aria-label="'Level of: ' + h.text">
                                        <template x-for="n in [1, 2, 3, 4, 5, 6]" :key="n"><option :value="n" :selected="n === h.level" x-text="'H' + n"></option></template>
                                    </select>
                                    <p class="min-w-0 flex-1 truncate text-sm text-slate-800" x-text="h.text"></p>
                                    <span x-show="h.was && h.was !== h.level" class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700" x-text="'was H' + h.was"></span>
                                </div>
                            </template>
                            <p x-show="!heads.length" class="px-6 py-6 text-sm text-slate-400">The article has no headings yet. Add some with the H2 and H3 buttons on the Content tab.</p>
                        </div>
                        <div class="text-right"><button type="button" @click="resetLevels()" class="cursor-pointer text-sm font-semibold text-navy-900 hover:underline">Reset all to original levels</button></div>
                    </div>
                </div>
            </div>

            {{-- ================= side column ================= --}}
            <div class="grid min-w-0 grid-cols-1 content-start gap-6">
                @if ($scorePath)
                    <div class="a-card p-6">
                        <div class="flex items-center gap-4">
                            <span class="grid size-16 shrink-0 place-items-center rounded-full border-4 text-xl font-extrabold" :class="!seo ? 'border-slate-200 text-slate-300' : (seo.score >= 80 ? 'border-emerald-200 text-emerald-600' : (seo.score >= 60 ? 'border-amber-200 text-amber-600' : 'border-red-200 text-red-600'))" x-text="seo ? seo.score : '–'"></span>
                            <div class="min-w-0">
                                <p class="font-bold text-slate-900">SEO score</p>
                                <p class="truncate text-xs text-slate-500" x-text="keyword() ? 'Focus: ' + keyword() : 'No focus keyword yet'"></p>
                                <p class="text-xs text-slate-500" x-show="seo" x-text="seo ? seo.errors + ' errors · ' + seo.warnings + ' warnings · ' + seo.words + ' words' : ''"></p>
                            </div>
                        </div>
                        <p x-show="failed" x-cloak class="mt-3 text-xs font-medium text-red-600" x-text="failed"></p>
                        <ul class="mt-4 grid gap-2" x-show="seo" x-cloak>
                            <template x-for="(c, n) in (seo ? seo.checks.filter((c) => showAll || !c.ok) : [])" :key="n">
                                <li class="flex gap-2 text-xs leading-snug text-slate-700"><span class="mt-1 size-2 shrink-0 rounded-full" :class="c.ok ? 'bg-emerald-500' : (c.level === 'error' ? 'bg-red-500' : 'bg-amber-400')"></span><span x-text="c.text"></span></li>
                            </template>
                        </ul>
                        <div class="mt-4 grid grid-cols-[1fr_auto] gap-2">
                            <button type="button" @click="showAll = !showAll" class="a-btn-light !text-xs" x-text="showAll ? 'Show problems only' : 'Show all checks'"></button>
                            <button type="button" @click="check()" :disabled="busy" class="a-btn-light !text-xs" x-text="busy ? 'Checking…' : 'Re-check'"></button>
                        </div>
                        <p class="mt-3 text-[11px] leading-relaxed text-slate-400">The score reads the saved post. Save your changes, then it re-checks.</p>
                    </div>
                @elseif (! $isPage)
                    <div class="a-card p-6"><p class="font-bold text-slate-900">SEO score</p><p class="mt-1 text-sm text-slate-500">Save the post once to see its score.</p></div>
                @endif

                <div class="a-card grid grid-cols-1 gap-3 p-6">
                    <p class="font-bold text-slate-900">Featured image</p>
                    @if ($image)<img src="{{ $image }}" alt="" class="aspect-video w-full rounded-xl border border-slate-200 object-cover">@else<div class="grid aspect-video w-full place-items-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-xs text-slate-400">No image yet</div>@endif
                    <button type="button" @click="openPicker('image')" class="a-btn w-full">Choose from library</button>
                    <label class="a-btn-light w-full cursor-pointer text-center">Upload new image<input type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="upload('image', $event)"></label>
                    <div><label class="a-label" for="pf-img">Image URL</label><input id="pf-img" type="text" wire:model.blur="image" class="a-input font-mono !text-xs" placeholder="/storage/posts/… or https://…">@error('image')<p class="{{ $err }}">{{ $message }}</p>@enderror</div>
                    <div><label class="a-label" for="pf-imgalt">Alt text</label><input id="pf-imgalt" type="text" wire:model="image_alt" class="a-input" placeholder="Describe the image in a few words"></div>
                </div>

                @unless ($isPage)
                    <div class="a-card grid grid-cols-1 gap-3 p-6">
                        <div><p class="font-bold text-slate-900">Banner image</p><p class="mt-1 text-xs leading-relaxed text-slate-500">The wide photo behind the title at the top of the post. Leave empty for the plain navy banner. Best size: 1920 × 800 or wider, without text on it.</p></div>
                        @if ($banner_image)
                            <div class="relative overflow-hidden rounded-xl"><img src="{{ $banner_image }}" alt="" class="aspect-[12/5] w-full object-cover"><div class="absolute inset-0 flex items-end bg-gradient-to-t from-navy-950/90 to-navy-950/20 p-3"><p class="line-clamp-2 text-xs font-bold text-white">{{ $title }}</p></div></div>
                        @endif
                        <button type="button" @click="openPicker('banner_image')" class="a-btn w-full">Choose from library</button>
                        <div class="flex items-center gap-3">
                            <label class="a-btn-light flex-1 cursor-pointer text-center">Upload new<input type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="upload('banner_image', $event)"></label>
                            @if ($banner_image)<button type="button" wire:click="$set('banner_image', '')" class="cursor-pointer px-2 text-sm font-semibold text-red-600 hover:underline">Remove</button>@endif
                        </div>
                        @error('banner_image')<p class="{{ $err }}">{{ $message }}</p>@enderror
                        <div><label class="a-label" for="pf-banalt">Alt text</label><input id="pf-banalt" type="text" wire:model="banner_alt" class="a-input"></div>
                    </div>

                    <div class="a-card grid grid-cols-1 gap-3 p-6">
                        <div><p class="font-bold text-slate-900">Author</p><p class="mt-1 text-xs leading-relaxed text-slate-500">Shown under the title and in a box after the article. Pick a name used before to fill in the rest.</p></div>
                        <div class="flex items-center gap-3">
                            @if ($author['photo'])<img src="{{ $author['photo'] }}" alt="" class="size-16 shrink-0 rounded-full border border-slate-200 object-cover">@else<span class="grid size-16 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-400"><x-icon name="user" class="size-6" /></span>@endif
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" @click="openPicker('author.photo')" class="a-btn-light !px-3 !text-xs">Photo from library</button>
                                <label class="a-btn-light cursor-pointer !px-3 !text-xs">Upload<input type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="upload('author.photo', $event)"></label>
                                @if ($author['photo'])<button type="button" wire:click="$set('author.photo', '')" class="cursor-pointer text-xs font-semibold text-red-600 hover:underline">Remove</button>@endif
                            </div>
                        </div>
                        @error('author.photo')<p class="{{ $err }}">{{ $message }}</p>@enderror
                        <div><label class="a-label" for="pf-an">Name</label><input id="pf-an" type="text" list="pf-authors" wire:model="author.name" @change="$wire.useAuthor($event.target.value)" class="a-input" autocomplete="off"><datalist id="pf-authors">@foreach ($authors as $name)<option value="{{ $name }}"></option>@endforeach</datalist></div>
                        <div><label class="a-label" for="pf-ar">Role</label><input id="pf-ar" type="text" wire:model="author.role" class="a-input" placeholder="Founder &amp; CEO, RAG Holdings"></div>
                        <div><label class="a-label" for="pf-ab">Short bio</label><textarea id="pf-ab" wire:model="author.bio" rows="3" class="a-input"></textarea></div>
                        <p class="a-label !mb-0">Social links</p>
                        @foreach (\App\Models\Post::SOCIAL as $key => $name)
                            <div class="grid grid-cols-[6.5rem_minmax(0,1fr)] items-center gap-2"><label class="text-xs text-slate-500" for="pf-l-{{ $key }}">{{ $name }}</label><input id="pf-l-{{ $key }}" type="url" wire:model="author.links.{{ $key }}" class="a-input !py-1.5 !text-xs" placeholder="https://"></div>
                            @error("author.links.{$key}")<p class="{{ $err }}">{{ $message }}</p>@enderror
                        @endforeach
                        <div class="grid grid-cols-[6.5rem_minmax(0,1fr)] items-center gap-2"><label class="text-xs text-slate-500" for="pf-l-email">Email</label><input id="pf-l-email" type="email" wire:model="author.links.email" class="a-input !py-1.5 !text-xs" placeholder="name@ragbizhq.com"></div>
                        @error('author.links.email')<p class="{{ $err }}">{{ $message }}</p>@enderror
                    </div>
                @endunless

                <div class="a-card p-6">
                    <label class="font-bold text-slate-900" for="pf-date">Publish date</label>
                    <input id="pf-date" type="datetime-local" wire:model="published_at" class="a-input mt-3">
                    @error('published_at')<p class="{{ $err }}">{{ $message }}</p>@enderror
                    <p class="mt-2 text-xs leading-relaxed text-slate-500">Posts are listed newest first. A future date keeps the post hidden until then.</p>
                </div>

                <div class="a-card p-6">
                    <p class="font-bold text-slate-900">Details</p>
                    <dl class="mt-3 grid gap-2.5 text-sm">
                        @unless ($isPage)
                            <div class="flex items-center justify-between gap-4"><dt class="text-slate-500"><label for="pf-type">Type</label></dt><dd><select id="pf-type" wire:model.live="type" class="a-input !w-auto !py-1.5 !text-xs"><option value="blog">Blog</option><option value="news">News</option></select></dd></div>
                        @endunless
                        <div class="flex justify-between gap-4"><dt class="text-slate-500">Last saved</dt><dd class="font-semibold text-slate-900">{{ $post?->updated_at?->format('j M Y, H:i') ?? 'Not saved yet' }}</dd></div>
                        @unless ($isPage)<div class="flex justify-between gap-4"><dt class="text-slate-500">In sitemap</dt><dd class="font-semibold text-slate-900">{{ $post && $post->is_published && $post->isIndexable() ? 'Yes' : 'No' }}</dd></div>@endunless
                    </dl>
                    @if ($scorePath)<a href="{{ $scorePath }}" target="_blank" class="mt-3 block truncate font-mono text-xs text-navy-900 hover:underline">{{ $scorePath }}</a>@endif
                </div>
            </div>
        </div>
    </form>

    {{-- Image library --}}
    <div x-show="picker" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-label="Image library" @keydown.escape.window="picker = null">
        <div class="fixed inset-0 bg-navy-950/60" @click="picker = null"></div>
        <div class="relative mx-auto my-8 w-[94%] max-w-4xl rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4"><h2 class="text-lg font-bold text-navy-900">Choose an image</h2><button type="button" @click="picker = null" class="grid size-9 cursor-pointer place-items-center rounded-lg text-slate-500 hover:bg-slate-100" aria-label="Close"><x-icon name="x" class="size-4" /></button></div>
            <div class="grid max-h-[65vh] grid-cols-3 gap-3 overflow-y-auto p-6 sm:grid-cols-4 lg:grid-cols-5">
                @foreach ($library as $url)
                    <button type="button" wire:key="lib-{{ md5($url) }}" @click="choose(@js($url))" class="group cursor-pointer overflow-hidden rounded-lg border-2 border-transparent transition hover:border-gold-500" title="{{ basename($url) }}"><img src="{{ $url }}" alt="{{ basename($url) }}" loading="lazy" class="aspect-[4/3] w-full bg-slate-100 object-cover"></button>
                @endforeach
            </div>
            <p class="border-t border-slate-200 px-6 py-3 text-xs text-slate-500">Images uploaded for posts and pages, newest first, then the site’s own photos.</p>
        </div>
    </div>
</div>
