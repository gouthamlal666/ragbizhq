<?php

namespace App\Livewire\Admin;

use App\Models\Enquiry;
use App\Models\Post;
use App\Models\Redirect;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        $live = Enquiry::where('source', '!=', 'wordpress');
        $start = now()->subDays(29)->startOfDay();

        $perDay = Enquiry::where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')->pluck('total', 'day');

        $days = collect(range(0, 29))->map(function ($i) use ($start, $perDay) {
            $date = $start->copy()->addDays($i);

            return ['date' => $date, 'total' => (int) ($perDay[$date->toDateString()] ?? 0)];
        });

        $last30 = Enquiry::where('created_at', '>=', $start)->count();
        $prev30 = Enquiry::whereBetween('created_at', [$start->copy()->subDays(30), $start])->count();
        $pages = \App\Models\SeoPage::get(['id', 'label', 'path', 'seo_score', 'status']);
        $scored = $pages->whereNotNull('seo_score');

        return view('livewire.admin.dashboard', [
            'stats' => [
                ['New enquiries', Enquiry::where('status', 'new')->count(), 'Waiting for a reply', 'inbox', route('admin.enquiries')],
                ['Last 30 days', $last30, 'Enquiries received', 'chat', route('admin.enquiries')],
                ['Pages', $pages->count(), $pages->where('status', 'draft')->count().' in draft', 'doc', route('admin.pages')],
                ['Blog & news posts', Post::whereIn('type', ['blog', 'news'])->where('is_published', true)->count(), 'Published', 'message', route('admin.posts')],
            ],
            'trend' => $prev30 ? (int) round(($last30 - $prev30) / $prev30 * 100) : null,
            'today' => Enquiry::where('created_at', '>=', now()->startOfDay())->count(),
            'seoAverage' => $scored->count() ? (int) round($scored->avg('seo_score')) : null,
            'seoWeak' => $scored->sortBy('seo_score')->take(4)->values(),
            'days' => $days,
            'maxDay' => max(1, $days->max('total')),
            'bySource' => Enquiry::selectRaw('source, COUNT(*) as total')->groupBy('source')->orderByDesc('total')->pluck('total', 'source'),
            'bySpace' => Enquiry::where('created_at', '>=', Carbon::now()->subDays(180))->whereNotNull('space_type')
                ->selectRaw('space_type, COUNT(*) as total')->groupBy('space_type')->orderByDesc('total')->limit(6)->pluck('total', 'space_type'),
            'recent' => Enquiry::latest()->take(7)->get(),
            'topRedirects' => Redirect::where('hits', '>', 0)->orderByDesc('hits')->take(5)->get(),
        ]);
    }
}
