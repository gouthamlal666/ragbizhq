<?php

namespace App\Livewire\Admin;

use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[Title('Blog & News')]
class Posts extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $type = '';

    #[Url(except: '')]
    public string $search = '';

    public function updated(): void
    {
        $this->resetPage();
    }

    public function toggle(int $id): void
    {
        $post = Post::findOrFail($id);
        $post->update(['is_published' => ! $post->is_published]);
        $this->dispatch('toast', message: $post->is_published ? 'Published' : 'Moved to draft');
    }

    public function delete(int $id): void
    {
        Post::findOrFail($id)->delete();
        $this->dispatch('toast', message: 'Post deleted');
    }

    public function render()
    {
        return view('livewire.admin.posts', [
            'posts' => Post::query()
                ->when($this->type !== '', fn ($q) => $q->where('type', $this->type))
                ->when($this->search !== '', fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
                ->latest('published_at')->paginate(15),
        ]);
    }
}
