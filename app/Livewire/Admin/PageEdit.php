<?php

namespace App\Livewire\Admin;

use App\Models\Redirect;
use App\Models\SeoPage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
#[Title('Edit page')]
class PageEdit extends Component
{
    use WithFileUploads;

    public SeoPage $page;

    public array $form = [];

    public $ogUpload = null;

    public function mount(SeoPage $page): void
    {
        $this->page = $page;
        $this->form = [
            'label' => $page->label,
            'slug' => ltrim($page->path, '/'),
            'status' => $page->status,
            'seo_title' => (string) $page->seo_title,
            'meta_description' => (string) $page->meta_description,
            'focus_keyword' => (string) $page->focus_keyword,
            'keywords' => (string) $page->keywords,
            'canonical_url' => (string) $page->canonical_url,
            'robots_index' => $page->robots_index,
            'in_sitemap' => $page->in_sitemap,
            'og_title' => (string) $page->og_title,
            'og_description' => (string) $page->og_description,
            'og_image' => (string) $page->og_image,
        ];
    }

    public function updatedOgUpload(): void
    {
        $this->validate(['ogUpload' => 'image|mimes:jpg,jpeg,png,webp|max:4096']);
        $this->form['og_image'] = '/storage/'.$this->ogUpload->store('pages', 'public');
        $this->ogUpload = null;
    }

    public function save(): void
    {
        $custom = $this->page->isCustom();
        $this->form['slug'] = trim(Str::lower((string) $this->form['slug']), '/ ');

        $rules = [
            'form.label' => 'required|string|min:2|max:150',
            'form.seo_title' => 'required|string|max:250',
            'form.meta_description' => 'nullable|string|max:500',
            'form.focus_keyword' => 'nullable|string|max:250',
            'form.keywords' => 'nullable|string|max:1000',
            'form.canonical_url' => 'nullable|url|max:500',
            'form.robots_index' => 'boolean',
            'form.in_sitemap' => 'boolean',
            'form.og_title' => 'nullable|string|max:250',
            'form.og_description' => 'nullable|string|max:500',
            'form.og_image' => ['nullable', 'string', 'max:500', 'regex:/^(\/|https:\/\/)/'],
        ];
        if ($custom) {
            $rules['form.slug'] = ['required', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*(?:\/[a-z0-9]+(?:-[a-z0-9]+)*)*$/'];
            $rules['form.status'] = 'required|in:published,draft';
        }
        $names = collect($rules)->keys()->mapWithKeys(fn ($k) => [$k => str_replace('_', ' ', substr($k, 5))])->all();
        $data = $this->validate($rules, ['form.slug.regex' => 'Use lowercase letters, numbers and hyphens only.', 'form.og_image.regex' => 'Use an uploaded image, a path starting with / or an https link.'], $names)['form'];

        if ($custom) {
            $path = '/'.$data['slug'];
            if ($path !== $this->page->path) {
                if (! Pages::pathIsFree($path, $this->page->id)) {
                    $this->addError('form.slug', 'That address is already used by another page.');

                    return;
                }
                // Keep old links and Google results working.
                Redirect::where('from_path', $path)->delete();
                Redirect::updateOrCreate(['from_path' => $this->page->path], ['to_url' => $path, 'status_code' => 301]);
                $data['path'] = $path;
            }
        } else {
            unset($data['status']);
        }
        unset($data['slug']);

        $this->page->update($data);
        $this->dispatch('toast', message: 'Page saved');
        $this->dispatch('seo-recheck');
    }

    public function storeScore(int $score, array $issues): void
    {
        SeoPage::withoutTimestamps(fn () => $this->page->update(['seo_score' => max(0, min(100, $score)), 'seo_issues' => array_slice(array_map(fn ($i) => ['level' => (string) ($i['level'] ?? ''), 'text' => Str::limit((string) ($i['text'] ?? ''), 200)], $issues), 0, 30)]));
    }

    public function render()
    {
        return view('livewire.admin.page-edit');
    }
}
