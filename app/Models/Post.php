<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $guarded = [];

    protected $casts = ['published_at' => 'datetime', 'is_published' => 'boolean', 'author' => 'array', 'faqs' => 'array', 'seo' => 'array', 'seo_issues' => 'array'];

    public const SOCIAL = ['linkedin' => 'LinkedIn', 'x' => 'X (Twitter)', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'website' => 'Website'];

    public function getPathAttribute(): string
    {
        return ($this->type === 'news' ? '/news/' : '/blog/').$this->slug;
    }

    /** One value from the advanced SEO settings. */
    public function seoValue(string $key, mixed $default = null): mixed
    {
        $value = $this->seo[$key] ?? null;

        return $value === null || $value === '' ? $default : $value;
    }

    public function isIndexable(): bool
    {
        return $this->seoValue('index', true) !== false;
    }

    /** The robots meta tag for this post. */
    public function robotsContent(): string
    {
        $parts = [$this->isIndexable() ? 'index' : 'noindex', $this->seoValue('follow', true) !== false ? 'follow' : 'nofollow'];
        foreach (['noarchive', 'nosnippet', 'noimageindex'] as $flag) {
            if ($this->seoValue($flag)) {
                $parts[] = $flag;
            }
        }
        if (! $this->seoValue('nosnippet') && is_numeric($this->seoValue('max_snippet'))) {
            $parts[] = 'max-snippet:'.(int) $this->seoValue('max_snippet');
        }
        if (is_numeric($this->seoValue('max_video_preview'))) {
            $parts[] = 'max-video-preview:'.(int) $this->seoValue('max_video_preview');
        }
        $parts[] = 'max-image-preview:'.$this->seoValue('max_image_preview', 'large');

        return implode(', ', $parts);
    }

    /** Head tags the site layout should use for this post. */
    public function headMeta(): array
    {
        $image = $this->seoValue('og_image', $this->image_url);

        return [
            'canonical' => $this->seoValue('canonical', $this->url),
            'robots' => $this->is_published ? $this->robotsContent() : 'noindex, nofollow',
            'og_title' => $this->seoValue('og_title'),
            'og_description' => $this->seoValue('og_description'),
            'og_image' => $image,
            'og_image_alt' => $this->seoValue('og_image_alt', $this->image_alt),
            'og_type' => $this->seoValue('og_type', 'article'),
            'section' => $this->seoValue('section'),
            'x_card' => $this->seoValue('x_card', 'summary_large_image'),
            'x_title' => $this->seoValue('x_title'),
            'x_description' => $this->seoValue('x_description'),
            'x_image' => $this->seoValue('x_image', $image),
            'published' => $this->published_at?->toIso8601String(),
            'modified' => $this->updated_at?->toIso8601String(),
        ];
    }

    /** Questions that have both a question and an answer. */
    public function getFaqListAttribute(): array
    {
        return array_values(array_filter((array) $this->faqs, fn ($f) => trim((string) ($f['q'] ?? '')) !== '' && trim(strip_tags((string) ($f['a'] ?? ''))) !== ''));
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)->where('published_at', '<=', now());
    }

    public function scopeOfType(Builder $q, string $type): Builder
    {
        return $q->where('type', $type);
    }

    public function getUrlAttribute(): string
    {
        return url(($this->type === 'news' ? '/news/' : '/blog/').$this->slug);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ?: '/images/space/corridor.jpg';
    }

    public function getReadingMinutesAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->body)) / 220));
    }
}
