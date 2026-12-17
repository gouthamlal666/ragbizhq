<?php

use App\Http\Controllers\PageController;
use App\Http\Middleware\AdminOnly;
use App\Livewire\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

foreach (array_keys(config('offices')) as $slug) {
    Route::get("/{$slug}", [PageController::class, 'office'])->name($slug);
}

Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/360-view', [PageController::class, 'tour'])->name('tour');
Route::get('/contact-us', [PageController::class, 'contact'])->name('contact');
Route::get('/podcast', [PageController::class, 'podcast'])->name('podcast');
Route::get('/podcast/{slug}', [PageController::class, 'episode'])->name('episode');
Route::get('/news-events', [PageController::class, 'news'])->name('news');
Route::get('/news/{slug}', [PageController::class, 'newsPost'])->name('news.post');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PageController::class, 'blogPost'])->name('blog.post');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/sitemap.xml', [PageController::class, 'sitemap']);
Route::get('/robots.txt', [PageController::class, 'robots']);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::livewire('/login', Admin\Login::class)->middleware('guest')->name('login');

    Route::middleware(AdminOnly::class)->group(function () {
        Route::livewire('/', Admin\Dashboard::class)->name('dashboard');
        Route::livewire('/enquiries', Admin\Enquiries::class)->name('enquiries');
        Route::get('/enquiries/export', \App\Http\Controllers\EnquiryExportController::class)->name('enquiries.export');
        Route::livewire('/posts', Admin\Posts::class)->name('posts');
        Route::livewire('/posts/create', Admin\PostForm::class)->name('posts.create');
        Route::livewire('/posts/{post}/edit', Admin\PostForm::class)->name('posts.edit');
        Route::livewire('/episodes', Admin\Episodes::class)->name('episodes');
        Route::livewire('/faqs', Admin\Faqs::class)->name('faqs');
        Route::livewire('/testimonials', Admin\Testimonials::class)->name('testimonials');
        Route::livewire('/360-view', Admin\TourScenes::class)->name('tour');
        Route::livewire('/pages', Admin\Pages::class)->name('pages');
        Route::livewire('/pages/{page}/edit', Admin\PageEdit::class)->name('pages.edit');
        Route::livewire('/builder/{page}', Admin\Builder::class)->name('builder');
        Route::livewire('/seo', Admin\SeoAudit::class)->name('seo');
        Route::livewire('/seo-settings', Admin\SeoSettings::class)->name('seo-settings');
        Route::livewire('/redirects', Admin\Redirects::class)->name('redirects');
        Route::livewire('/settings', Admin\Settings::class)->name('settings');
        Route::livewire('/account', Admin\Account::class)->name('account');

        Route::post('/logout', function () {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return redirect()->route('admin.login');
        })->name('logout');
    });
});

Route::fallback([PageController::class, 'fallback']);
