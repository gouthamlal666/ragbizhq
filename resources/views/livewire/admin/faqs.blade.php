<div>
    <div class="mb-5 flex flex-wrap items-center gap-3">
        <div class="flex flex-wrap rounded-lg border border-slate-300 bg-white p-1 text-sm font-semibold">
            @foreach ($pages as $key => $label)
                <button wire:click="$set('page', '{{ $key }}')" class="cursor-pointer rounded-md px-3 py-1.5 {{ $page === $key ? 'bg-navy-900 text-white' : 'text-slate-600' }}">{{ $label }}</button>
            @endforeach
        </div>
        <button wire:click="create" class="a-btn ml-auto"><x-icon name="plus" class="size-4" /> Add question</button>
    </div>
    <p class="mb-4 text-sm text-slate-500">These questions appear on the page and in its FAQPage schema for Google.</p>
    <div class="grid gap-3">
        @forelse ($faqs as $faq)
            <div class="a-card flex items-start gap-4 p-5" wire:key="faq-{{ $faq->id }}">
                <span class="grid size-8 shrink-0 place-items-center rounded-full bg-slate-100 text-xs font-bold text-slate-600">{{ $faq->sort }}</span>
                <div class="min-w-0 flex-1"><p class="font-semibold text-slate-900">{{ $faq->question }}</p><p class="mt-1 text-sm text-slate-600">{{ strip_tags($faq->answer) }}</p></div>
                <div class="flex shrink-0 gap-1"><button wire:click="edit({{ $faq->id }})" class="a-btn-light !px-3 !py-1.5 !text-xs">Edit</button><button wire:click="delete({{ $faq->id }})" wire:confirm="Delete this question?" class="a-btn-danger">Delete</button></div>
            </div>
        @empty
            <div class="a-card p-10 text-center text-slate-500">No questions on this page yet.</div>
        @endforelse
    </div>

    @if ($open)
        <x-admin.modal :title="$editing ? 'Edit question' : 'Add question'">
            <form wire:submit="save" class="grid gap-4">
                <div class="grid grid-cols-[1fr_100px] gap-4">
                    <div><label class="a-label" for="faq-page">Page</label><select id="faq-page" wire:model="form.page" class="a-input">@foreach ($pages as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select></div>
                    <div><label class="a-label" for="faq-sort">Order</label><input id="faq-sort" type="number" wire:model="form.sort" class="a-input">@error('form.sort')<p class="error">{{ $message }}</p>@enderror</div>
                </div>
                <div><label class="a-label" for="faq-q">Question</label><input id="faq-q" type="text" wire:model="form.question" class="a-input">@error('form.question')<p class="error">{{ $message }}</p>@enderror</div>
                <div><label class="a-label" for="faq-a">Answer (links can use HTML)</label><textarea id="faq-a" wire:model="form.answer" rows="5" class="a-input"></textarea>@error('form.answer')<p class="error">{{ $message }}</p>@enderror</div>
                <div class="flex justify-end gap-2"><button type="button" wire:click="close" class="a-btn-light">Cancel</button><button type="submit" class="a-btn">Save</button></div>
            </form>
        </x-admin.modal>
    @endif
</div>
