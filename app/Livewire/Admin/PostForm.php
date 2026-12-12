<?php

namespace App\Livewire\Admin;

use App\Models\Post;
use App\Models\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class PostForm extends Component
{
    use WithFileUploads;

    private const SEO_DEFAULTS = [
        'canonical' => '', 'index' => true, 'follow' => true, 'noarchive' => false, 'nosnippet' => false, 'noimageindex' => false,
        'max_snippet' => '-1', 'max_video_preview' => '-1', 'max_image_preview' => 'large', 'sitemap_images' => '',
        'og_title' => '', 'og_description' => '', 'og_image' => '', 'og_image_alt' => '', 'og_type' => 'article', 'section' => '',
        'x_title' => '', 'x_description' => '', 'x_image' => '', 'x_card' => 'summary_large_image', 'notes' => '', 'schema' => '',
    ];

    private const AUTHOR_DEFAULTS = ['name' => '', 'role' => '', 'bio' => '', 'photo' => '', 'links' => ['linkedin' => '', 'x' => '', 'instagram' => '', 'facebook' => '', 'youtube' => '', 'website' => '', 'email' => '']];

    private const IMAGE_TARGETS = ['image', 'banner_image', 'author.photo', 'seo.og_image', 'seo.x_image'];

    public ?Post $post = null;

    public string $type = 'blog';

    public string $title = '';

    public string $slug = '';

    public string $excerpt = '';

    public string $body = '';

    public string $image = '';

    public string $image_alt = '';

    public string $banner_image = '';

    public string $banner_alt = '';

    public string $video_id = '';

    public string $seo_title = '';

    public string $meta_description = '';

    public string $focus_keyword = '';

    public string $published_at = '';

    public string $status = 'published';

    public array $author = self::AUTHOR_DEFAULTS;

    public string $faq_title = '';

    public array $faqs = [];

    public array $seo = self::SEO_DEFAULTS;

    public $upload = null;

    public string $uploadTarget = '';

    public function mount(?Post $post = null): void
    {
        if ($post?->exists) {
            $this->post = $post;
            $this->fill(collect($post->only(['type', 'title', 'slug', 'excerpt', 'body', 'image', 'image_alt', 'banner_image', 'banner_alt', 'video_id', 'seo_title', 'meta_description', 'focus_keyword', 'faq_title']))->map(fn ($v) => (string) $v)->all());
            $this->status = $post->is_published ? 'published' : 'draft';
            $this->published_at = $post->published_at?->format('Y-m-d\TH:i') ?? '';
            $this->author = array_replace_recursive(self::AUTHOR_DEFAULTS, (array) $post->author);
            $this->faqs = array_values(array_map(fn ($f) => ['q' => (string) ($f['q'] ?? ''), 'a' => (string) ($f['a'] ?? '')], (array) $post->faqs));
            $seo = (array) $post->seo;
            $seo['sitemap_images'] = implode("\n", (array) ($seo['sitemap_images'] ?? []));
            foreach (['max_snippet', 'max_video_preview'] as $key) {
                $seo[$key] = isset($seo[$key]) ? (string) $seo[$key] : '-1';
            }
            $this->seo = array_merge(self::SEO_DEFAULTS, array_intersect_key($seo, self::SEO_DEFAULTS));
        } else {
            $this->published_at = now()->format('Y-m-d\TH:i');
            $this->status = 'draft';
        }
    }

    public function updatedTitle(string $value): void
    {
        if (! $this->post) {
            $this->slug = Str::slug($value);
        }
    }

    // ----- images -----

    public function updatedUpload(): void
    {
        $this->validate(['upload' => 'image|mimes:jpg,jpeg,png,webp|max:6144'], ['upload.max' => 'The image must be 6 MB or smaller.']);
        $url = '/storage/'.$this->upload->store('posts', 'public');
        $this->upload = null;

        if ($this->uploadTarget === 'inline') {
            $this->dispatch('editor-image', url: $url);
        } elseif (in_array($this->uploadTarget, self::IMAGE_TARGETS, true)) {
            data_set($this, $this->uploadTarget, $url);
        }
    }

    public function pick(string $target, string $url): void
    {
        if (in_array($target, self::IMAGE_TARGETS, true) && preg_match('#^(/|https://)[^\s"<>]*$#', $url)) {
            data_set($this, $target, $url);
        }
    }

    public function useFeaturedForSharing(): void
    {
        $this->seo['og_image'] = $this->seo['x_image'] = $this->image;
        $this->seo['og_image_alt'] = $this->image_alt;
    }

    /** Images already on the site that can be reused. */
    private function library(): array
    {
        $disk = Storage::disk('public');
        $uploads = collect(['posts', 'pages'])->flatMap(fn ($dir) => $disk->files($dir))
            ->filter(fn ($f) => preg_match('/\.(jpe?g|png|webp)$/i', $f))
            ->sortByDesc(fn ($f) => $disk->lastModified($f))->take(120)->map(fn ($f) => '/storage/'.$f);
        $site = collect(glob(public_path('images/space/*.jpg')))->map(fn ($f) => '/images/space/'.basename($f));

        return $uploads->concat($site)->values()->all();
    }

    // ----- FAQ -----

    public function addFaq(): void
    {
        if (count($this->faqs) < 30) {
            $this->faqs[] = ['q' => '', 'a' => ''];
        }
    }

    public function removeFaq(int $i): void
    {
        if (isset($this->faqs[$i])) {
            array_splice($this->faqs, $i, 1);
        }
    }

    public function moveFaq(int $i, int $direction): void
    {
        $j = $i + ($direction < 0 ? -1 : 1);
        if (isset($this->faqs[$i], $this->faqs[$j])) {
            [$this->faqs[$i], $this->faqs[$j]] = [$this->faqs[$j], $this->faqs[$i]];
        }
    }

    // ----- author -----

    public function useAuthor(string $name): void
    {
        $name = trim($name);
        $previous = $name === '' ? null : Post::where('author->name', $name)->when($this->post, fn ($q) => $q->whereKeyNot($this->post->id))->latest('updated_at')->first();
        if ($previous) {
            $this->author = array_replace_recursive(self::AUTHOR_DEFAULTS, (array) $previous->author);
        }
    }

    // ----- save -----

    public function save()
    {
        $this->slug = Str::slug($this->slug ?: $this->title);
        $imageRule = ['nullable', 'string', 'max:500', 'regex:/^(\/|https:\/\/)[^\s"<>]*$/'];

        $rules = [
            'type' => 'required|in:blog,news,page',
            'title' => 'required|string|max:250',
            'slug' => ['required', 'string', 'max:250', Rule::unique('posts', 'slug')->ignore($this->post?->id)],
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string',
            'image' => $imageRule,
            'image_alt' => 'nullable|string|max:250',
            'banner_image' => $imageRule,
            'banner_alt' => 'nullable|string|max:250',
            'video_id' => ['nullable', 'string', 'max:32', 'regex:/^[A-Za-z0-9_\-]*$/'],
            'seo_title' => 'nullable|string|max:250',
            'meta_description' => 'nullable|string|max:500',
            'focus_keyword' => 'nullable|string|max:250',
            'published_at' => 'required|date',
            'status' => 'required|in:published,draft',
            'author.name' => 'nullable|string|max:120',
            'author.role' => 'nullable|string|max:160',
            'author.bio' => 'nullable|string|max:1000',
            'author.photo' => $imageRule,
            'author.links.email' => 'nullable|email|max:200',
            'faq_title' => 'nullable|string|max:200',
            'faqs' => 'array|max:30',
            'faqs.*.q' => 'nullable|string|max:300',
            'faqs.*.a' => 'nullable|string|max:3000',
            'seo.canonical' => ['nullable', 'url', 'max:500', 'regex:/^https?:\/\//'],
            'seo.max_snippet' => 'nullable|integer|min:-1|max:1000',
            'seo.max_video_preview' => 'nullable|integer|min:-1|max:3600',
            'seo.max_image_preview' => 'required|in:none,standard,large',
            'seo.sitemap_images' => 'nullable|string|max:5000',
            'seo.og_title' => 'nullable|string|max:250',
            'seo.og_description' => 'nullable|string|max:500',
            'seo.og_image' => $imageRule,
            'seo.og_image_alt' => 'nullable|string|max:300',
            'seo.og_type' => 'required|in:article,website',
            'seo.section' => 'nullable|string|max:120',
            'seo.x_title' => 'nullable|string|max:250',
            'seo.x_description' => 'nullable|string|max:500',
            'seo.x_image' => $imageRule,
            'seo.x_card' => 'required|in:summary_large_image,summary',
            'seo.notes' => 'nullable|string|max:3000',
            'seo.schema' => 'nullable|json|max:60000',
        ];
        foreach (array_keys(Post::SOCIAL) as $network) {
            $rules["author.links.{$network}"] = ['nullable', 'url', 'max:300', 'regex:/^https:\/\//'];
        }
        $names = collect($rules)->keys()->mapWithKeys(fn ($k) => [$k => str_replace(['seo.', 'author.links.', 'author.', 'faqs.*.', '_', 'og ', 'x '], ['', '', 'author ', '', ' ', 'share ', 'X '], $k)])->all();
        $this->validate($rules, [
            '*.regex' => 'Use an uploaded image, a path starting with / or an https link.',
            'author.links.*.regex' => 'Use a full https:// link.',
            'seo.canonical.regex' => 'Use a full link starting with https://.',
            'seo.schema.json' => 'The schema markup is not valid JSON. Check for a missing comma or bracket.',
            'video_id.regex' => 'Use only the video ID, for example dQw4w9WgXcQ.',
            'body.required' => 'Write the article before saving.',
        ], $names);

        $empty = fn ($v) => trim((string) $v) === '' ? null : trim((string) $v);

        $seo = [];
        foreach (self::SEO_DEFAULTS as $key => $default) {
            $value = $this->seo[$key] ?? $default;
            $seo[$key] = is_bool($default) ? (bool) $value : $empty($value);
        }
        $seo['sitemap_images'] = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $seo['sitemap_images'])), fn ($u) => preg_match('#^https://[^\s"<>]+$#', $u)));
        foreach (['max_snippet', 'max_video_preview'] as $key) {
            $seo[$key] = $seo[$key] === null ? null : (int) $seo[$key];
        }

        $author = ['name' => $empty($this->author['name']), 'role' => $empty($this->author['role']), 'bio' => $empty($this->author['bio']), 'photo' => $empty($this->author['photo']), 'links' => array_filter(array_map($empty, (array) $this->author['links']))];
        $faqs = array_values(array_filter(array_map(fn ($f) => ['q' => trim((string) ($f['q'] ?? '')), 'a' => trim((string) ($f['a'] ?? ''))], $this->faqs), fn ($f) => $f['q'] !== '' || $f['a'] !== ''));

        $data = [
            'type' => $this->type, 'title' => trim($this->title), 'slug' => $this->slug, 'body' => $this->body,
            'excerpt' => $empty($this->excerpt), 'image' => $empty($this->image), 'image_alt' => $empty($this->image_alt),
            'banner_image' => $empty($this->banner_image), 'banner_alt' => $empty($this->banner_alt), 'video_id' => $empty($this->video_id),
            'seo_title' => $empty($this->seo_title), 'meta_description' => $empty($this->meta_description), 'focus_keyword' => $empty($this->focus_keyword),
            'published_at' => $this->published_at, 'is_published' => $this->status === 'published',
            'author' => $author['name'] ? $author : null, 'faq_title' => $empty($this->faq_title), 'faqs' => $faqs ?: null, 'seo' => $seo,
        ];

        if (! $this->post) {
            $post = Post::create($data);
            session()->flash('saved', 'Post saved.');

            return $this->redirectRoute('admin.posts.edit', $post, navigate: true);
        }

        $oldPath = $this->post->path;
        $wasPublic = $this->post->type !== 'page';
        $this->post->update($data);

        // Keep old links and Google results working when the address changes.
        if ($wasPublic && $this->post->type !== 'page' && $oldPath !== $this->post->path) {
            Redirect::where('from_path', $this->post->path)->delete();
            Redirect::updateOrCreate(['from_path' => $oldPath], ['to_url' => $this->post->path, 'status_code' => 301]);
        }

        $this->faqs = $faqs;
        $this->dispatch('toast', message: 'Post saved');
        $this->dispatch('seo-recheck');
    }

    public function storeScore(int $score, array $issues): void
    {
        $this->post && Post::withoutTimestamps(fn () => $this->post->update(['seo_score' => max(0, min(100, $score)), 'seo_issues' => array_slice(array_map(fn ($i) => ['level' => (string) ($i['level'] ?? ''), 'text' => Str::limit((string) ($i['text'] ?? ''), 200)], $issues), 0, 30)]));
    }

    public function render()
    {
        return view('livewire.admin.post-form', [
            'library' => $this->library(),
            'authors' => Post::whereNotNull('author->name')->pluck('author')->map(fn ($a) => $a['name'] ?? null)->filter()->unique()->values(),
        ])->title($this->post ? 'Edit '.($this->type === 'news' ? 'news post' : ($this->type === 'page' ? 'page' : 'blog post')) : 'New post');
    }
}
