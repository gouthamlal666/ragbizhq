<?php

namespace App\Livewire\Admin;

use App\Models\TourScene;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
#[Title('360 View')]
class TourScenes extends Crud
{
    use WithFileUploads;

    public $upload = null;

    protected function model(): string
    {
        return TourScene::class;
    }

    protected function blank(): array
    {
        return ['title' => '', 'image' => '', 'sort' => (int) TourScene::max('sort') + 1, 'is_published' => true];
    }

    protected function formRules(): array
    {
        return [
            'title' => 'required|string|max:120',
            'image' => 'nullable|string|max:250',
            'sort' => 'required|integer|min:0|max:999',
            'is_published' => 'boolean',
        ];
    }

    public function create(): void
    {
        $this->upload = null;
        parent::create();
    }

    public function edit(int $id): void
    {
        $this->upload = null;
        parent::edit($id);
    }

    protected function prepare(array $data): array
    {
        if ($this->upload) {
            $this->validate(['upload' => 'image|mimes:jpg,jpeg,png,webp|max:12288'], [], ['upload' => 'panorama']);
            $data['image'] = '/storage/'.$this->upload->store('tour', 'public');
        }

        if (empty($data['image'])) {
            throw ValidationException::withMessages(['upload' => 'Upload a 360° panorama image.']);
        }

        return $data;
    }

    protected function afterChange(): void
    {
        $this->upload = null;
    }

    public function render()
    {
        return view('livewire.admin.tour-scenes', ['items' => TourScene::orderBy('sort')->get()]);
    }
}
