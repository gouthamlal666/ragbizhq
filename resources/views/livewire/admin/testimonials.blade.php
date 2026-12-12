<div>
    <div class="mb-5 flex items-center justify-between gap-3">
        <p class="text-sm text-slate-500">Shown in "What Our Clients Say" on the homepage. Only publish reviews you have consent to quote.</p>
        <button wire:click="create" class="a-btn shrink-0"><x-icon name="plus" class="size-4" /> Add review</button>
    </div>
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($items as $item)
            <div class="a-card flex flex-col p-6" wire:key="t-{{ $item->id }}">
                <p class="font-display text-lg leading-snug text-navy-900">&ldquo;{{ $item->quote }}&rdquo;</p>
                <p class="mt-4 text-sm font-bold text-slate-900">{{ $item->name }} <span class="font-normal text-slate-500">· {{ $item->source }}</span></p>
                <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-4">
                    <span class="a-badge {{ $item->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">{{ $item->is_published ? 'Published' : 'Hidden' }}</span>
                    <button wire:click="edit({{ $item->id }})" class="a-btn-light ml-auto !px-3 !py-1.5 !text-xs">Edit</button>
                    <button wire:click="delete({{ $item->id }})" wire:confirm="Delete this review?" class="a-btn-danger">Delete</button>
                </div>
            </div>
        @endforeach
    </div>

    @if ($open)
        <x-admin.modal :title="$editing ? 'Edit review' : 'Add review'">
            <form wire:submit="save" class="grid gap-4">
                <div><label class="a-label" for="t-quote">Quote</label><textarea id="t-quote" wire:model="form.quote" rows="4" class="a-input"></textarea>@error('form.quote')<p class="error">{{ $message }}</p>@enderror</div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="a-label" for="t-name">Name</label><input id="t-name" type="text" wire:model="form.name" class="a-input">@error('form.name')<p class="error">{{ $message }}</p>@enderror</div>
                    <div><label class="a-label" for="t-source">Source</label><input id="t-source" type="text" wire:model="form.source" class="a-input"></div>
                </div>
                <div class="flex items-center gap-6">
                    <div class="w-24"><label class="a-label" for="t-sort">Order</label><input id="t-sort" type="number" wire:model="form.sort" class="a-input"></div>
                    <label class="mt-5 flex items-center gap-2.5 text-sm font-semibold text-slate-700"><input type="checkbox" wire:model="form.is_published" class="size-4 accent-navy-900"> Published</label>
                </div>
                <div class="flex justify-end gap-2"><button type="button" wire:click="close" class="a-btn-light">Cancel</button><button type="submit" class="a-btn">Save</button></div>
            </form>
        </x-admin.modal>
    @endif
</div>
