<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BlogIndex extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    public function updatedSearch(): void
    {
        $this->search = mb_substr($this->search, 0, 80);
        $this->resetPage();
    }

    public function render()
    {
        $this->search = mb_substr($this->search, 0, 80); // also covers a long ?q= typed into the address bar
        $like = '%'.addcslashes($this->search, '%_\\').'%';
        $posts = Post::ofType('blog')->published()
            ->when($this->search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', $like)
                ->orWhere('excerpt', 'like', $like)))
            ->latest('published_at')
            ->paginate(9);

        return view('livewire.blog-index', ['posts' => $posts]);
    }
}
