<x-layouts.site :seo="$seo">
    <x-page-hero title="Privacy Policy" eyebrow="Legal" :crumbs="[['Privacy Policy', null]]" />
    <section class="py-20">
        <div class="container-site"><div class="prose-site mx-auto max-w-3xl">{!! $page->body !!}</div></div>
    </section>
</x-layouts.site>
