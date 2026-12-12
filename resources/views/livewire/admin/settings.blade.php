<form wire:submit="save" class="grid max-w-3xl gap-6">
    @foreach (\App\Livewire\Admin\Settings::FIELDS as $group => $fields)
        <div class="a-card p-6">
            <h2 class="font-bold text-navy-900">{{ $group }}</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                @foreach ($fields as $key => [$label])
                    <div class="{{ in_array($key, ['address', 'map_query', 'google_reviews_url', 'leaders_video_ids', 'youtube_channel']) ? 'sm:col-span-2' : '' }}">
                        <label class="a-label" for="set-{{ $key }}">{{ $label }}</label>
                        <input id="set-{{ $key }}" type="text" wire:model="form.{{ $key }}" class="a-input">
                        @error("form.{$key}")<p class="error">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
    <div><button type="submit" class="a-btn" wire:loading.attr="disabled">Save settings</button></div>
</form>
