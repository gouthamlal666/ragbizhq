<?php

namespace App\Livewire\Admin;

use App\Models\Enquiry;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[Title('Enquiries')]
class Enquiries extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    #[Url(except: '')]
    public string $source = '';

    public ?int $viewing = null;

    public string $notes = '';

    public function updated($property): void
    {
        if (in_array($property, ['search', 'status', 'source'], true)) {
            $this->resetPage();
        }
    }

    public static function filtered(string $search, string $status, string $source): Builder
    {
        return Enquiry::query()
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($source !== '', fn ($q) => $q->where('source', $source))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('company', 'like', "%{$search}%")
                ->orWhere('message', 'like', "%{$search}%")))
            ->latest();
    }

    public function open(int $id): void
    {
        $this->viewing = $id;
        $this->notes = (string) Enquiry::findOrFail($id)->notes;
    }

    public function close(): void
    {
        $this->viewing = null;
    }

    public function setStatus(int $id, string $status): void
    {
        abort_unless(array_key_exists($status, Enquiry::STATUSES), 422);
        Enquiry::findOrFail($id)->update(['status' => $status]);
        $this->dispatch('toast', message: 'Marked as '.strtolower(Enquiry::STATUSES[$status]));
    }

    public function saveNotes(): void
    {
        $this->validate(['notes' => 'nullable|string|max:5000']);
        Enquiry::findOrFail($this->viewing)->update(['notes' => $this->notes ?: null]);
        $this->dispatch('toast', message: 'Notes saved');
    }

    public function delete(int $id): void
    {
        Enquiry::findOrFail($id)->delete();
        $this->viewing = null;
        $this->dispatch('toast', message: 'Enquiry deleted');
    }

    public function render()
    {
        return view('livewire.admin.enquiries', [
            'enquiries' => self::filtered($this->search, $this->status, $this->source)->paginate(20),
            'current' => $this->viewing ? Enquiry::find($this->viewing) : null,
            'counts' => Enquiry::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }
}
