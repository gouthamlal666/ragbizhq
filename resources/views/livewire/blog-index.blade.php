<div>
    <div class="relative mx-auto max-w-xl">
        <label for="blog-search" class="sr-only">Search the blog</label>
        <x-icon name="search" class="pointer-events-none absolute top-1/2 left-5 size-5 -translate-y-1/2 text-ink/40" />
        <input id="blog-search" type="search" maxlength="80" wire:model.live.debounce.300ms="search" placeholder="Search articles" class="field !rounded-full !py-4 !pl-13">
    </div>

    <div class="mt-12 grid gap-7 sm:grid-cols-2 lg:grid-cols-3" wire:loading.class="opacity-50">
        @forelse ($posts as $post)
            <x-post-card :post="$post" wire:key="post-{{ $post->id }}" />
        @empty
            <p class="col-span-full py-16 text-center text-ink/60">No articles match "{{ $search }}".</p>
        @endforelse
    </div>

    <div class="mt-12">{{ $posts->links() }}</div>
</div>
