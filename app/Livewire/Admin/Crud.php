<?php

namespace App\Livewire\Admin;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

/** Shared open / save / delete behaviour for the small admin lists that edit in a modal. */
abstract class Crud extends Component
{
    public bool $open = false;

    public ?int $editing = null;

    public array $form = [];

    /** @return class-string<Model> */
    abstract protected function model(): string;

    abstract protected function blank(): array;

    abstract protected function formRules(): array;

    protected function prepare(array $data): array
    {
        return $data;
    }

    protected function fillFrom(Model $record): array
    {
        return array_intersect_key($record->toArray(), $this->blank());
    }

    public function create(): void
    {
        $this->resetValidation();
        $this->editing = null;
        $this->form = $this->blank();
        $this->open = true;
    }

    public function edit(int $id): void
    {
        $this->resetValidation();
        $this->editing = $id;
        $this->form = array_merge($this->blank(), $this->fillFrom($this->model()::findOrFail($id)));
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function save(): void
    {
        $rules = [];
        foreach ($this->formRules() as $field => $rule) {
            $rules["form.{$field}"] = $rule;
        }
        $names = [];
        foreach (array_keys($rules) as $key) {
            $names[$key] = str_replace('_', ' ', substr($key, 5));
        }

        $data = $this->prepare($this->validate($rules, [], $names)['form']);

        $this->editing
            ? $this->model()::findOrFail($this->editing)->update($data)
            : $this->model()::create($data);

        $this->afterChange();
        $this->open = false;
        $this->dispatch('toast', message: 'Saved');
    }

    public function delete(int $id): void
    {
        $this->model()::findOrFail($id)->delete();
        $this->afterChange();
        $this->dispatch('toast', message: 'Deleted');
    }

    protected function afterChange(): void {}
}
