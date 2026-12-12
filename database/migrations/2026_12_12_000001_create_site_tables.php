<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->boolean('is_admin')->default(false);
        });

        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->string('type', 20)->default('blog')->index(); // blog | news
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('excerpt')->nullable();
            $t->longText('body')->nullable();
            $t->string('image')->nullable();
            $t->string('video_id', 32)->nullable();
            $t->string('seo_title')->nullable();
            $t->text('meta_description')->nullable();
            $t->string('focus_keyword')->nullable();
            $t->boolean('is_published')->default(true);
            $t->timestamp('published_at')->nullable()->index();
            $t->timestamps();
        });

        Schema::create('episodes', function (Blueprint $t) {
            $t->id();
            $t->unsignedInteger('number');
            $t->string('slug')->unique();
            $t->string('title');
            $t->string('card_title');
            $t->text('card_text')->nullable();
            $t->text('intro')->nullable();
            $t->json('topics')->nullable();
            $t->text('why_text')->nullable();
            $t->string('video_id', 32)->nullable();
            $t->string('seo_title')->nullable();
            $t->text('meta_description')->nullable();
            $t->string('focus_keyword')->nullable();
            $t->boolean('is_published')->default(true);
            $t->timestamps();
        });

        Schema::create('faqs', function (Blueprint $t) {
            $t->id();
            $t->string('page', 40)->index();
            $t->string('question');
            $t->text('answer');
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->text('quote');
            $t->string('source')->default('Google review');
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_published')->default(true);
            $t->timestamps();
        });

        Schema::create('redirects', function (Blueprint $t) {
            $t->id();
            $t->string('from_path')->unique();
            $t->string('to_url', 500);
            $t->unsignedSmallInteger('status_code')->default(301);
            $t->unsignedInteger('hits')->default(0);
            $t->timestamps();
        });

        Schema::create('enquiries', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->string('phone', 60)->nullable();
            $t->string('company')->nullable();
            $t->string('space_type', 60)->nullable();
            $t->string('team_size', 40)->nullable();
            $t->text('message')->nullable();
            $t->string('source', 40)->default('website')->index();
            $t->string('page_url', 500)->nullable();
            $t->json('meta')->nullable();
            $t->string('status', 20)->default('new')->index(); // new | contacted | closed
            $t->text('notes')->nullable();
            $t->string('ip', 45)->nullable();
            $t->timestamps();
        });

        Schema::create('seo_pages', function (Blueprint $t) {
            $t->id();
            $t->string('key', 60)->unique();
            $t->string('label');
            $t->string('path');
            $t->string('seo_title')->nullable();
            $t->text('meta_description')->nullable();
            $t->string('focus_keyword')->nullable();
            $t->text('keywords')->nullable();
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key', 80)->primary();
            $t->text('value')->nullable();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'seo_pages', 'enquiries', 'redirects', 'testimonials', 'faqs', 'episodes', 'posts'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
    }
};
