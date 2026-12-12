<x-layouts.site :seo="$seo">
    <x-page-hero title="Contact Us" eyebrow="RAG Biz HQ" image="/images/space/reception.jpg" :crumbs="[['Contact Us', null]]">
        Call, WhatsApp or fill in the form. We'll come back to you with tour times and a written quote.
    </x-page-hero>

    <section class="py-24">
        <div class="container-site grid gap-12 lg:grid-cols-[0.85fr_1.15fr]">
            <div class="grid content-start gap-5">
                @foreach ([
                    ['pin', 'Address', e(setting('address'))],
                    ['train', 'Getting here', 'Business Bay Metro (Red Line) is about a nine-minute walk. There is parking at the building.'],
                    ['clock', 'Hours', '24/7 access for clients. Tours by appointment, early or late.'],
                    ['phone', 'Call us', '<a href="'.tel(setting('phone_landline')).'">'.e(setting('phone_landline')).'</a><br><a href="'.tel(setting('phone_mobile')).'">'.e(setting('phone_mobile')).'</a>'],
                    ['mail', 'Email us', '<a href="mailto:'.e(setting('email')).'">'.e(setting('email')).'</a>'],
                ] as [$icon, $label, $html])
                    <div class="flex gap-5 rounded-2xl border border-navy-900/10 bg-white p-6">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-navy-900 text-gold-300"><x-icon :name="$icon" /></span>
                        <div>
                            <p class="text-xs font-bold tracking-[0.2em] text-gold-700 uppercase">{{ $label }}</p>
                            <p class="mt-1.5 leading-relaxed font-medium text-navy-900 [&_a:hover]:text-gold-700">{!! $html !!}</p>
                        </div>
                    </div>
                @endforeach
                <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="btn w-full bg-[#25D366] !py-4 !text-base text-white hover:brightness-95"><x-icon name="whatsapp" class="size-5" /> WhatsApp {{ setting('phone_mobile') }}</a>
            </div>

            <div id="tour" class="rounded-3xl border border-navy-900/10 bg-white p-8 sm:p-11">
                <h2 class="h2">Book a Free Tour of RAG Biz HQ</h2>
                <p class="copy mt-4 mb-8 leading-relaxed text-ink/70">Tell us your team size and the space you have in mind. Private office, <a href="/closed-flexi">Closed Flexi</a>, <a href="/coworking-space">co-working</a> or <a href="/virtual-office">virtual office</a>, we'll show you around and send a quote.</p>
                <livewire:enquiry-form source="contact" />
            </div>
        </div>
    </section>

    <section aria-label="Map" class="h-[460px] bg-sand">
        <iframe title="RAG Biz HQ on Google Maps" src="https://www.google.com/maps?q={{ urlencode(setting('map_query')) }}&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="size-full border-0"></iframe>
    </section>
</x-layouts.site>
