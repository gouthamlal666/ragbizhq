<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
#[Title('SEO settings')]
class SeoSettings extends Component
{
    use WithFileUploads;

    public array $form = [];

    public $ogUpload = null;

    private const KEYS = ['seo_ga4_id', 'seo_gtm_id', 'seo_google_verification', 'seo_bing_verification', 'seo_default_og_image', 'seo_robots_extra'];

    public function mount(): void
    {
        foreach (self::KEYS as $key) {
            $this->form[$key] = (string) Setting::get($key, '');
        }
        $this->form['seo_noindex_site'] = Setting::get('seo_noindex_site') === '1';
    }

    public function updatedOgUpload(): void
    {
        $this->validate(['ogUpload' => 'image|mimes:jpg,jpeg,png,webp|max:4096']);
        $this->form['seo_default_og_image'] = '/storage/'.$this->ogUpload->store('pages', 'public');
        $this->ogUpload = null;
    }

    public function save(): void
    {
        $data = $this->validate([
            'form.seo_ga4_id' => ['nullable', 'regex:/^G-[A-Z0-9]{4,20}$/'],
            'form.seo_gtm_id' => ['nullable', 'regex:/^GTM-[A-Z0-9]{4,12}$/'],
            'form.seo_google_verification' => ['nullable', 'regex:/^[A-Za-z0-9_\-]{10,100}$/'],
            'form.seo_bing_verification' => ['nullable', 'regex:/^[A-Za-z0-9]{10,64}$/'],
            'form.seo_default_og_image' => ['nullable', 'string', 'max:500', 'regex:/^(\/|https:\/\/)/'],
            'form.seo_robots_extra' => ['nullable', 'string', 'max:2000', 'regex:/^(\s*((User-agent|Allow|Disallow|Crawl-delay)\s*:[^\n]*|#[^\n]*)?\s*(\n|$))*$/i'],
            'form.seo_noindex_site' => 'boolean',
        ], [
            'form.seo_ga4_id.regex' => 'A Google Analytics 4 ID looks like G-AB12CD34EF.',
            'form.seo_gtm_id.regex' => 'A Tag Manager ID looks like GTM-AB12CD3.',
            'form.seo_google_verification.regex' => 'Paste only the code from the content="…" part of the Google tag.',
            'form.seo_bing_verification.regex' => 'Paste only the code from the content="…" part of the Bing tag.',
            'form.seo_default_og_image.regex' => 'Use an uploaded image, a path starting with / or an https link.',
            'form.seo_robots_extra.regex' => 'Each line must start with User-agent:, Allow:, Disallow:, Crawl-delay: or #.',
        ])['form'];

        foreach (self::KEYS as $key) {
            Setting::put($key, trim((string) ($data[$key] ?? '')));
        }
        Setting::put('seo_noindex_site', ($data['seo_noindex_site'] ?? false) ? '1' : '0');

        $this->dispatch('toast', message: 'SEO settings saved');
    }

    public function render()
    {
        return view('livewire.admin.seo-settings');
    }
}
