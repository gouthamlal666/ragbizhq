<?php

namespace App\Livewire\Admin;

use App\Models\Redirect;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.admin')]
#[Title('Redirects')]
class Redirects extends Crud
{
    protected function model(): string
    {
        return Redirect::class;
    }

    protected function blank(): array
    {
        return ['from_path' => '', 'to_url' => '', 'status_code' => 301];
    }

    protected function formRules(): array
    {
        $this->form['from_path'] = '/'.trim(parse_url(trim((string) $this->form['from_path']), PHP_URL_PATH) ?? '', '/');

        return [
            'from_path' => ['required', 'string', 'max:250', 'not_in:/,/admin', Rule::unique('redirects', 'from_path')->ignore($this->editing)],
            'to_url' => ['required', 'string', 'max:500', 'regex:#^(/(?!/)|https?://)\S*$#', 'different:form.from_path'],
            'status_code' => 'required|in:301,302',
        ];
    }

    public function render()
    {
        return view('livewire.admin.redirects', ['redirects' => Redirect::orderBy('from_path')->get()]);
    }
}
