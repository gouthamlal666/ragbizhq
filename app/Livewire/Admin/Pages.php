<?php

namespace App\Livewire\Admin;

use App\Models\Redirect;
use App\Models\SeoPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Pages')]
class Pages extends Component
{
    public string $search = '';

    public string $status = '';

    public bool $open = false;

    public string $title = '';

    public string $slug = '';

    public function create(): void
    {
        $this->resetValidation();
        $this->reset(['title', 'slug', 'slugTouched']);
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public bool $slugTouched = false;

    public function updatedSlug(): void
    {
        $this->slugTouched = true;
    }

    public function updatedTitle(string $value): void
    {
        if (! $this->slugTouched) {
            $this->slug = Str::slug($value);
        }
    }

    /** True when the address is free: no built-in page, admin area, redirect or other page uses it. */
    public static function pathIsFree(string $path, ?int $ignoreId = null): bool
    {
        if (SeoPage::where('path', $path)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            return false;
        }
        if (preg_match('#^/(admin|livewire|storage|build|images|vendor|up)(/|$)#', $path)) {
            return false;
        }
        try {
            return Route::getRoutes()->match(Request::create($path))->isFallback;
        } catch (\Throwable) {
            return true;
        }
    }

    public function store()
    {
        $this->slug = trim(Str::lower($this->slug), '/ ');
        $this->validate([
            'title' => 'required|string|min:2|max:150',
            'slug' => ['required', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*(?:\/[a-z0-9]+(?:-[a-z0-9]+)*)*$/'],
        ], ['slug.regex' => 'Use lowercase letters, numbers and hyphens only, for example "meeting-rooms".']);

        $path = '/'.$this->slug;
        if (! self::pathIsFree($path)) {
            $this->addError('slug', 'That address is already used by another page.');

            return null;
        }

        Redirect::where('from_path', $path)->delete(); // a real page now lives here

        $page = SeoPage::create([
            'key' => 'page-'.Str::lower(Str::random(10)),
            'label' => $this->title,
            'path' => $path,
            'type' => 'custom',
            'status' => 'draft',
            'seo_title' => Str::limit($this->title.' | RAG Biz HQ', 250, ''),
            'content' => SeoPage::EMPTY,
        ]);

        return $this->redirectRoute('admin.builder', $page);
    }

    public function delete(int $id): void
    {
        $page = SeoPage::findOrFail($id);
        if (! $page->isCustom()) {
            return; // built-in pages are part of the site's code
        }
        $page->delete();
        $this->dispatch('toast', message: 'Page deleted');
    }

    public function render()
    {
        $pages = SeoPage::query()
            ->when($this->search !== '', fn ($q) => $q->where(fn ($w) => $w->where('label', 'like', "%{$this->search}%")->orWhere('path', 'like', "%{$this->search}%")))
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->orderBy('id')->get();

        return view('livewire.admin.pages', ['pages' => $pages]);
    }
}
