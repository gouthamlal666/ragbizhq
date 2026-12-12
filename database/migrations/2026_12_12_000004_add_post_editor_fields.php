<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $t) {
            $t->string('image_alt')->nullable();
            $t->string('banner_image')->nullable();
            $t->string('banner_alt')->nullable();
            $t->json('author')->nullable();
            $t->string('faq_title')->nullable();
            $t->json('faqs')->nullable();
            $t->json('seo')->nullable(); // canonical, robots, social sharing, schema, notes
            $t->unsignedTinyInteger('seo_score')->nullable();
            $t->json('seo_issues')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('posts', fn (Blueprint $t) => $t->dropColumn(['image_alt', 'banner_image', 'banner_alt', 'author', 'faq_title', 'faqs', 'seo', 'seo_score', 'seo_issues']));
    }
};
