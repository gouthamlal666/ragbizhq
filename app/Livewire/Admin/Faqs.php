<?php

namespace App\Livewire\Admin;

use App\Models\Faq;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;

#[Layout('components.layouts.admin')]
#[Title('FAQs')]
class Faqs extends Crud
{
    #[Url(except: 'home')]
    public string $page = 'home';

    public static function pages(): array
    {
        return ['home' => 'Homepage'] + collect(config('offices'))->map(fn ($o) => $o['label'])->all();
    }

    protected function model(): string
    {
        return Faq::class;
    }

    protected function blank(): array
    {
        return ['page' => $this->page, 'question' => '', 'answer' => '', 'sort' => (int) Faq::where('page', $this->page)->max('sort') + 1];
    }

    protected function formRules(): array
    {
        return [
            'page' => 'required|in:'.implode(',', array_keys(self::pages())),
            'question' => 'required|string|max:250',
            'answer' => 'required|string|max:3000',
            'sort' => 'required|integer|min:0|max:999',
        ];
    }

    public function render()
    {
        return view('livewire.admin.faqs', ['faqs' => Faq::where('page', $this->page)->orderBy('sort')->get(), 'pages' => self::pages()]);
    }
}
