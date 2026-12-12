<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One row per page of the site: the built-in ones ("system") and the ones made in the admin ("custom"). */
class SeoPage extends Model
{
    protected $guarded = [];

    protected $casts = [
        'content' => 'array',
        'draft' => 'array',
        'seo_issues' => 'array',
        'robots_index' => 'boolean',
        'in_sitemap' => 'boolean',
    ];

    public const EMPTY = ['sections' => [], 'overrides' => [], 'hidden' => [], 'order' => [], 'styles' => []];

    public function isCustom(): bool
    {
        return $this->type === 'custom';
    }

    /** Builder content, always with every key present. */
    public function builderContent(bool $draft = false): array
    {
        $data = $draft ? ($this->draft ?? $this->content) : $this->content;

        return array_merge(self::EMPTY, is_array($data) ? $data : []);
    }

    public function hasUnpublishedChanges(): bool
    {
        return $this->draft !== null && $this->draft != $this->content;
    }

    public static function forPath(string $path): ?self
    {
        return static::where('path', $path === '/' ? '/' : '/'.trim($path, '/'))->first();
    }
}
