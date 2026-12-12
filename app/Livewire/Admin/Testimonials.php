<?php

namespace App\Livewire\Admin;

use App\Models\Testimonial;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.admin')]
#[Title('Reviews')]
class Testimonials extends Crud
{
    protected function model(): string
    {
        return Testimonial::class;
    }

    protected function blank(): array
    {
        return ['name' => '', 'quote' => '', 'source' => 'Google review', 'sort' => (int) Testimonial::max('sort') + 1, 'is_published' => true];
    }

    protected function formRules(): array
    {
        return [
            'name' => 'required|string|max:120',
            'quote' => 'required|string|max:600',
            'source' => 'required|string|max:120',
            'sort' => 'required|integer|min:0|max:999',
            'is_published' => 'boolean',
        ];
    }

    public function render()
    {
        return view('livewire.admin.testimonials', ['items' => Testimonial::orderBy('sort')->get()]);
    }
}
