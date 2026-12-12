<div x-data="{
        busy: false, done: 0, total: {{ $pages->count() }}, failed: [],
        async run() {
            this.busy = true; this.done = 0; this.failed = [];
            for (const page of @js($pages->map(fn ($p) => ['id' => $p->id, 'path' => $p->path, 'keyword' => (string) $p->focus_keyword, 'label' => $p->label])->values())) {
                try {
                    const result = await window.seoFetch(page);
                    await $wire.storeScore(page.id, result.score, result.checks.filter((c) => !c.ok));
                } catch (e) { this.failed.push(page.label); }
                this.done++;
            }
            this.busy = false;
        },
     }">
    <x-admin.seo-analyser />

    <div class="mb-5 flex flex-wrap items-center gap-4">
        <p class="max-w-2xl text-sm text-slate-500">Reads every page the way Google does and checks titles, descriptions, headings, text length, images, links and your focus keywords.</p>
        <button type="button" @click="run()" :disabled="busy" class="a-btn ml-auto"><span x-text="busy ? 'Checking ' + done + ' of ' + total + '…' : 'Run audit now'"></span></button>
    </div>
    <p x-show="failed.length" x-cloak class="mb-4 rounded-lg bg-red-50 px-4 py-2.5 text-sm text-red-700">Could not read: <span x-text="failed.join(', ')"></span></p>

    <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="a-card p-5"><p class="text-xs font-semibold text-slate-500">Average score</p><p class="mt-1 text-3xl font-extrabold {{ $average === null ? 'text-slate-300' : ($average >= 80 ? 'text-emerald-600' : ($average >= 60 ? 'text-amber-600' : 'text-red-600')) }}">{{ $average ?? '—' }}</p></div>
        <div class="a-card p-5"><p class="text-xs font-semibold text-slate-500">Errors to fix</p><p class="mt-1 text-3xl font-extrabold {{ $errors ? 'text-red-600' : 'text-slate-900' }}">{{ $errors }}</p></div>
        <div class="a-card p-5"><p class="text-xs font-semibold text-slate-500">Warnings</p><p class="mt-1 text-3xl font-extrabold {{ $warnings ? 'text-amber-600' : 'text-slate-900' }}">{{ $warnings }}</p></div>
        <div class="a-card p-5"><p class="text-xs font-semibold text-slate-500">Pages hidden from Google</p><p class="mt-1 text-3xl font-extrabold text-slate-900">{{ $noindex }}</p></div>
    </div>

    <div class="a-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50"><tr><th class="a-th">Page</th><th class="a-th">Score</th><th class="a-th">Title</th><th class="a-th">Description</th><th class="a-th">Focus keyword</th><th class="a-th">Problems</th><th class="a-th"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($pages as $p)
                        @php $tl = mb_strlen((string) $p->seo_title); $dl = mb_strlen((string) $p->meta_description); $issues = collect($p->seo_issues); @endphp
                        <tr wire:key="audit-{{ $p->id }}">
                            <td class="a-td whitespace-nowrap"><span class="font-semibold text-slate-900">{{ $p->label }}</span><br><a href="{{ $p->path }}" target="_blank" class="font-mono text-[11px] text-slate-400 hover:text-navy-900">{{ $p->path }}</a></td>
                            <td class="a-td">@if ($p->seo_score !== null)<span class="grid size-10 place-items-center rounded-full border-2 text-sm font-extrabold {{ $p->seo_score >= 80 ? 'border-emerald-300 text-emerald-600' : ($p->seo_score >= 60 ? 'border-amber-300 text-amber-600' : 'border-red-300 text-red-600') }}">{{ $p->seo_score }}</span>@else<span class="text-slate-300">—</span>@endif</td>
                            <td class="a-td whitespace-nowrap"><span class="{{ $tl === 0 || $tl > 65 ? 'font-bold text-red-600' : 'text-slate-600' }}">{{ $tl }} chars</span></td>
                            <td class="a-td whitespace-nowrap"><span class="{{ $dl === 0 || $dl > 160 ? 'font-bold text-red-600' : 'text-slate-600' }}">{{ $dl ? $dl.' chars' : 'Missing' }}</span></td>
                            <td class="a-td">{{ $p->focus_keyword ?: '—' }}</td>
                            <td class="a-td max-w-md">
                                @if ($p->seo_score === null)<span class="text-slate-400">Not checked yet</span>
                                @elseif ($issues->isEmpty())<span class="font-semibold text-emerald-600">None</span>
                                @else
                                    <ul class="grid gap-1">
                                        @foreach ($issues->take(4) as $issue)
                                            <li class="flex gap-2 text-xs leading-snug"><span class="mt-1 size-1.5 shrink-0 rounded-full {{ $issue['level'] === 'error' ? 'bg-red-500' : 'bg-amber-400' }}"></span>{{ $issue['text'] }}</li>
                                        @endforeach
                                        @if ($issues->count() > 4)<li class="text-xs text-slate-400">and {{ $issues->count() - 4 }} more</li>@endif
                                    </ul>
                                @endif
                            </td>
                            <td class="a-td text-right"><a href="{{ route('admin.pages.edit', $p) }}" wire:navigate class="a-btn-light !px-3 !py-1.5 !text-xs">Fix</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-3">
        <a href="{{ route('admin.posts') }}" wire:navigate class="a-card block p-5 transition hover:border-navy-900/30"><p class="text-sm font-bold text-slate-900">Blog and news posts</p><p class="mt-1 text-sm text-slate-500">{{ $postsMissing ? $postsMissing.' published or draft posts have no meta description.' : 'Every post has a meta description.' }} Each post has its own SEO fields.</p></a>
        <a href="{{ route('admin.redirects') }}" wire:navigate class="a-card block p-5 transition hover:border-navy-900/30"><p class="text-sm font-bold text-slate-900">Redirects</p><p class="mt-1 text-sm text-slate-500">{{ $redirects }} redirects are active. They keep old links and Google results working.</p></a>
        <div class="a-card p-5"><p class="text-sm font-bold text-slate-900">Files Google reads</p><p class="mt-1 text-sm text-slate-500"><a href="/sitemap.xml" target="_blank" class="font-semibold text-navy-900 underline">sitemap.xml</a> lists your pages and <a href="/robots.txt" target="_blank" class="font-semibold text-navy-900 underline">robots.txt</a> tells crawlers what to skip.</p></div>
    </div>
</div>
