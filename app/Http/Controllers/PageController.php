<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\SeoPage;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PageController extends Controller
{
    private function seo(string $key): ?SeoPage
    {
        return SeoPage::where('key', $key)->first();
    }

    private function faqs(string $page)
    {
        return Faq::where('page', $page)->orderBy('sort')->get();
    }

    public function home()
    {
        return view('pages.home', [
            'seo' => $this->seo('home'),
            'offices' => config('offices'),
            'faqs' => $this->faqs('home'),
            'testimonials' => Testimonial::where('is_published', true)->orderBy('sort')->get(),
            'posts' => Post::ofType('blog')->published()->latest('published_at')->take(3)->get(),
            'leaderVideos' => array_values(array_filter(array_map('trim', explode(',', (string) setting('leaders_video_ids'))))),
        ]);
    }

    public function office(Request $request)
    {
        $key = $request->route()->getName();
        $office = config("offices.{$key}");
        abort_unless($office, 404);

        return view('pages.office', [
            'seo' => $this->seo($key),
            'key' => $key,
            'office' => $office,
            'faqs' => $this->faqs($key),
            'others' => collect(config('offices'))->except($key),
        ]);
    }

    public function about()
    {
        return view('pages.about', ['seo' => $this->seo('about')]);
    }

    public function gallery()
    {
        return view('pages.gallery', ['seo' => $this->seo('gallery')]);
    }

    /** 360 View: a hosted tour link wins, then uploaded panoramas, then a plain photo tour. */
    public function tour()
    {
        return view('pages.tour', [
            'seo' => $this->seo('tour'),
            'embed' => (string) setting('tour_embed_url'),
            'scenes' => \App\Models\TourScene::where('is_published', true)->orderBy('sort')->get(),
        ]);
    }

    public function contact()
    {
        return view('pages.contact', ['seo' => $this->seo('contact')]);
    }

    public function podcast()
    {
        return view('pages.podcast', [
            'seo' => $this->seo('podcast'),
            'episodes' => Episode::where('is_published', true)->orderBy('number')->get(),
        ]);
    }

    public function episode(string $slug)
    {
        $episode = Episode::where('slug', $slug)->where('is_published', true)->first();
        if (! $episode) {
            return $this->fallback(request());
        }

        return view('pages.episode', [
            'episode' => $episode,
            'others' => Episode::where('is_published', true)->where('id', '!=', $episode->id)->orderBy('number')->get(),
        ]);
    }

    public function news()
    {
        return view('pages.news', [
            'seo' => $this->seo('news'),
            'posts' => Post::ofType('news')->published()->latest('published_at')->get(),
        ]);
    }

    public function newsPost(string $slug)
    {
        $post = $this->visiblePost('news', $slug);
        if (! $post) {
            return $this->fallback(request());
        }

        return view('pages.post', [
            'post' => $post,
            'related' => Post::ofType('news')->published()->where('slug', '!=', $slug)->latest('published_at')->take(3)->get(),
        ]);
    }

    public function blog()
    {
        return view('pages.blog', ['seo' => $this->seo('blog')]);
    }

    public function blogPost(string $slug)
    {
        $post = $this->visiblePost('blog', $slug);
        if (! $post) {
            return $this->fallback(request());
        }

        return view('pages.post', [
            'post' => $post,
            'related' => Post::ofType('blog')->published()->where('slug', '!=', $slug)->latest('published_at')->take(3)->get(),
        ]);
    }

    /** A published post, or any post when an admin opens its preview link. */
    private function visiblePost(string $type, string $slug): ?Post
    {
        $post = Post::ofType($type)->where('slug', $slug)->first();
        $live = $post && $post->is_published && $post->published_at <= now();

        return $post && ($live || (request()->has('preview') && request()->user()?->is_admin)) ? $post : null;
    }

    public function privacy()
    {
        return view('pages.privacy', [
            'seo' => $this->seo('privacy'),
            'page' => Post::where('type', 'page')->where('slug', 'privacy-policy')->firstOrFail(),
        ]);
    }

    public function sitemap()
    {
        $urls = SeoPage::where('status', 'published')->where('in_sitemap', true)->where('robots_index', true)->orderBy('id')->get()->map(fn ($p) => ['loc' => url($p->path), 'lastmod' => $p->updated_at]);
        $urls = $urls->concat(Episode::where('is_published', true)->get()->map(fn ($e) => ['loc' => $e->url, 'lastmod' => $e->updated_at]));
        $urls = $urls->concat(Post::whereIn('type', ['blog', 'news'])->published()->latest('published_at')->get()->filter->isIndexable()->map(fn ($p) => [
            'loc' => $p->url, 'lastmod' => $p->updated_at,
            'images' => array_values(array_unique(array_filter([$p->image ? url($p->image) : null, ...array_map('url', (array) $p->seoValue('sitemap_images', []))]))),
        ]));

        return response()->view('pages.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $lines = setting('seo_noindex_site') === '1'
            ? "User-agent: *\nDisallow: /\n"
            : "User-agent: *\nDisallow: /admin\n".(($extra = trim((string) setting('seo_robots_extra'))) !== '' ? $extra."\n" : '')."\nSitemap: ".url('/sitemap.xml')."\n";

        return response($lines, 200, ['Content-Type' => 'text/plain']);
    }

    /** Anything that is not a built-in page: a page made in the admin, then a managed 301, otherwise 404. */
    public function fallback(Request $request)
    {
        $path = '/'.trim($request->path(), '/');

        $page = SeoPage::where('type', 'custom')->where('path', $path)->first();
        $isAdmin = (bool) $request->user()?->is_admin;
        if ($page && ($page->status === 'published' || $isAdmin)) {
            $preview = $isAdmin && $request->has('builder');

            return view('pages.custom', [
                'page' => $page,
                'preview' => $preview,
                'sections' => \App\Support\PageBuilder::clean($page->builderContent($preview)['sections']),
            ]);
        }
        $redirect = Redirect::where('from_path', $path)->first();

        if ($redirect) {
            $redirect->increment('hits');

            return redirect($redirect->to_url, $redirect->status_code);
        }

        abort(404);
    }
}
