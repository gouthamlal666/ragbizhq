<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // seo_pages already holds one row per main page; it now also holds custom pages and builder content.
        Schema::table('seo_pages', function (Blueprint $t) {
            $t->string('type', 20)->default('system');      // system = built into the site, custom = made in the admin
            $t->string('status', 20)->default('published'); // published | draft
            $t->json('content')->nullable();                // live: {sections, overrides, hidden}
            $t->json('draft')->nullable();                  // unsaved builder work, same shape
            $t->string('canonical_url', 500)->nullable();
            $t->boolean('robots_index')->default(true);
            $t->boolean('in_sitemap')->default(true);
            $t->string('og_title')->nullable();
            $t->text('og_description')->nullable();
            $t->string('og_image', 500)->nullable();
            $t->unsignedTinyInteger('seo_score')->nullable();
            $t->json('seo_issues')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('seo_pages', fn (Blueprint $t) => $t->dropColumn(['type', 'status', 'content', 'draft', 'canonical_url', 'robots_index', 'in_sitemap', 'og_title', 'og_description', 'og_image', 'seo_score', 'seo_issues']));
    }
};
