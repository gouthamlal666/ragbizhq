@props(['title', 'wide' => false])
<div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-label="{{ $title }}" x-data @keydown.escape.window="$wire.close()">
    <div class="fixed inset-0 bg-navy-950/60" wire:click="close"></div>
    <div class="relative mx-auto my-8 w-[94%] {{ $wide ? 'max-w-3xl' : 'max-w-xl' }} rounded-2xl bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <h2 class="font-display text-xl text-navy-900">{{ $title }}</h2>
            <button type="button" wire:click="close" class="grid size-9 cursor-pointer place-items-center rounded-lg text-slate-500 hover:bg-slate-100" aria-label="Close"><x-icon name="x" class="size-4" /></button>
        </div>
        <div class="p-6">{{ $slot }}</div>
    </div>
</div>
