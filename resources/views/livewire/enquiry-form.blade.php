<div x-on:enquiry-invalid="setTimeout(() => $el.querySelector('[aria-invalid=true]')?.focus(), 120)" x-on:open-tour.window="$wire.source = $event.detail.source || 'tour'; $wire.sent = false; @if ($modal) $wire.space_type = $event.detail.interest || '' @endif">
    @if ($modal && $sent)
        <div class="py-10 text-center text-white" role="status">
            <span class="mx-auto grid size-16 place-items-center rounded-full bg-gold-400 text-navy-950"><x-icon name="send" class="size-7" /></span>
            <p class="mt-6 text-2xl font-extrabold tracking-tight uppercase">Thank you. We have your details.</p>
            <p class="mx-auto mt-3 max-w-sm text-sm leading-relaxed text-white/70">Our team will call you back shortly. Need us sooner? Call {{ setting('phone_landline') }}.</p>
            <button type="button" wire:click="$set('sent', false)" class="mt-6 cursor-pointer text-sm font-semibold text-gold-300 underline underline-offset-4">Send another enquiry</button>
        </div>
    @elseif ($modal)
        @php $id = $this->getId(); @endphp
        <form wire:submit="submit" class="lead-form grid gap-3.5" novalidate>
            <div>
                <label class="sr-only" for="lf-name-{{ $id }}">Your name</label>
                <div class="relative">
                    <x-icon name="user" class="lead-icon" />
                    <input id="lf-name-{{ $id }}" type="text" wire:model="name" aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" class="lead-field pl-11" autocomplete="name" placeholder="Your Name">
                </div>
                @error('name')<p class="lead-error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3">
                    <div>
                        <label class="sr-only" for="lf-dial-{{ $id }}">Country code</label>
                        <select id="lf-dial-{{ $id }}" wire:model="dial" class="lead-field" autocomplete="tel-country-code">
                            @foreach (\App\Livewire\EnquiryForm::DIAL_CODES as [$flag, $country, $code])
                                <option value="{{ $code }}" wire:key="dial-{{ $loop->index }}">{{ $flag }} {{ $code }} {{ $country }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="relative">
                        <label class="sr-only" for="lf-phone-{{ $id }}">Phone number</label>
                        <x-icon name="phone" class="lead-icon" />
                        <input id="lf-phone-{{ $id }}" type="tel" wire:model="phone" aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}" class="lead-field pl-11" autocomplete="tel-national" placeholder="Phone Number">
                    </div>
                </div>
                @error('phone')<p class="lead-error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="sr-only" for="lf-email-{{ $id }}">Email address</label>
                <div class="relative">
                    <x-icon name="mail" class="lead-icon" />
                    <input id="lf-email-{{ $id }}" type="email" wire:model="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" class="lead-field pl-11" autocomplete="email" placeholder="Email Address">
                </div>
                @error('email')<p class="lead-error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="sr-only" for="lf-interest-{{ $id }}">What are you looking for?</label>
                <div class="relative">
                    <x-icon name="building" class="lead-icon" />
                    <select id="lf-interest-{{ $id }}" wire:model="space_type" class="lead-field pl-11">
                        <option value="">What are you looking for?</option>
                        <optgroup label="Office space">
                            @foreach (\App\Livewire\EnquiryForm::SPACES as $option)<option>{{ $option }}</option>@endforeach
                        </optgroup>
                        <optgroup label="Business setup">
                            @foreach (\App\Livewire\EnquiryForm::SETUPS as $option)<option>{{ $option }}</option>@endforeach
                        </optgroup>
                    </select>
                </div>
            </div>
            <div>
                <label class="sr-only" for="lf-message-{{ $id }}">Message</label>
                <div class="relative">
                    <x-icon name="message" class="lead-icon !top-4 !translate-y-0" />
                    <textarea id="lf-message-{{ $id }}" wire:model="message" aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}" rows="3" class="lead-field pl-11" placeholder="Message"></textarea>
                </div>
                @error('message')<p class="lead-error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div class="absolute -left-[9999px]" aria-hidden="true">
                <label>Website <input type="text" wire:model="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <button type="submit" class="btn btn-gold cursor-pointer !px-10 !py-3.5 uppercase" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="submit">Submit</span>
                    <span wire:loading wire:target="submit">Sending…</span>
                    <x-icon name="arrow" class="size-4" />
                </button>
                <p class="text-xs text-white/50">By sending this form you agree to our <a href="/privacy-policy" class="underline">privacy policy</a>.</p>
            </div>
        </form>
    @elseif ($sent)
        <div class="rounded-2xl border border-gold-400/50 bg-white p-8 text-center" role="status">
            <span class="mx-auto grid size-14 place-items-center rounded-full bg-navy-900 text-gold-300"><x-icon name="send" class="size-6" /></span>
            <p class="display mt-5 text-2xl text-navy-900">Thank you. We have your details.</p>
            <p class="mt-2 text-sm leading-relaxed text-ink/70">Our team will come back to you with tour times and a written quote. Need us sooner? Call {{ setting('phone_landline') }}.</p>
            <button type="button" wire:click="$set('sent', false)" class="link mt-5 cursor-pointer text-sm">Send another enquiry</button>
        </div>
    @else
        <form wire:submit="submit" class="grid gap-4 sm:grid-cols-2" novalidate>
            <div class="sm:col-span-2">
                <label class="label" for="ef-name-{{ $this->getId() }}">Full name</label>
                <input id="ef-name-{{ $this->getId() }}" type="text" wire:model="name" aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" class="field" autocomplete="name" placeholder="Your name">
                @error('name')<p class="error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="ef-email-{{ $this->getId() }}">Email</label>
                <input id="ef-email-{{ $this->getId() }}" type="email" wire:model="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" class="field" autocomplete="email" placeholder="you@company.com">
                @error('email')<p class="error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="ef-phone-{{ $this->getId() }}">Phone</label>
                <input id="ef-phone-{{ $this->getId() }}" type="tel" wire:model="phone" aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}" class="field" autocomplete="tel" placeholder="+971 5x xxx xxxx">
                @error('phone')<p class="error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="ef-space-{{ $this->getId() }}">Space you have in mind</label>
                <select id="ef-space-{{ $this->getId() }}" wire:model="space_type" class="field">
                    <option value="">Select a space</option>
                    @foreach (\App\Livewire\EnquiryForm::SPACES as $option)<option>{{ $option }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="label" for="ef-team-{{ $this->getId() }}">Team size</label>
                <select id="ef-team-{{ $this->getId() }}" wire:model="team_size" class="field">
                    <option value="">Select team size</option>
                    @foreach (\App\Livewire\EnquiryForm::TEAM_SIZES as $option)<option>{{ $option }}</option>@endforeach
                </select>
            </div>
            @unless ($modal)
                <div class="sm:col-span-2">
                    <label class="label" for="ef-company-{{ $this->getId() }}">Company <span class="font-medium normal-case tracking-normal text-ink/40">(optional)</span></label>
                    <input id="ef-company-{{ $this->getId() }}" type="text" wire:model="company" aria-invalid="{{ $errors->has('company') ? 'true' : 'false' }}" class="field" autocomplete="organization">
                </div>
            @endunless
            <div class="sm:col-span-2">
                <label class="label" for="ef-message-{{ $this->getId() }}">Anything else? <span class="font-medium normal-case tracking-normal text-ink/40">(optional)</span></label>
                <textarea id="ef-message-{{ $this->getId() }}" wire:model="message" aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}" rows="{{ $modal ? 2 : 4 }}" class="field" placeholder="The hours you keep, when you want to move in, a good time for a tour"></textarea>
                @error('message')<p class="error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div class="absolute -left-[9999px]" aria-hidden="true">
                <label>Website <input type="text" wire:model="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <div class="flex flex-col gap-3 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between">
                <button type="submit" class="btn-navy !px-8 !py-3.5" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="submit">Send enquiry</span>
                    <span wire:loading wire:target="submit">Sending…</span>
                    <x-icon name="arrow" class="size-4" />
                </button>
                <p class="text-xs text-ink/50">By sending this form you agree to our <a href="/privacy-policy" class="underline">privacy policy</a>.</p>
            </div>
        </form>
    @endif
</div>
