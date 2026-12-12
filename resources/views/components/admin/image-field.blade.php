@props(['model', 'target', 'value' => '', 'photos' => [], 'label' => 'Photo'])
<div>
    <span class="a-label">{{ $label }}</span>
    <div class="flex items-center gap-2">
        @if ($value)<img src="{{ $value }}" alt="" class="size-11 shrink-0 rounded-lg border border-slate-200 object-cover">@endif
        <input type="text" wire:model.live.debounce.600ms="{{ $model }}" class="a-input min-w-0 flex-1 !text-xs" placeholder="/images/… or https://…" aria-label="{{ $label }} address">
        <label class="a-btn-light shrink-0 cursor-pointer !px-3 !text-xs" title="Upload a photo">Upload
            <input type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" x-on:change="$wire.set('uploadTarget', '{{ $target }}', false); $wire.upload('upload', $event.target.files[0]); $event.target.value = ''">
        </label>
    </div>
    @if ($photos)
        <details class="mt-1.5">
            <summary class="cursor-pointer text-[11px] font-semibold text-slate-500 hover:text-navy-900">Pick from the site's photos</summary>
            <div class="mt-2 grid grid-cols-4 gap-1.5">
                @foreach ($photos as $photo)
                    <button type="button" wire:click="$set('{{ $model }}', '{{ $photo }}')" class="cursor-pointer overflow-hidden rounded-md border-2 {{ $value === $photo ? 'border-gold-500' : 'border-transparent hover:border-slate-300' }}"><img src="{{ $photo }}" alt="{{ basename($photo, '.jpg') }}" loading="lazy" class="aspect-square w-full object-cover"></button>
                @endforeach
            </div>
        </details>
    @endif
</div>
