<?php

namespace App\Livewire\Admin;

use App\Models\Post;
use App\Models\Redirect;
use App\Models\SeoPage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('SEO audit')]
class SeoAudit extends Component
{
    public function storeScore(int $id, int $score, array $issues): void
    {
        $page = SeoPage::findOrFail($id);
        SeoPage::withoutTimestamps(fn () => $page->update([
            'seo_score' => max(0, min(100, $score)),
            'seo_issues' => array_slice(array_map(fn ($i) => ['level' => (string) ($i['level'] ?? ''), 'text' => Str::limit((string) ($i['text'] ?? ''), 200)], $issues), 0, 30),
        ]));
    }

    public function render()
    {
        $pages = SeoPage::orderBy('id')->get();
        $scored = $pages->whereNotNull('seo_score');

        return view('livewire.admin.seo-audit', [
            'pages' => $pages,
            'average' => $scored->count() ? (int) round($scored->avg('seo_score')) : null,
            'errors' => $pages->sum(fn ($p) => collect($p->seo_issues)->where('level', 'error')->count()),
            'warnings' => $pages->sum(fn ($p) => collect($p->seo_issues)->where('level', 'warning')->count()),
            'noindex' => $pages->where('robots_index', false)->count(),
            'postsMissing' => Post::whereIn('type', ['blog', 'news'])->where(fn ($q) => $q->whereNull('meta_description')->orWhere('meta_description', ''))->count(),
            'redirects' => Redirect::count(),
        ]);
    }
}
