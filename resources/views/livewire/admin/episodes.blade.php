<div>
    <div class="mb-5 flex items-center justify-between gap-3">
        <p class="text-sm text-slate-500">Episodes of The Founders Table. Each one has its own page and its own YouTube video.</p>
        <button wire:click="create" class="a-btn shrink-0"><x-icon name="plus" class="size-4" /> Add episode</button>
    </div>
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($episodes as $ep)
            <div class="a-card overflow-hidden" wire:key="ep-{{ $ep->id }}">
                <img src="{{ $ep->thumbnail }}" alt="" class="aspect-video w-full object-cover" loading="lazy">
                <div class="p-5">
                    <p class="font-semibold text-slate-900">{{ $ep->card_title }}</p>
                    <p class="mt-1 font-mono text-[11px] text-slate-400">/podcast/{{ $ep->slug }} · {{ $ep->video_id }}</p>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="a-badge {{ $ep->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">{{ $ep->is_published ? 'Published' : 'Hidden' }}</span>
                        <a href="{{ $ep->url }}" target="_blank" class="a-btn-light ml-auto !px-3 !py-1.5 !text-xs">View</a>
                        <button wire:click="edit({{ $ep->id }})" class="a-btn-light !px-3 !py-1.5 !text-xs">Edit</button>
                        <button wire:click="delete({{ $ep->id }})" wire:confirm="Delete this episode page?" class="a-btn-danger">Delete</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($open)
        <x-admin.modal :title="$editing ? 'Edit episode' : 'Add episode'" wide>
            <form wire:submit="save" class="grid gap-4">
                <div class="grid grid-cols-[90px_1fr_1fr] gap-4">
                    <div><label class="a-label" for="ep-n">Number</label><input id="ep-n" type="number" wire:model="form.number" class="a-input">@error('form.number')<p class="error">{{ $message }}</p>@enderror</div>
                    <div><label class="a-label" for="ep-slug">URL slug</label><input id="ep-slug" type="text" wire:model="form.slug" class="a-input font-mono">@error('form.slug')<p class="error">{{ $message }}</p>@enderror</div>
                    <div><label class="a-label" for="ep-video">YouTube video ID</label><input id="ep-video" type="text" wire:model="form.video_id" class="a-input font-mono">@error('form.video_id')<p class="error">{{ $message }}</p>@enderror</div>
                </div>
                <div><label class="a-label" for="ep-title">Page title (H1)</label><input id="ep-title" type="text" wire:model="form.title" class="a-input">@error('form.title')<p class="error">{{ $message }}</p>@enderror</div>
                <div><label class="a-label" for="ep-card">Card title</label><input id="ep-card" type="text" wire:model="form.card_title" class="a-input">@error('form.card_title')<p class="error">{{ $message }}</p>@enderror</div>
                <div><label class="a-label" for="ep-cardtext">Card text</label><textarea id="ep-cardtext" wire:model="form.card_text" rows="2" class="a-input"></textarea></div>
                <div><label class="a-label" for="ep-intro">Intro (links can use HTML)</label><textarea id="ep-intro" wire:model="form.intro" rows="4" class="a-input"></textarea></div>
                <div><label class="a-label" for="ep-topics">In this episode (one point per line)</label><textarea id="ep-topics" wire:model="form.topics" rows="5" class="a-input"></textarea></div>
                <div><label class="a-label" for="ep-why">Why watch</label><textarea id="ep-why" wire:model="form.why_text" rows="3" class="a-input"></textarea></div>
                <div class="grid gap-4 rounded-lg bg-slate-50 p-4">
                    <div><label class="a-label" for="ep-seo">SEO title</label><input id="ep-seo" type="text" wire:model="form.seo_title" class="a-input"></div>
                    <div><label class="a-label" for="ep-desc">Meta description</label><textarea id="ep-desc" wire:model="form.meta_description" rows="2" class="a-input"></textarea></div>
                    <div><label class="a-label" for="ep-focus">Focus keyword</label><input id="ep-focus" type="text" wire:model="form.focus_keyword" class="a-input"></div>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <label class="flex items-center gap-2.5 text-sm font-semibold text-slate-700"><input type="checkbox" wire:model="form.is_published" class="size-4 accent-navy-900"> Published</label>
                    <div class="flex gap-2"><button type="button" wire:click="close" class="a-btn-light">Cancel</button><button type="submit" class="a-btn">Save</button></div>
                </div>
            </form>
        </x-admin.modal>
    @endif
</div>
