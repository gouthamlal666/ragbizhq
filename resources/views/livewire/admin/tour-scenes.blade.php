<div>
    <div class="mb-5 flex items-start justify-between gap-3">
        <p class="max-w-2xl text-sm text-slate-500">Each scene is one 360° panorama shown on the <a href="/360-view" target="_blank" class="font-semibold text-navy-900 underline">360 View page</a>. Upload equirectangular photos (twice as wide as they are tall, for example 6000 × 3000) from a 360 camera. If you have a hosted tour (Matterport, 3DVista, Google), paste its link in Settings instead and it replaces these scenes.</p>
        <button wire:click="create" class="a-btn shrink-0"><x-icon name="plus" class="size-4" /> Add scene</button>
    </div>

    @if ($items->isEmpty())
        <div class="a-card p-10 text-center text-sm text-slate-500">No scenes yet. Until you add one, the 360 View page shows a photo tour of the centre.</div>
    @endif

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($items as $item)
            <div class="a-card overflow-hidden" wire:key="s-{{ $item->id }}">
                <img src="{{ $item->image }}" alt="" class="aspect-[2/1] w-full object-cover" loading="lazy">
                <div class="p-5">
                    <p class="text-sm font-bold text-slate-900">{{ $item->sort }}. {{ $item->title }}</p>
                    <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-4">
                        <span class="a-badge {{ $item->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">{{ $item->is_published ? 'Published' : 'Hidden' }}</span>
                        <button wire:click="edit({{ $item->id }})" class="a-btn-light ml-auto !px-3 !py-1.5 !text-xs">Edit</button>
                        <button wire:click="delete({{ $item->id }})" wire:confirm="Delete this scene?" class="a-btn-danger">Delete</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($open)
        <x-admin.modal :title="$editing ? 'Edit scene' : 'Add scene'">
            <form wire:submit="save" class="grid gap-4">
                <div><label class="a-label" for="s-title">Name of the area</label><input id="s-title" type="text" wire:model="form.title" class="a-input" placeholder="Reception">@error('form.title')<p class="error">{{ $message }}</p>@enderror</div>
                <div>
                    <label class="a-label" for="s-upload">360° panorama (JPG, PNG or WebP, up to 12 MB)</label>
                    <input id="s-upload" type="file" wire:model="upload" accept="image/jpeg,image/png,image/webp" class="a-input">
                    <p wire:loading wire:target="upload" class="mt-1 text-xs text-slate-500">Uploading…</p>
                    @error('upload')<p class="error">{{ $message }}</p>@enderror
                    @if (! $upload && ! empty($form['image']))<img src="{{ $form['image'] }}" alt="" class="mt-3 aspect-[2/1] w-full rounded-lg object-cover">@endif
                </div>
                <div class="flex items-center gap-6">
                    <div class="w-24"><label class="a-label" for="s-sort">Order</label><input id="s-sort" type="number" wire:model="form.sort" class="a-input"></div>
                    <label class="mt-5 flex items-center gap-2.5 text-sm font-semibold text-slate-700"><input type="checkbox" wire:model="form.is_published" class="size-4 accent-navy-900"> Published</label>
                </div>
                <div class="flex justify-end gap-2"><button type="button" wire:click="close" class="a-btn-light">Cancel</button><button type="submit" class="a-btn" wire:loading.attr="disabled" wire:target="upload,save">Save</button></div>
            </form>
        </x-admin.modal>
    @endif
</div>
