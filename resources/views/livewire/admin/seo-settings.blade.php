<form wire:submit="save" class="grid max-w-3xl gap-6">
    <div class="a-card grid gap-4 p-6">
        <div><p class="font-bold text-slate-900">Tracking</p><p class="text-sm text-slate-500">Added to every public page. Leave a field empty to switch that tool off.</p></div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="a-label" for="ss-ga">Google Analytics 4 ID</label><input id="ss-ga" type="text" wire:model="form.seo_ga4_id" class="a-input" placeholder="G-XXXXXXXXXX">@error('form.seo_ga4_id')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="a-label" for="ss-gtm">Google Tag Manager ID</label><input id="ss-gtm" type="text" wire:model="form.seo_gtm_id" class="a-input" placeholder="GTM-XXXXXXX">@error('form.seo_gtm_id')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror</div>
        </div>
    </div>

    <div class="a-card grid gap-4 p-6">
        <div><p class="font-bold text-slate-900">Site verification</p><p class="text-sm text-slate-500">Proves to Google Search Console and Bing Webmaster Tools that you own the site.</p></div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="a-label" for="ss-gv">Google verification code</label><input id="ss-gv" type="text" wire:model="form.seo_google_verification" class="a-input">@error('form.seo_google_verification')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="a-label" for="ss-bv">Bing verification code</label><input id="ss-bv" type="text" wire:model="form.seo_bing_verification" class="a-input">@error('form.seo_bing_verification')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror</div>
        </div>
    </div>

    <div class="a-card grid gap-4 p-6">
        <div><p class="font-bold text-slate-900">Social sharing</p><p class="text-sm text-slate-500">The image shown when a page without its own sharing image is posted on WhatsApp, LinkedIn or Facebook.</p></div>
        <div class="flex flex-wrap items-center gap-3">
            <img src="{{ $form['seo_default_og_image'] ?: '/images/space/corridor.jpg' }}" alt="" class="h-16 w-28 rounded-lg border border-slate-200 object-cover">
            <input type="text" wire:model="form.seo_default_og_image" class="a-input min-w-0 flex-1" placeholder="/images/space/corridor.jpg" aria-label="Default sharing image">
            <label class="a-btn-light cursor-pointer">Upload<input type="file" wire:model="ogUpload" accept="image/jpeg,image/png,image/webp" class="sr-only"></label>
        </div>
        @error('form.seo_default_og_image')<p class="text-xs font-medium text-red-600">{{ $message }}</p>@enderror
        @error('ogUpload')<p class="text-xs font-medium text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="a-card grid gap-4 p-6">
        <div><p class="font-bold text-slate-900">Search engine access</p><p class="text-sm text-slate-500">See the live files: <a href="/robots.txt" target="_blank" class="font-semibold text-navy-900 underline">robots.txt</a> and <a href="/sitemap.xml" target="_blank" class="font-semibold text-navy-900 underline">sitemap.xml</a>.</p></div>
        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-red-200 bg-red-50/60 p-3.5"><input type="checkbox" wire:model="form.seo_noindex_site" class="mt-0.5 size-4 accent-red-600"><span><span class="block text-sm font-semibold text-slate-900">Hide the whole site from search engines</span><span class="text-xs text-slate-600">Use this only while the site is being tested. It adds “noindex” to every page and blocks crawlers in robots.txt.</span></span></label>
        <div><label class="a-label" for="ss-rx">Extra robots.txt rules <span class="font-normal text-slate-400">(optional, one per line)</span></label><textarea id="ss-rx" rows="3" wire:model="form.seo_robots_extra" class="a-input font-mono !text-xs" placeholder="Disallow: /some-folder" spellcheck="false"></textarea>@error('form.seo_robots_extra')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror</div>
    </div>

    <div><button type="submit" class="a-btn" wire:loading.attr="disabled">Save SEO settings</button></div>
</form>
