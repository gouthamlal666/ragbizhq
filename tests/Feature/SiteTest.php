<?php

namespace Tests\Feature;

use App\Livewire\Admin;
use App\Livewire\CostCalculator;
use App\Livewire\EnquiryForm;
use App\Models\Enquiry;
use App\Models\Faq;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_public_pages_render_with_one_h1(): void
    {
        $paths = ['/', '/private-office', '/closed-flexi', '/coworking-space', '/virtual-office', '/about-us', '/gallery', '/contact-us',
            '/podcast', '/podcast/episode-2', '/news-events', '/news/community-arena-dubai-30x30', '/blog', '/360-view'];

        foreach ($paths as $path) {
            $response = $this->get($path)->assertOk();
            $this->assertSame(1, substr_count($response->getContent(), '<h1'), "{$path} should have exactly one H1");
        }
    }

    public function test_handover_rules_hold_on_the_homepage(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('Office Space for', $html);
        $this->assertStringContainsString('9,500+', $html);
        $this->assertStringContainsString('FAQPage', $html);
        // Prices are allowed only in the business setup section, which the owner asked for.
        $this->assertStringContainsString('Type of', $html);
        $this->assertSame(substr_count($html, 'Starting from just'), substr_count($html, 'AED'));
        foreach (['Ejari', 'Plug And Play', '4500+', '12+ years', 'SW-ErxUmIWU', 'Ground Floor', 'Rassal Ahmad'] as $banned) {
            $this->assertStringNotContainsStringIgnoringCase($banned, $html);
        }
    }

    public function test_old_urls_redirect_permanently(): void
    {
        $this->get('/corporate-office')->assertStatus(301)->assertRedirect('/private-office');
        $this->get('/mainland-licensing')->assertStatus(301)->assertRedirect('https://www.ragroup.ae/services/mainland-licensing/');
        $this->get('/news/dubai-opens-its-doors-to-entrepreneurs-worldwide')->assertStatus(301)->assertRedirect('/news/community-arena-dubai-30x30');
        $this->get('/does-not-exist')->assertNotFound();
    }

    public function test_enquiry_form_validates_and_saves(): void
    {
        Livewire::test(EnquiryForm::class, ['source' => 'contact'])
            ->set('name', '')->call('submit')->assertHasErrors(['name', 'email', 'phone']);

        Livewire::test(EnquiryForm::class, ['source' => 'contact'])
            ->set('name', 'Test Person')->set('email', 'test@example.com')->set('phone', '+971 50 000 0000')
            ->set('space_type', 'Closed Flexi')->call('submit')
            ->assertHasNoErrors()->assertSet('sent', true);

        $this->assertDatabaseHas('enquiries', ['email' => 'test@example.com', 'source' => 'contact', 'status' => 'new', 'space_type' => 'Closed Flexi']);
    }

    public function test_enquiry_honeypot_drops_bots(): void
    {
        Livewire::test(EnquiryForm::class)
            ->set('name', 'Bot')->set('email', 'bot@example.com')->set('phone', '+971 50 000 0000')->set('website', 'http://spam.test')
            ->call('submit')->assertSet('sent', true);

        $this->assertDatabaseMissing('enquiries', ['email' => 'bot@example.com']);
    }

    public function test_cost_calculator_walks_through_and_saves(): void
    {
        Livewire::test(CostCalculator::class)
            ->call('next')->assertHasErrors('activity')
            ->set('activity', 'E-Commerce')->call('next')->assertSet('step', 2)
            ->call('choose', 'jurisdiction', 'Mainland')
            ->call('choose', 'owners', 'Single')
            ->call('choose', 'visas', '1 to 2')
            ->call('choose', 'office', 'Co-working')->assertSet('step', 6)
            ->set('name', 'Calc User')->set('email', 'calc@example.com')->set('phone', '0501234567')
            ->call('submit')->assertSet('sent', true);

        $enquiry = Enquiry::where('email', 'calc@example.com')->firstOrFail();
        $this->assertSame('cost-calculator', $enquiry->source);
        $this->assertSame('Mainland', $enquiry->meta['Jurisdiction']);
    }

    public function test_admin_is_locked_to_admins(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create(['is_admin' => false]))->get('/admin')->assertForbidden();
    }

    public function test_admin_login(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'password' => 'correct-horse-9']);

        Livewire::test(Admin\Login::class)->set('email', $admin->email)->set('password', 'wrong')->call('login')->assertHasErrors('email');
        $this->assertGuest();

        Livewire::test(Admin\Login::class)->set('email', $admin->email)->set('password', 'correct-horse-9')->call('login')->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_pages_render(): void
    {
        Enquiry::create(['name' => 'Someone', 'email' => 's@example.com', 'source' => 'tour', 'meta' => ['Visas' => '1 to 2']]);
        $this->actingAs($this->admin());

        foreach (['dashboard', 'enquiries', 'posts', 'posts.create', 'episodes', 'faqs', 'testimonials', 'tour', 'pages', 'seo', 'seo-settings', 'redirects', 'settings', 'account'] as $route) {
            $this->get(route("admin.{$route}"))->assertOk();
        }
        $this->get(route('admin.posts.edit', Post::first()))->assertOk();
        $home = \App\Models\SeoPage::where('key', 'home')->first();
        $this->get(route('admin.pages.edit', $home))->assertOk();
        $this->get(route('admin.builder', $home))->assertOk()->assertSee('Navigator')->assertSee('Elements');
        $this->get(route('admin.enquiries.export'))->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_can_manage_content(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(Admin\Faqs::class)->call('create')
            ->set('form.question', 'Is there a café?')->set('form.answer', 'Yes.')->call('save')->assertHasNoErrors();
        $this->assertDatabaseHas('faqs', ['question' => 'Is there a café?', 'page' => 'home']);
        $this->get('/')->assertSee('Is there a café?');

        Livewire::test(Admin\Redirects::class)->call('create')
            ->set('form.from_path', 'old-thing/')->set('form.to_url', '/about-us')->call('save')->assertHasNoErrors();
        $this->get('/old-thing')->assertStatus(301)->assertRedirect('/about-us');

        Livewire::test(Admin\PostForm::class)
            ->set('title', 'A New Post')->set('body', '<p>Hello</p>')->set('status', 'published')->call('save')->assertHasNoErrors();
        $this->get('/blog/a-new-post')->assertOk()->assertSee('A New Post');

        Livewire::test(Admin\Settings::class)->set('form.google_rating', '4.7')->call('save')->assertHasNoErrors();
        $this->get('/')->assertSee('4.7 on Google');

        $enquiry = Enquiry::create(['name' => 'Lead', 'source' => 'tour']);
        Livewire::test(Admin\Enquiries::class)->call('setStatus', $enquiry->id, 'contacted');
        $this->assertSame('contacted', $enquiry->fresh()->status);

        Livewire::test(Admin\Episodes::class)->call('edit', 1)->set('form.card_text', 'Updated')->call('save')->assertHasNoErrors();
        Livewire::test(Admin\PageEdit::class, ['page' => \App\Models\SeoPage::where('key', 'home')->first()])->set('form.seo_title', 'New Title')->call('save')->assertHasNoErrors();
        $this->get('/')->assertSee('<title>New Title</title>', false);
        $this->assertTrue(Faq::count() > 0);
    }

    public function test_360_view_switches_between_photos_panoramas_and_embed(): void
    {
        $this->get('/')->assertSee('href="/360-view"', false);
        $this->get('/360-view')->assertOk()->assertSee('pannellum.js')->assertSee('Community Arena');

        \Illuminate\Support\Facades\Storage::fake('public');
        Livewire::actingAs($this->admin())->test(Admin\TourScenes::class)
            ->call('create')->set('form.title', 'Reception')->call('save')->assertHasErrors('upload')
            ->set('upload', \Illuminate\Http\UploadedFile::fake()->image('reception.jpg', 2000, 1000))
            ->call('save')->assertHasNoErrors();

        $scene = \App\Models\TourScene::firstOrFail();
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists(str_replace('/storage/', '', $scene->image));
        $this->get('/360-view')->assertOk()->assertSee('pannellum.js')->assertSee('Reception');

        \App\Models\Setting::put('tour_embed_url', 'https://my.matterport.com/show/?m=abc');
        $this->get('/360-view')->assertOk()->assertSee('<iframe src="https://my.matterport.com/show/?m=abc"', false)->assertSee('Exit the 360 view', false)->assertDontSee('pannellum.js');
    }

    public function test_page_builder_makes_a_custom_page(): void
    {
        $admin = $this->admin();
        Livewire::actingAs($admin)->test(Admin\Pages::class)->set('title', 'Meeting Rooms')->set('slug', 'about-us')->call('store')->assertHasErrors('slug');
        Livewire::actingAs($admin)->test(Admin\Pages::class)->set('title', 'Meeting Rooms')->set('slug', 'meeting-rooms')->call('store')->assertHasNoErrors();

        $page = \App\Models\SeoPage::where('path', '/meeting-rooms')->firstOrFail();
        $this->assertSame('draft', $page->status);

        // Drafts are hidden from visitors, and unsaved builder work never reaches the live page.
        auth()->logout();
        $this->get('/meeting-rooms')->assertNotFound();

        $builder = Livewire::actingAs($admin)->test(Admin\Builder::class, ['page' => $page])->call('add', 'hero')->call('add', 'faq');
        $builder->set('sections.0.data.title', 'Meeting Rooms on Sheikh Zayed Road');
        $this->assertSame([], $page->fresh()->content['sections']);
        $builder->call('save', true);

        auth()->logout();
        $html = $this->get('/meeting-rooms')->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('Meeting Rooms on Sheikh Zayed Road', $html);
        $this->assertStringContainsString('FAQPage', $html);
        $this->get('/sitemap.xml')->assertSee('/meeting-rooms');

        // Renaming the address leaves a 301 behind; deleting removes the page.
        Livewire::actingAs($admin)->test(Admin\PageEdit::class, ['page' => $page->fresh()])->set('form.slug', 'rooms')->set('form.robots_index', false)->call('save')->assertHasNoErrors();
        auth()->logout();
        $this->get('/meeting-rooms')->assertRedirect('/rooms');
        $this->get('/rooms')->assertOk()->assertSee('noindex, nofollow', false);
        $this->get('/sitemap.xml')->assertDontSee('/rooms');

        Livewire::actingAs($admin)->test(Admin\Pages::class)->call('delete', $page->id)->call('delete', \App\Models\SeoPage::where('key', 'home')->value('id'));
        $this->assertNull(\App\Models\SeoPage::find($page->id));
        $this->assertNotNull(\App\Models\SeoPage::where('key', 'home')->first());
    }

    public function test_page_builder_edits_a_built_in_page(): void
    {
        $admin = $this->admin();
        $page = \App\Models\SeoPage::where('key', 'about')->firstOrFail();
        $original = $this->get('/about-us')->assertOk()->getContent();
        preg_match('~<h1[^>]*>([^<]+)</h1>~', $original, $m);
        $heading = trim(html_entity_decode($m[1], ENT_QUOTES));

        $builder = Livewire::actingAs($admin)->test(Admin\Builder::class, ['page' => $page])
            ->call('pickText', $heading)->set('pick.to', 'A Changed Heading')->call('applyPick')
            ->call('pickImage', '/images/space/reception.jpg')->set('pick.to', 'javascript:alert(1)')->call('applyPick')->assertHasErrors('pick.to')
            ->call('setBuiltins', [['n' => 1, 'title' => 'Banner'], ['n' => 2, 'title' => 'About'], ['n' => 3, 'title' => 'Founder']])
            ->call('add', 'stats')
            ->call('removeKey', 'b:2');

        auth()->logout();
        $this->get('/about-us')->assertDontSee('A Changed Heading'); // still a draft
        $this->actingAs($admin)->get('/about-us?builder=1')->assertSee('A Changed Heading')->assertSee('page-builder', false);

        $builder->call('save');
        auth()->logout();
        $html = $this->get('/about-us')->assertOk()->getContent();
        $this->assertStringContainsString('A Changed Heading', $html);
        $this->assertStringNotContainsString('page-builder', $html);
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('data-bsec', $html);
        $this->assertStringNotContainsString('data-bn="2"', $html); // the removed section is gone from the page
        $this->assertStringContainsString('data-bn="3"', $html);

        // Reorder: move the added section to the top, restore the removed one, style a built-in section.
        $sid = $page->fresh()->content['sections'][0]['id'];
        $original = $this->get('/about-us')->getContent();
        Livewire::actingAs($admin)->test(Admin\Builder::class, ['page' => $page->fresh()])
            ->call('setBuiltins', collect(range(1, 7))->map(fn ($n) => ['n' => $n, 'title' => "S{$n}", 'cta' => $n === 7])->all())
            ->call('reorder', ['b:1', "s:{$sid}", 'b:3', 'b:2'])
            ->call('toggleKey', 'b:2')
            ->set('styles.b:3.bg', '#ff0000')->set('styles.b:3.pt', 40)->set('styles.b:3.hide_mobile', true)->set('styles.b:3.color', 'red;}</style><script>')
            ->call('setField', $sid, 'items.0.value', '12,000+')->call('setField', $sid, 'items', 'x')
            ->call('inlineText', 'A Changed Heading', 'Typed On The Page')
            ->call('removeOverride', 99)->call('save');
        auth()->logout();
        $html = $this->get('/about-us')->assertOk()->getContent();
        $at = fn (string $needle) => strpos($html, $needle);
        $this->assertTrue($at(' data-bn="1"') < $at(' data-bsec="'.$sid.'"') && $at(' data-bsec="'.$sid.'"') < $at(' data-bn="3"') && $at(' data-bn="3"') < $at(' data-bn="2"') && $at(' data-bn="2"') < $at(' data-bn="4"'));
        foreach (['#main>[data-bn="3"]{background-color:#ff0000!important;padding-top:40px!important;}', '@media(max-width:767.98px){#main>[data-bn="3"]{display:none!important}}', '12,000+', 'Typed On The Page'] as $expected) {
            $this->assertStringContainsString($expected, $html);
        }
        $this->assertStringNotContainsString('red;}', $html);
        $this->assertStringNotContainsString('A Changed Heading', $html);
        $this->assertSame(1, substr_count($html, '<h1'));
        // Rebuilding the page keeps its interactive parts intact.
        $this->assertSame(substr_count($original, 'x-data'), substr_count($html, 'x-data') );
        $this->assertSame(substr_count($original, '@click'), substr_count($html, '@click'));

        Livewire::actingAs($admin)->test(Admin\Builder::class, ['page' => $page->fresh()])->call('removeOverride', 0)->call('save');
        auth()->logout();
        $this->get('/about-us')->assertDontSee('Typed On The Page');
    }

    public function test_seo_tools(): void
    {
        $admin = $this->admin();
        $this->get('/no-such-page')->assertNotFound();
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasTable('not_found_logs'));

        Livewire::actingAs($admin)->test(Admin\SeoSettings::class)
            ->set('form.seo_ga4_id', '<script>')->call('save')->assertHasErrors('form.seo_ga4_id')
            ->set('form.seo_ga4_id', 'G-TEST12345')->set('form.seo_google_verification', 'abcDEF123456_-x')->set('form.seo_robots_extra', "Disallow: /private\nSitemap: http://evil")->call('save')->assertHasErrors('form.seo_robots_extra')
            ->set('form.seo_robots_extra', 'Disallow: /private')->call('save')->assertHasNoErrors();
        auth()->logout();
        $this->get('/')->assertSee('G-TEST12345')->assertSee('google-site-verification', false);
        $this->get('/robots.txt')->assertSee('Disallow: /private')->assertSee('Sitemap:');

        Livewire::actingAs($admin)->test(Admin\SeoSettings::class)->set('form.seo_noindex_site', true)->call('save');
        auth()->logout();
        $this->get('/')->assertSee('noindex, nofollow', false);
        $this->get('/robots.txt')->assertSee('Disallow: /')->assertDontSee('Sitemap:');

        Livewire::actingAs($admin)->test(Admin\SeoAudit::class)->call('storeScore', 1, 94, [['level' => 'warning', 'text' => 'No focus keyword yet.']]);
        $this->assertSame(94, \App\Models\SeoPage::find(1)->seo_score);
    }

    public function test_post_editor(): void
    {
        $admin = $this->admin();
        \Illuminate\Support\Facades\Storage::fake('public');

        Livewire::actingAs($admin)->test(Admin\PostForm::class)->set('title', 'Office Guide')->set('body', '<h2>Part one</h2><p>Text</p>')->call('save')->assertHasNoErrors();
        $post = Post::where('slug', 'office-guide')->firstOrFail();
        $this->assertFalse($post->is_published);

        // A draft is hidden from visitors but an admin can preview it.
        auth()->logout();
        $this->get('/blog/office-guide')->assertNotFound();
        $this->get('/blog/office-guide?preview=1')->assertNotFound();
        $this->actingAs($admin)->get('/blog/office-guide?preview=1')->assertOk()->assertSee('noindex, nofollow', false);

        $form = Livewire::actingAs($admin)->test(Admin\PostForm::class, ['post' => $post])
            ->set('uploadTarget', 'banner_image')->set('upload', \Illuminate\Http\UploadedFile::fake()->image('banner.jpg', 1200, 500))
            ->set('seo.schema', '{broken')->call('save')->assertHasErrors('seo.schema')
            ->set('seo.schema', '{"@context":"https://schema.org","@type":"Thing","name":"Extra"}')
            ->set('image', 'javascript:alert(1)')->call('save')->assertHasErrors('image')
            ->set('image', '/images/space/reception.jpg')->set('image_alt', 'Reception desk')
            ->set('author.name', 'Test Author')->set('author.role', 'Editor')->set('author.links.linkedin', 'https://www.linkedin.com/in/test')
            ->set('faq_title', 'Guide FAQs')->call('addFaq')->set('faqs.0.q', 'Is parking free?')->set('faqs.0.a', 'Yes, for <a href="/contact-us">clients</a>.')->call('addFaq')
            ->set('seo.noarchive', true)->set('seo.og_title', 'Share Me')->set('seo.x_card', 'summary')->set('seo.sitemap_images', "https://example.com/a.jpg\nnot a url")
            ->set('status', 'published')->set('slug', 'office-guide-dubai')->call('save')->assertHasNoErrors();

        $post->refresh();
        $this->assertStringStartsWith('/storage/posts/', $post->banner_image);
        $this->assertCount(1, $post->faqs);
        $this->assertSame(['https://example.com/a.jpg'], $post->seo['sitemap_images']);

        auth()->logout();
        $this->get('/blog/office-guide')->assertRedirect('/blog/office-guide-dubai');
        $html = $this->get('/blog/office-guide-dubai')->assertOk()->getContent();
        foreach (['index, follow, noarchive, max-snippet:-1', 'og:title" content="Share Me"', 'twitter:card" content="summary"', 'alt="Reception desk"', 'Test Author', 'https://www.linkedin.com/in/test', 'Guide FAQs', 'Is parking free?', 'FAQPage', '"name":"Extra"', $post->banner_image] as $expected) {
            $this->assertStringContainsString($expected, $html);
        }
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->get('/sitemap.xml')->assertSee('https://example.com/a.jpg')->assertSee('/blog/office-guide-dubai');

        // A second post can reuse the author; noindex removes a post from the sitemap.
        $form->set('seo.index', false)->call('save')->assertHasNoErrors();
        auth()->logout();
        $this->get('/blog/office-guide-dubai')->assertSee('noindex, follow', false);
        $this->get('/sitemap.xml')->assertDontSee('/blog/office-guide-dubai');
        Livewire::actingAs($admin)->test(Admin\PostForm::class)->call('useAuthor', 'Test Author')->assertSet('author.role', 'Editor');
    }

    public function test_security_hardening(): void
    {
        // Browser protections on every response; no trailing-slash duplicates.
        $home = $this->get('/')->assertOk();
        foreach (['X-Content-Type-Options' => 'nosniff', 'X-Frame-Options' => 'SAMEORIGIN', 'Referrer-Policy' => 'strict-origin-when-cross-origin'] as $header => $value) {
            $home->assertHeader($header, $value);
        }
        $this->assertStringContainsString("frame-ancestors 'self'", $home->headers->get('Content-Security-Policy'));
        $slash = (new \App\Http\Middleware\SecurityHeaders)->handle(\Illuminate\Http\Request::create('/contact-us/?a=1'), fn () => response('x'));
        $this->assertSame(301, $slash->getStatusCode());
        $this->assertStringEndsWith('/contact-us?a=1', $slash->headers->get('Location'));
        $evil = (new \App\Http\Middleware\SecurityHeaders)->handle(\Illuminate\Http\Request::create('http://localhost//evil.example/'), fn () => response('x'));
        $this->assertStringNotContainsString('//evil.example', preg_replace('#^https?://#', '', (string) $evil->headers->get('Location')));
        $this->get('/admin/login')->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        // Structured data cannot break out of its script tag.
        \App\Models\Faq::query()->first()->update(['question' => 'Safe? </script><script>alert(1)</script>']);
        $html = $this->get('/')->getContent().$this->get('/private-office')->getContent().$this->get('/contact-us')->getContent();
        $this->assertStringNotContainsString('</script><script>alert(1)', $html);

        // A signed-in account that is not an admin gets nowhere, on pages and on later screen actions.
        $user = \App\Models\User::forceCreate(['name' => 'Staff', 'email' => 'staff@example.com', 'password' => 'not-an-admin-pw-1']);
        $this->assertFalse((bool) $user->fresh()->is_admin);
        $this->assertFalse((bool) \App\Models\User::create(['name' => 'X', 'email' => 'x@example.com', 'password' => 'whatever-pw-12', 'is_admin' => true])->fresh()->is_admin);
        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/enquiries/export')->assertForbidden();
        $this->actingAs($user)->get('/about-us?builder=1')->assertOk()->assertDontSee('b-tool', false);
        auth()->logout();
        $this->assertContains(\App\Http\Middleware\AdminOnly::class, Livewire::getPersistentMiddleware());

        // Sign-in is limited per email and per address.
        $login = Livewire::test(Admin\Login::class);
        foreach (range(1, 5) as $i) {
            $login->set('email', 'Admin@RagBizHQ.com')->set('password', 'wrong-'.$i)->call('login')->assertHasErrors('email');
        }
        $login->set('password', 'wrong-6')->call('login')->assertSee('Too many attempts');
        $this->assertGuest();

        // Enquiry forms refuse markup and header-splitting characters; search treats % and _ as plain text.
        Livewire::test(\App\Livewire\EnquiryForm::class)->set('name', '<img src=x onerror=alert(1)>')->set('email', 'a@example.com')->set('phone', '0501234567')->call('submit')->assertHasErrors('name');
        Livewire::test(\App\Livewire\EnquiryForm::class)->set('name', "Ann\r\nBcc: x@example.com")->set('email', 'a@example.com')->set('phone', '0501234567')->call('submit')->assertHasErrors('name');
        $this->assertSame(0, \App\Models\Enquiry::count());
        Livewire::test(\App\Livewire\BlogIndex::class)->set('search', '%')->assertViewHas('posts', fn ($posts) => $posts->total() === 0);
        Livewire::test(\App\Livewire\BlogIndex::class)->set('search', str_repeat('a', 500))->assertSet('search', str_repeat('a', 80));

        // Uploads accept images only.
        \Illuminate\Support\Facades\Storage::fake('public');
        $admin = $this->admin();
        Livewire::actingAs($admin)->test(Admin\PostForm::class)
            ->set('uploadTarget', 'image')
            ->set('upload', \Illuminate\Http\UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1;'))
            ->assertHasErrors('upload');
        Livewire::actingAs($admin)->test(Admin\PostForm::class)
            ->set('uploadTarget', 'image')
            ->set('upload', \Illuminate\Http\UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'))
            ->assertHasErrors('upload');
        $this->assertSame([], \Illuminate\Support\Facades\Storage::disk('public')->allFiles());

        // Redirect targets cannot be protocol-relative links to another site.
        Livewire::actingAs($admin)->test(Admin\Redirects::class)->call('create')->set('form.from_path', '/old-thing')->set('form.to_url', '//evil.example')->call('save')->assertHasErrors('form.to_url');

        // Changing the password signs the account in afresh and rejects a wrong current password.
        Livewire::actingAs($admin)->test(Admin\Account::class)->set('current_password', 'nope')->set('password', 'NewPassword123')->set('password_confirmation', 'NewPassword123')->call('savePassword')->assertHasErrors('current_password');
    }

    public function test_error_pages_and_meta_limits(): void
    {
        foreach ([403, 419, 429, 500, 503] as $code) {
            $this->assertStringContainsString('Back to home', view("errors.{$code}")->render());
        }
        $this->get('/no-such-page')->assertNotFound()->assertSee('find that page');

        foreach (\App\Models\Post::ofType('blog')->published()->take(40)->get() as $post) {
            $html = $this->get($post->url)->assertOk()->getContent();
            preg_match('/<title>(.*?)<\/title>/s', $html, $title);
            preg_match('/<meta name="description" content="([^"]*)"/', $html, $description);
            $this->assertLessThanOrEqual(160, mb_strlen(html_entity_decode($description[1] ?? '')), $post->slug);
            $this->assertNotSame('', trim($title[1] ?? ''));
            $this->assertSame(1, substr_count($html, '<h1'), $post->slug);
        }
        $html = $this->get('/')->getContent();
        preg_match_all('/\sid="(g360-[a-z0-9]+)"/', $html, $ids);
        $this->assertSame(count($ids[1]), count(array_unique($ids[1])));
    }

    public function test_home_page_front_end_features(): void
    {
        $this->get('/')->assertOk()
            // hero slider: arrows and a pause control
            ->assertSee('aria-label="Previous slide"', false)->assertSee('aria-label="Next slide"', false)
            ->assertSee('Pause the slideshow', false)
            // corporate video loads only on click
            ->assertSee('id="corporate-video"', false)->assertSee('youtube-nocookie.com/embed/BVARHh4HPbA', false)
            // gallery section links through to the gallery page
            ->assertSee('View the full gallery')
            // Services menu goes to the group site, and the old "Business setup" nav item is gone
            ->assertSee('https://www.ragroup.ae/services/mainland-licensing/', false)
            ->assertSee('rel="noopener"', false)
            // the booking popup traps focus and locks the page behind it
            ->assertSee('x-trap.inert.noscroll="open"', false);
    }

    public function test_gallery_page_has_a_keyboard_friendly_viewer(): void
    {
        $this->get('/gallery')->assertOk()
            ->assertSee('aria-label="Photo viewer"', false)
            ->assertSee('/images/space/reception.jpg', false)
            ->assertSee('How the spaces were designed');

        $this->get('/sitemap.xml')->assertOk()->assertSee('/gallery');
    }

    public function test_enquiry_errors_are_clear_and_announced(): void
    {
        Livewire::test(EnquiryForm::class, ['source' => 'contact'])
            ->set('email', 'not-an-email')->call('submit')
            ->assertHasErrors(['name', 'email', 'phone'])
            ->assertDispatched('enquiry-invalid')
            ->assertSee('Please enter your name.')
            ->assertSee('Please enter a valid email address')
            ->assertSee('Please enter your phone number.')
            ->assertSeeHtml('role="alert"')
            ->assertSeeHtml('aria-invalid="true"');
    }

    public function test_settings_are_read_from_the_cache_once_per_request(): void
    {
        \Illuminate\Support\Facades\Cache::spy();
        \Illuminate\Support\Facades\Cache::shouldReceive('rememberForever')->once()->with('settings', \Mockery::any())->andReturn(['since_year' => '2013']);

        $this->assertSame('2013', setting('since_year'));
        $this->assertSame('2013', setting('since_year'));
        $this->assertSame('fallback', setting('missing_key', 'fallback'));
    }
}
