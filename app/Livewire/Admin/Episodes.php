<?php

namespace App\Livewire\Admin;

use App\Models\Episode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.admin')]
#[Title('Podcast')]
class Episodes extends Crud
{
    protected function model(): string
    {
        return Episode::class;
    }

    protected function blank(): array
    {
        $next = (int) Episode::max('number') + 1;

        return ['number' => $next, 'slug' => "episode-{$next}", 'title' => '', 'card_title' => '', 'card_text' => '', 'intro' => '', 'topics' => '', 'why_text' => '', 'video_id' => '', 'seo_title' => '', 'meta_description' => '', 'focus_keyword' => '', 'is_published' => true];
    }

    protected function fillFrom(Model $record): array
    {
        $data = parent::fillFrom($record);
        $data['topics'] = implode("\n", $record->topics ?? []);

        return array_map(fn ($v) => $v ?? '', $data);
    }

    protected function formRules(): array
    {
        return [
            'number' => 'required|integer|min:1|max:9999',
            'slug' => ['required', 'alpha_dash', 'max:120', Rule::unique('episodes', 'slug')->ignore($this->editing)],
            'title' => 'required|string|max:250',
            'card_title' => 'required|string|max:250',
            'card_text' => 'nullable|string|max:500',
            'intro' => 'nullable|string|max:3000',
            'topics' => 'nullable|string|max:3000',
            'why_text' => 'nullable|string|max:3000',
            'video_id' => ['required', 'string', 'max:32', 'regex:/^[A-Za-z0-9_\-]+$/'],
            'seo_title' => 'nullable|string|max:250',
            'meta_description' => 'nullable|string|max:500',
            'focus_keyword' => 'nullable|string|max:250',
            'is_published' => 'boolean',
        ];
    }

    protected function prepare(array $data): array
    {
        $data['topics'] = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $data['topics']))));

        return $data;
    }

    public function render()
    {
        return view('livewire.admin.episodes', ['episodes' => Episode::orderBy('number')->get()]);
    }
}
