<x-layouts.site :seo="$seo">
    <x-page-hero title="Blog" eyebrow="RAG Biz HQ" image="/images/space/library.jpg" :crumbs="[['Blog', null]]">
        Guides and ideas for founders and teams doing business in Dubai.
    </x-page-hero>
    <section class="py-20">
        <div class="container-site"><livewire:blog-index /></div>
    </section>
</x-layouts.site>
