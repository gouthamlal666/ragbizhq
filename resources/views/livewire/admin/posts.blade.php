<div>
    @if (session("saved"))<p class="mb-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800" role="status">{{ session("saved") }}</p>@endif
    <div class="mb-5 flex flex-wrap items-center gap-3">
        <div class="flex rounded-lg border border-slate-300 bg-white p-1 text-sm font-semibold">
            @foreach (['' => 'All', 'blog' => 'Blog', 'news' => 'News', 'page' => 'Legal pages'] as $key => $label)
                <button wire:click="$set('type', '{{ $key }}')" class="cursor-pointer rounded-md px-3 py-1.5 {{ $type === $key ? 'bg-navy-900 text-white' : 'text-slate-600' }}">{{ $label }}</button>
            @endforeach
        </div>
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search titles" class="a-input !w-72" aria-label="Search posts">
        <a href="{{ route('admin.posts.create') }}" wire:navigate class="a-btn ml-auto"><x-icon name="plus" class="size-4" /> New post</a>
    </div>
    <div class="a-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50"><tr><th class="a-th">Title</th><th class="a-th">Type</th><th class="a-th">Date</th><th class="a-th">Status</th><th class="a-th"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($posts as $post)
                        <tr wire:key="post-{{ $post->id }}">
                            <td class="a-td"><div class="flex items-center gap-3"><img src="{{ $post->image_url }}" alt="" class="h-11 w-16 shrink-0 rounded object-cover" loading="lazy"><div><a href="{{ route('admin.posts.edit', $post) }}" wire:navigate class="font-semibold text-slate-900 hover:text-navy-700">{{ $post->title }}</a><br><span class="font-mono text-[11px] text-slate-400">/{{ $post->type === 'page' ? '' : $post->type.'/' }}{{ Str::limit($post->slug, 60) }}</span></div></div></td>
                            <td class="a-td capitalize">{{ $post->type }}</td>
                            <td class="a-td whitespace-nowrap text-slate-500">{{ $post->published_at?->format('j M Y') }}</td>
                            <td class="a-td"><button wire:click="toggle({{ $post->id }})" class="a-badge cursor-pointer {{ $post->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}" title="Click to change">{{ $post->is_published ? 'Published' : 'Draft' }}</button></td>
                            <td class="a-td text-right whitespace-nowrap">
                                @if ($post->type !== 'page')<a href="{{ $post->url }}" target="_blank" class="a-btn-light !px-3 !py-1.5 !text-xs">View</a>@endif
                                <a href="{{ route('admin.posts.edit', $post) }}" wire:navigate class="a-btn-light !px-3 !py-1.5 !text-xs">Edit</a>
                                @if ($post->type !== 'page')<button wire:click="delete({{ $post->id }})" wire:confirm="Delete &quot;{{ $post->title }}&quot; permanently?" class="a-btn-danger">Delete</button>@endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="a-td py-14 text-center text-slate-500">No posts found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-4 py-3">{{ $posts->links() }}</div>
    </div>
</div>
