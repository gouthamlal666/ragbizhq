<?php

namespace Database\Seeders;

use App\Models\Enquiry;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Copies content out of the legacy wp_* tables (imported from the live WordPress dump)
 * into the new tables. Safe to re-run: existing slugs and imported enquiries are skipped.
 */
class WordpressImportSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('wp_posts')) {
            $this->command?->warn('wp_posts not found, skipping WordPress import.');

            return;
        }

        $this->blogPosts();
        $this->privacyPolicy();
        $this->enquiries();
    }

    private function blogPosts(): void
    {
        $posts = DB::table('wp_posts')->where('post_type', 'blog')->where('post_status', 'publish')->get();
        $imported = 0;

        foreach ($posts as $wp) {
            if (Post::where('slug', $wp->post_name)->exists()) {
                continue;
            }

            $meta = DB::table('wp_postmeta')->where('post_id', $wp->ID)->pluck('meta_value', 'meta_key');
            $thumb = isset($meta['_thumbnail_id'])
                ? DB::table('wp_posts')->where('ID', $meta['_thumbnail_id'])->value('guid')
                : null;
            $body = $this->cleanHtml($wp->post_content);

            Post::create([
                'type' => 'blog',
                'title' => html_entity_decode($wp->post_title),
                'slug' => $wp->post_name,
                'excerpt' => Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($body)))), 170),
                'body' => $body,
                'image' => $thumb ? $this->localUrl($thumb) : null,
                'seo_title' => $meta['_yoast_wpseo_title'] ?? null,
                'meta_description' => $meta['_yoast_wpseo_metadesc'] ?? null,
                'published_at' => $wp->post_date,
                'created_at' => $wp->post_date,
                'updated_at' => $wp->post_modified,
            ]);
            $imported++;
        }

        $this->command?->info("Blog posts imported: {$imported}");
    }

    private function privacyPolicy(): void
    {
        if (Post::where('slug', 'privacy-policy')->exists()) {
            return;
        }

        $wp = DB::table('wp_posts')->where('post_name', 'privacy-policy-2')->where('post_status', 'publish')->first();
        if ($wp) {
            Post::create([
                'type' => 'page', 'title' => 'Privacy Policy', 'slug' => 'privacy-policy',
                'body' => $this->cleanHtml($wp->post_content), 'published_at' => $wp->post_date,
            ]);
        }
    }

    private function enquiries(): void
    {
        if (! Schema::hasTable('wp_db7_forms') || Enquiry::where('source', 'wordpress')->exists()) {
            return;
        }

        $imported = 0;
        foreach (DB::table('wp_db7_forms')->orderBy('form_id')->get() as $row) {
            $data = @unserialize($row->form_value, ['allowed_classes' => false]);
            if (! is_array($data)) {
                continue;
            }

            $flat = [];
            foreach ($data as $key => $value) {
                if ($key === 'cfdb7_status' || $value === '' || $value === null) {
                    continue;
                }
                $flat[strtolower((string) $key)] = is_array($value) ? implode(', ', $value) : (string) $value;
            }

            $pick = function (array $keys) use (&$flat): ?string {
                foreach ($keys as $key) {
                    foreach ($flat as $k => $v) {
                        if (str_contains($k, $key)) {
                            unset($flat[$k]);

                            return html_entity_decode($v, ENT_QUOTES);
                        }
                    }
                }

                return null;
            };

            $email = $pick(['email']);
            $phone = $pick(['phone', 'mobile', 'tel']);
            $name = $pick(['name']);
            $message = $pick(['message', 'comment']);
            $company = $pick(['company']);
            $space = $pick(['select', 'service', 'office']);

            Enquiry::create([
                'name' => Str::limit($name ?: ($email ?: 'Unknown'), 250, ''),
                'email' => $email ? Str::limit($email, 250, '') : null,
                'phone' => $phone ? Str::limit($phone, 60, '') : null,
                'company' => $company ? Str::limit($company, 250, '') : null,
                'space_type' => $space ? Str::limit($space, 60, '') : null,
                'message' => $message,
                'source' => 'wordpress',
                'status' => 'closed',
                'meta' => $flat ?: null,
                'created_at' => $row->form_date,
                'updated_at' => $row->form_date,
            ]);
            $imported++;
        }

        $this->command?->info("Legacy form enquiries imported: {$imported}");
    }

    private function localUrl(string $url): string
    {
        return preg_replace('#^https?://(www\.)?ragbizhq\.com/wp-content/uploads/#', '/uploads/', $url);
    }

    private function cleanHtml(string $html): string
    {
        $html = preg_replace('#https?://(www\.)?ragbizhq\.com/wp-content/uploads/#', '/uploads/', $html);
        $html = preg_replace('#https?://(www\.)?ragbizhq\.com/#', '/', $html);
        $html = preg_replace('/<!--.*?-->/s', '', $html);

        // WordPress stores classic-editor text without <p> tags; add them the way wpautop would.
        if (! str_contains($html, '<p')) {
            $chunks = preg_split('/\R{2,}/', trim($html));
            $html = implode("\n", array_map(function ($chunk) {
                $chunk = trim($chunk);
                if ($chunk === '') {
                    return '';
                }

                return preg_match('#^<(h[1-6]|ul|ol|table|blockquote|div|figure|img|iframe)#i', $chunk)
                    ? $chunk
                    : '<p>'.nl2br($chunk, false).'</p>';
            }, $chunks));
        }

        // The page template supplies the only H1.
        $html = preg_replace('#<(/?)h1\b#i', '<$1h2', $html);

        return trim($html);
    }
}
