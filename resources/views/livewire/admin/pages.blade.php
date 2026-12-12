<div>
    <div class="mb-5 flex flex-wrap items-center gap-3">
        <div class="relative w-full max-w-md">
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400" />
            <input type="search" wire:model.live.debounce.300ms="search" class="a-input !pl-9" placeholder="Search title or URL" aria-label="Search pages">
        </div>
        <select wire:model.live="status" class="a-input !w-auto" aria-label="Filter by status">
            <option value="">All statuses</option>
            <option value="published">Published</option>
            <option value="draft">Draft</option>
        </select>
        <button type="button" wire:click="create" class="a-btn ml-auto !bg-gold-400 !text-navy-950 hover:!bg-gold-300"><x-icon name="plus" class="size-4" /> New page</button>
    </div>

    <div class="a-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50"><tr><th class="a-th">Title</th><th class="a-th">URL</th><th class="a-th">Status</th><th class="a-th">SEO</th><th class="a-th">Updated</th><th class="a-th"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pages as $p)
                        <tr wire:key="page-{{ $p->id }}">
                            <td class="a-td">
                                <span class="font-semibold text-slate-900">{{ $p->label }}</span>
                                @unless ($p->isCustom())<span class="a-badge ml-1.5 bg-slate-100 text-slate-500">Built-in</span>@endunless
                                @if ($p->hasUnpublishedChanges())<span class="a-badge ml-1.5 bg-amber-100 text-amber-700">Unsaved edits</span>@endif
                            </td>
                            <td class="a-td font-mono text-xs text-slate-500">{{ $p->path }}</td>
                            <td class="a-td"><span class="a-badge {{ $p->status === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">{{ $p->status }}</span></td>
                            <td class="a-td">
                                @if ($p->seo_score !== null)<span class="font-bold {{ $p->seo_score >= 80 ? 'text-emerald-600' : ($p->seo_score >= 60 ? 'text-amber-600' : 'text-red-600') }}">{{ $p->seo_score }}</span>@else<span class="text-slate-400">—</span>@endif
                            </td>
                            <td class="a-td whitespace-nowrap text-slate-500">{{ $p->updated_at?->format('d M Y') }}</td>
                            <td class="a-td">
                                <div class="flex items-center justify-end gap-1 whitespace-nowrap">
                                    <a href="{{ $p->path }}" target="_blank" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">View</a>
                                    @if ($p->key !== 'tour')<a href="{{ route('admin.builder', $p) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-bold text-gold-700 hover:bg-gold-400/15">Edit page</a>@endif
                                    <a href="{{ route('admin.pages.edit', $p) }}" wire:navigate class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-navy-900 hover:bg-slate-100">SEO &amp; settings</a>
                                    @if ($p->isCustom())
                                        <button type="button" wire:click="delete({{ $p->id }})" wire:confirm="Delete “{{ $p->label }}”? This cannot be undone." class="a-btn-danger">Delete</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="a-td py-10 text-center text-slate-400">No pages match.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <p class="mt-4 text-xs text-slate-500">Built-in pages are part of the site's design, so they cannot be deleted. You can still edit their text and photos, hide their sections and add new sections in the page builder.</p>

    @if ($open)
        <x-admin.modal title="New page">
            <form wire:submit="store" class="grid gap-4">
                <div><label class="a-label" for="np-title">Page title</label><input id="np-title" type="text" wire:model.live.debounce.250ms="title" class="a-input" placeholder="Meeting Rooms" autofocus>@error('title')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror</div>
                <div>
                    <label class="a-label" for="np-slug">URL</label>
                    <div class="flex items-center rounded-lg border border-slate-300 bg-slate-50"><span class="px-3 font-mono text-xs text-slate-500">{{ request()->getHost() }}/</span><input id="np-slug" type="text" wire:model="slug" class="a-input !rounded-l-none !border-0 !border-l !border-slate-300" placeholder="meeting-rooms"></div>
                    @error('slug')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                </div>
                <p class="text-xs text-slate-500">The page starts as a draft. Only signed-in admins can see it until you publish it.</p>
                <div class="flex justify-end gap-2"><button type="button" wire:click="close" class="a-btn-light">Cancel</button><button type="submit" class="a-btn">Create and open builder</button></div>
            </form>
        </x-admin.modal>
    @endif
</div>
