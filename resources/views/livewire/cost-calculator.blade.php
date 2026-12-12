<div class="overflow-hidden rounded-3xl border border-white/10 bg-white/[0.04] backdrop-blur">
    @if ($sent)
        <div class="p-10 text-center sm:p-14" role="status">
            <span class="mx-auto grid size-16 place-items-center rounded-full bg-gold-400 text-navy-950"><x-icon name="send" class="size-7" /></span>
            <p class="display mt-6 text-3xl text-white">Thank you for using our Cost Calculator.</p>
            <p class="mx-auto mt-3 max-w-md text-white/70">Our business setup team will email you a cost estimate that fits your answers.</p>
            <button type="button" wire:click="restart" class="btn-ghost mt-7">Start again</button>
        </div>
    @else
        {{-- Progress --}}
        <ol class="grid grid-cols-6 border-b border-white/10 text-[11px] font-bold tracking-wider uppercase">
            @foreach (\App\Livewire\CostCalculator::STEPS as $i => $label)
                <li class="relative px-2 py-4 text-center {{ $step === $i + 1 ? 'text-gold-300' : ($step > $i + 1 ? 'text-white/70' : 'text-white/30') }}">
                    <span class="mx-auto mb-1.5 grid size-7 place-items-center rounded-full border text-xs {{ $step === $i + 1 ? 'border-gold-400 bg-gold-400 text-navy-950' : ($step > $i + 1 ? 'border-white/40' : 'border-white/15') }}">
                        {{ $i + 1 }}
                    </span>
                    <span class="hidden lg:block">{{ $label }}</span>
                </li>
            @endforeach
        </ol>

        <div class="p-7 sm:p-10">
            <p class="text-xs font-bold tracking-[0.25em] text-gold-400 uppercase">Step {{ $step }} of 6</p>

            @if ($step === 1)
                <p class="display mt-3 text-2xl text-white sm:text-3xl">Which business activity are you looking for?</p>
                <div class="mt-6 max-w-md">
                    <label for="calc-activity" class="sr-only">Business activity</label>
                    <select id="calc-activity" wire:model="activity" class="field">
                        <option value="">Select a business activity</option>
                        @foreach (\App\Livewire\CostCalculator::ACTIVITIES as $option)<option>{{ $option }}</option>@endforeach
                    </select>
                    @error('activity')<p class="mt-2 text-xs font-medium text-red-300">{{ $message }}</p>@enderror
                </div>
            @elseif ($step <= 5)
                @php
                    [$field, $options] = \App\Livewire\CostCalculator::OPTIONS[$step];
                    $questions = [2 => 'Which jurisdiction do you have in mind?', 3 => 'How many owners will be involved?', 4 => 'How many visas will you need?', 5 => 'Which office space suits you?'];
                @endphp
                <p class="display mt-3 text-2xl text-white sm:text-3xl">{{ $questions[$step] }}</p>
                <div class="mt-6 flex flex-wrap gap-3" role="radiogroup" aria-label="{{ $questions[$step] }}">
                    @foreach ($options as $option)
                        <button type="button" role="radio" aria-checked="{{ $this->{$field} === $option ? 'true' : 'false' }}" wire:click="choose('{{ $field }}', '{{ $option }}')"
                            class="cursor-pointer rounded-full border px-6 py-3 text-sm font-semibold transition {{ $this->{$field} === $option ? 'border-gold-400 bg-gold-400 text-navy-950' : 'border-white/25 text-white hover:border-gold-300 hover:text-gold-300' }}">{{ $option }}</button>
                    @endforeach
                </div>
                @error($field)<p class="mt-3 text-xs font-medium text-red-300">{{ $message }}</p>@enderror
            @else
                <p class="display mt-3 text-2xl text-white sm:text-3xl">Where should we send your estimate?</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="calc-name" class="label !text-white/60">Full name</label>
                        <input id="calc-name" type="text" wire:model="name" class="field" autocomplete="name">
                        @error('name')<p class="mt-1 text-xs font-medium text-red-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="calc-business" class="label !text-white/60">Business name (optional)</label>
                        <input id="calc-business" type="text" wire:model="business_name" class="field" autocomplete="organization">
                    </div>
                    <div>
                        <label for="calc-email" class="label !text-white/60">Email</label>
                        <input id="calc-email" type="email" wire:model="email" class="field" autocomplete="email">
                        @error('email')<p class="mt-1 text-xs font-medium text-red-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="calc-phone" class="label !text-white/60">Phone</label>
                        <input id="calc-phone" type="tel" wire:model="phone" class="field" autocomplete="tel">
                        @error('phone')<p class="mt-1 text-xs font-medium text-red-300">{{ $message }}</p>@enderror
                    </div>
                    <div class="absolute -left-[9999px]" aria-hidden="true"><label>Website <input type="text" wire:model="website" tabindex="-1" autocomplete="off"></label></div>
                </div>
            @endif

            <div class="mt-9 flex items-center justify-between border-t border-white/10 pt-6">
                <button type="button" wire:click="back" class="-ml-2 min-h-11 cursor-pointer px-2 text-sm font-semibold text-white/60 transition hover:text-white {{ $step === 1 ? 'invisible' : '' }}">&larr; Previous</button>
                @if ($step < 6)
                    <button type="button" wire:click="next" class="btn-gold">Next <x-icon name="arrow" class="size-4" /></button>
                @else
                    <button type="button" wire:click="submit" wire:loading.attr="disabled" class="btn-gold">Get my estimate <x-icon name="arrow" class="size-4" /></button>
                @endif
            </div>
        </div>
    @endif
</div>
