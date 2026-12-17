<?php

namespace Database\Seeders;

use App\Models\Episode;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\SeoPage;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private const SETUP = 'https://www.ragroup.ae/services/business-setup-in-dubai/';

    public function run(): void
    {
        $this->admin();
        $this->settings();
        $this->seo();
        $this->faqs();
        $this->testimonials();
        $this->episodes();
        $this->news();
        $this->redirects();
        $this->call(WordpressImportSeeder::class);
    }

    private function admin(): void
    {
        $password = env('ADMIN_PASSWORD');
        if (! $password) {
            $this->command?->warn('ADMIN_PASSWORD is not set in .env, so no admin user was created.');

            return;
        }

        $admin = User::firstOrNew(['email' => env('ADMIN_EMAIL', 'admin@ragbizhq.com')]);
        $admin->forceFill(['name' => 'RAG Biz HQ Admin', 'password' => $password, 'is_admin' => true])->save();
    }

    private function settings(): void
    {
        $defaults = [
            'phone_landline' => '+971 4 835 2111',
            'phone_mobile' => '+971 58 907 4345',
            'whatsapp' => '971589074345',
            'email' => 'info@ragbizhq.com',
            'address' => 'Addiyar Building, Sheikh Zayed Road, Al Wasl, Dubai, United Arab Emirates',
            'clients_served' => '9,500+',
            'since_year' => '2013',
            'google_rating' => '4.6',
            'google_reviews_url' => 'https://www.google.com/maps/search/?api=1&query=RAG+Biz+HQ+Business+Centre+Addiyar+Building+Sheikh+Zayed+Road+Dubai',
            'map_query' => 'RAG Biz HQ Business Centre, Addiyar Building, Sheikh Zayed Road, Dubai',
            'youtube_channel' => 'https://www.youtube.com/@RAGGlobalBusinessHub',
            'leaders_video_ids' => '',
            'tour_embed_url' => '',
            'setup_price_mainland' => 'AED 19,500',
            'setup_price_offshore' => 'AED 18,000',
            'setup_price_free_zone' => 'AED 14,900',
            'notify_email' => 'info@ragbizhq.com',
        ];

        foreach ($defaults as $key => $value) {
            if (Setting::find($key) === null) {
                Setting::put($key, $value);
            }
        }
    }

    private function seo(): void
    {
        $pages = [
            ['home', 'Homepage', '/', 'Office Space for Rent in Dubai | RAG Biz HQ, Sheikh Zayed Road', 'Private offices, Closed Flexi cabins, co-working and virtual offices on Sheikh Zayed Road. 24/7 access near Business Bay Metro. Book a free tour.', 'office space for rent in dubai', 'coworking space dubai, meeting room dubai, serviced office dubai, business centre dubai, office for rent sheikh zayed road, business centre sheikh zayed road'],
            ['private-office', 'Private Office', '/private-office', 'Serviced Office in Dubai | Private Office on Sheikh Zayed Road', 'A private, serviced office in Dubai for your team. Furnished, connected, 24/7 access, near Business Bay Metro. Book a free tour of RAG Biz HQ.', 'serviced office in dubai', 'serviced office dubai, office for rent sheikh zayed road, small office for rent in dubai, furnished office for rent in dubai, executive office dubai, private office dubai'],
            ['closed-flexi', 'Closed Flexi', '/closed-flexi', 'Closed Flexi: A Private Flexi Desk in Dubai | RAG Biz HQ', 'Closed Flexi is a small lockable cabin on Sheikh Zayed Road. Furnished, with meeting rooms and 24/7 access. Book a free tour of RAG Biz HQ.', 'flexi desk in dubai', 'flexi desk dubai, flexi desk, small office for rent in dubai, flexi office dubai, office for rent sheikh zayed road, business centre dubai'],
            ['coworking-space', 'Co-working', '/coworking-space', 'Coworking Space in Dubai With 24/7 Access | RAG Biz HQ', 'A desk in our shared office space on Sheikh Zayed Road. Fast Wi-Fi, café, meeting rooms, community events and 24/7 access. Book a free tour.', 'coworking space in dubai', 'coworking space dubai, coworking dubai, shared office space dubai, coworking space business bay, hot desk dubai, shared workspace dubai'],
            ['virtual-office', 'Virtual Office', '/virtual-office', 'Virtual Office in Dubai on Sheikh Zayed Road | RAG Biz HQ', 'A Sheikh Zayed Road business address with mail and courier handling, meeting rooms and a desk when you need one. Talk to RAG Biz HQ.', 'virtual office in dubai', 'virtual office dubai, business address dubai, virtual office dubai cost, business centre sheikh zayed road, business centre dubai, office for rent sheikh zayed road'],
            ['about', 'About Us', '/about-us', 'About RAG Biz HQ | Business Centre on Sheikh Zayed Road, Dubai', 'RAG Biz HQ is a business centre on Sheikh Zayed Road, run by RAG Holdings. 9,500+ clients served since 2013. Private offices, co-working and more.', 'rag biz hq', 'rag holdings, business centre sheikh zayed road, business centre dubai, office space dubai, coworking space dubai, serviced office dubai'],
            ['gallery', 'Gallery', '/gallery', 'Gallery | Photos of RAG Biz HQ, Sheikh Zayed Road, Dubai', 'Photos of RAG Biz HQ on Sheikh Zayed Road: reception, lounge, offices, window desks, café, phone booths, library and the Community Arena.', 'rag biz hq', 'business centre sheikh zayed road, office space dubai, coworking space dubai, business centre dubai'],
            ['contact', 'Contact Us', '/contact-us', 'Contact RAG Biz HQ | Book a Tour on Sheikh Zayed Road, Dubai', 'Call, email or WhatsApp RAG Biz HQ on Sheikh Zayed Road, near Business Bay Metro. Book a free office tour and get a written quote.', 'rag biz hq', 'business centre sheikh zayed road, office for rent sheikh zayed road, business centre dubai, office space dubai, meeting room dubai, coworking space dubai'],
            ['podcast', 'Podcast', '/podcast', 'The Founders Table | A Dubai Podcast by RAG Holdings', 'The Founders Table is a Dubai podcast from RAG Holdings. Founders talk about how they started, what went wrong and what they learned.', 'dubai podcast', 'podcast in dubai, founders podcast, business podcast, the founders table, entrepreneur podcast, startup podcast'],
            ['news', 'News & Events', '/news-events', 'News and Events | RAG Biz HQ, Sheikh Zayed Road, Dubai', 'Latest news and events from RAG Biz HQ: Community Arena sessions, RAG Club evenings, awards and what is new at our Sheikh Zayed Road centre.', 'rag biz hq', 'rag holdings, business news dubai, dubai 30x30, longevity dubai, rassal ahmed, icon of the uae'],
            ['blog', 'Blog', '/blog', 'Blog | RAG Biz HQ', 'Guides and ideas for founders and teams doing business in Dubai, from the RAG Biz HQ blog.', null, null],
            ['tour', '360 View', '/360-view', '360 View | Virtual Tour of RAG Biz HQ, Sheikh Zayed Road', 'Look around RAG Biz HQ Business Centre on Sheikh Zayed Road in 360 degrees: reception, offices, co-working floor and Community Arena.', '360 virtual tour office dubai', null],
            ['privacy', 'Privacy Policy', '/privacy-policy', 'Privacy Policy | RAG Biz HQ', 'How RAG Biz HQ Business Centre collects, uses and protects your personal information.', null, null],
        ];

        foreach ($pages as [$key, $label, $path, $title, $desc, $focus, $keywords]) {
            SeoPage::firstOrCreate(['key' => $key], [
                'label' => $label, 'path' => $path, 'seo_title' => $title,
                'meta_description' => $desc, 'focus_keyword' => $focus, 'keywords' => $keywords,
            ]);
        }
    }

    private function faqs(): void
    {
        if (Faq::exists()) {
            return;
        }

        $setup = '<a href="'.self::SETUP.'" target="_blank" rel="noopener">business setup team at RAG Holdings</a>';

        $faqs = [
            'home' => [
                ['How much does office space for rent in Dubai cost at RAG Biz HQ?', "It depends on the space, your team size and how long you stay. Tell us what you need, and we'll send a written quote after your tour. Furniture, Wi-Fi and reception support come with every office."],
                ['Can I see the office before I sign?', "Yes. Book a free tour at a time that suits you, early in the morning or after work. You'll see the spaces, meet the team and leave with a clear next step."],
                ['Is the centre open 24/7?', 'Yes. Clients get 24/7 access, so you can come in early, stay late or work at the weekend. Many of our clients deal with teams in other time zones.'],
                ['Where are you, and is there parking?', 'We are in the Addiyar Building on Sheikh Zayed Road, Al Wasl. Business Bay Metro on the Red Line is about a nine-minute walk. There is parking at the building, though it gets busy at peak times.'],
                ['Can I use my office for my trade licence?', 'Yes, our offices can be used for a trade licence. Ask us on your tour which option suits your licence type. Our business setup team can also handle the licence and visas for you.'],
                ['What is the difference between co-working and a private office?', 'Co-working gives you a seat on a shared floor, which suits freelancers and remote workers. A private office is a lockable room just for your team. Closed Flexi sits in between, as a small private cabin.'],
            ],
            'private-office' => [
                ['How much does a serviced office in Dubai cost here?', "It depends on the office size and how long you stay. Tell us your team size, and we'll send a written quote after your tour."],
                ['Can I use the office for my trade licence?', "Yes. Our {$setup} can also handle the licence and visas, so you deal with one team."],
                ['How long is the contract?', "Terms are agreed with you, and there's no long lease. Ask us on your tour what suits your plans."],
            ],
            'closed-flexi' => [
                ['How is Closed Flexi different from a flexi desk in Dubai?', 'A flexi desk is a seat on a shared floor. Closed Flexi is a small private cabin with walls and a lockable door. Both share the lounge, pantry and meeting rooms.'],
                ['Can I use Closed Flexi for my trade licence?', "Yes. Our {$setup} can handle the licence and visas too. Ask us on your tour which option suits your licence type."],
                ['How much does it cost?', 'It depends on the cabin and how long you stay. We send a written quote after your tour.'],
            ],
            'coworking-space' => [
                ['Is this coworking space in Dubai open 24/7?', 'Yes. Members get 24/7 access, so you can work early, late or at the weekend.'],
                ['Can I book a meeting room?', 'Yes. Members can book our meeting rooms for client meetings. Our reception team will help you set it up.'],
                ['Is there parking?', 'Yes, there is parking at the building. It gets busy at peak times, so many members take the Metro.'],
                ['How much does co-working cost?', "It depends on how long you stay. Tell us what you need, and we'll send a written quote after your tour."],
            ],
            'virtual-office' => [
                ['What does a virtual office in Dubai include here?', 'A business address on Sheikh Zayed Road, with mail and couriers received at our front desk. You can also book meeting rooms when you need them.'],
                ['Can you help with my trade licence?', "Yes. Our {$setup} handles licences and visas. Ask us which setup fits your plans."],
                ['How much does it cost?', "Tell us what you need, and we'll send a written quote."],
                ['Can I put the address on my cards and website?', 'Yes. Use it on your business cards, website and company letters.'],
            ],
        ];

        foreach ($faqs as $page => $items) {
            foreach ($items as $i => [$q, $a]) {
                Faq::create(['page' => $page, 'question' => $q, 'answer' => $a, 'sort' => $i + 1]);
            }
        }
    }

    private function testimonials(): void
    {
        if (Testimonial::exists()) {
            return;
        }

        $reviews = [
            ['Mahra A.', 'She efficiently arranged an office for me and completed all procedures within two days.'],
            ['Peter U.', 'He helped us with the Wi-Fi, printer, and landline quickly and efficiently.'],
            ['Pankaj S.', 'Since start up 4 years ago and until date I am a loyal client with them.'],
        ];

        foreach ($reviews as $i => [$name, $quote]) {
            Testimonial::create(['name' => $name, 'quote' => $quote, 'sort' => $i + 1]);
        }
    }

    private function episodes(): void
    {
        $episodes = [
            [1, 'v-xePWYwSyk', 'From a Job Loss in 2008 to Building RAG Holdings', 'Episode 1: From a Job Loss in 2008 to Building RAG Holdings',
                'Our founders, Rassal Ahmed and Mohammed Aslam, on the hard years and the decisions that built RAG.',
                'In the first episode of The Founders Table, host Deeraj Rao meets the two people who built RAG Holdings. Rassal Ahmed is the Founder and CEO. Mohammed Aslam is the Co-Founder and Managing Director. The conversation was recorded at <a href="/">RAG Biz HQ on Sheikh Zayed Road</a>.',
                ['How a job loss in 2008 pushed them towards business', 'Why money trouble early on teaches you who is really with you', 'Why the company began with HR consulting', 'How two founders make hard decisions together', 'What they look for when a young founder walks in with an idea', 'Football, singing and keeping a life outside work'],
                "This is RAG's story told by its founders, not a press release. If you are thinking about starting up, you will hear what the first years really look like. Learning from failure comes up again and again.",
                'From a Job Loss in 2008 to Building RAG Holdings | Founders Table', 'Rassal Ahmed and Mohammed Aslam talk setbacks, first steps and shared decisions in Episode 1 of The Founders Table podcast.', 'rag holdings'],
            [2, 'Uh7COeqqClc', 'Growing Up as an Emirati: Tradition, Mindset and the Modern UAE', 'Episode 2: Growing Up as an Emirati',
                'Ali Hashim Alblooshi on tradition, mindset and doing business in the modern UAE.',
                'Ali Hashim Alblooshi grew up in the UAE and has worked in licences and visas for 11 years. In 2021, he started his own business setup and visa company with his brother. In this episode, he talks about Emirati culture and how the country has changed around him.',
                ['What growing up Emirati taught him about family and tradition', 'How his roots shape the way he does business', 'Why he and his brother started their company after COVID', 'The golden visa routes he sees most in his work', 'Why new companies often struggle to open a bank account'],
                'Most podcasts about the UAE are made by people who moved here. This one gives you an Emirati view of the same changes. New to Dubai? It helps you understand Emirati culture, the people you will work with and how things get done.',
                'Growing Up as an Emirati | The Founders Table Ep. 2', 'Ali Hashim Alblooshi talks Emirati culture, tradition, golden visas and starting a business in the modern UAE on The Founders Table.', 'emirati culture'],
            [3, 'JSBcrwMG1as', 'Sunil Kumar on Building Asset Homes', 'Episode 3: Sunil Kumar of Asset Homes',
                'The founder of Asset Homes on his first project in Kochi and the book he wrote for his team.',
                'Sunil Kumar is the founder and Managing Director of Asset Homes, a real estate developer in Kerala. He joined Deeraj Rao and Rassal Ahmed at <a href="/">RAG Biz HQ</a> on a Saturday evening in Dubai. They talk about how the company began and what kept it going.',
                ['The mentors who taught him engineering, ethics and cost control', 'His first project in Kochi: 11 homes, finished in nine months', 'Why he treats every problem as a chance to sell', 'How monthly notes to his team became the book Built to Last'],
                'Sunil built his company one project at a time. Growing a team? Listen to how a monthly message to staff became a habit, and then a book. It is a calm, practical story from a founder who has done it.',
                'Sunil Kumar, Founder of Asset Homes | The Founders Table Ep. 3', 'Sunil Kumar, founder and MD of Asset Homes, on his first project in Kochi, turning problems into chances and his book Built to Last.', 'asset homes'],
        ];

        foreach ($episodes as [$n, $video, $title, $cardTitle, $cardText, $intro, $topics, $why, $seoTitle, $desc, $focus]) {
            Episode::firstOrCreate(['slug' => "episode-{$n}"], [
                'number' => $n, 'video_id' => $video, 'title' => $title, 'card_title' => $cardTitle, 'card_text' => $cardText,
                'intro' => $intro, 'topics' => $topics, 'why_text' => $why,
                'seo_title' => $seoTitle, 'meta_description' => $desc, 'focus_keyword' => $focus,
            ]);
        }
    }

    private function news(): void
    {
        $tour = '<a href="/contact-us">Book a free tour of RAG Biz HQ</a>';

        Post::firstOrCreate(['slug' => 'community-arena-dubai-30x30'], [
            'type' => 'news',
            'title' => 'RAG Biz HQ Opened Its Community Arena for Dubai 30x30',
            'excerpt' => "Free wellness sessions for Dubai's fitness community, from 31 October to 29 November 2026.",
            'image' => '/images/space/arena.jpg',
            'published_at' => '2026-10-28 09:00:00',
            'seo_title' => 'RAG Biz HQ Opened Its Community Arena for Dubai 30x30',
            'meta_description' => "From 31 October to 29 November 2026, RAG Biz HQ opened its Community Arena free to Dubai's fitness community for Dubai 30x30.",
            'focus_keyword' => 'dubai 30x30',
            'body' => <<<HTML
<p>For Dubai 30x30, RAG Biz HQ opened its Community Arena to the city's fitness and wellness community. The space was free to use from 31 October to 29 November 2026.</p>
<p>Dubai 30x30 is the Dubai Fitness Challenge. Its tenth edition asked everyone in Dubai to do 30 minutes of activity a day for 30 days.</p>
<h2>What Happened in the Arena</h2>
<p>Independent trainers, instructors and community leaders used the Arena to host their own groups. RAG gave the space at no cost, so the sessions were free to join after registering.</p>
<p>The line-up included yoga, mat Pilates and dance fitness. There were also sound healing, magnetic healing and cat yoga sessions. Each one ran for 45 minutes, at 7:00 am or 6:30 pm, so people could join before or after work.</p>
<h2>A Step Towards a Longevity-Inspired Business Centre</h2>
<p>The Arena sessions were a first step. RAG is adding a red light panel, red light masks, a Longevity Library and walking desks for its <a href="/coworking-space">co-working clients</a>. Its own team has a Step Challenge too.</p>
<p>On 22 October, RAG Club held its sixth chapter at RAG Biz HQ on longevity, wellness and biohacking. Guests tried a red light panel and an LED mask on the spot.</p>
<blockquote><p>"Being a good business centre is about more than providing excellent offices," said Rassal Ahmed, Founder and CEO, RAG Holdings.</p></blockquote>
<p>Want to host a session or see the Arena? {$tour}.</p>
HTML,
        ]);

        $setup = self::SETUP;
        Post::firstOrCreate(['slug' => 'rassal-ahmed-honored-as-icon-of-the-uae-2024-another-milestone-for-rag-global-business-hub'], [
            'type' => 'news',
            'title' => 'Rassal Ahmed Honoured as an Icon of the UAE 2024',
            'excerpt' => 'Our Founder and CEO was recognised at the Icons of the UAE Awards 2024.',
            'image' => 'https://i.ytimg.com/vi/pBSVeU4sar4/hqdefault.jpg',
            'video_id' => 'pBSVeU4sar4',
            'published_at' => '2024-10-15 09:00:00',
            'seo_title' => 'Rassal Ahmed Honoured as Icon of the UAE 2024 | RAG Holdings',
            'meta_description' => 'RAG Holdings Founder and CEO Rassal Ahmed was honoured as an Icon of the UAE 2024 at the Icons of the UAE Awards 2024 by NKN Media.',
            'focus_keyword' => 'rassal ahmed',
            'body' => <<<HTML
<p>Rassal Ahmed, Founder and CEO of RAG Holdings, was honoured as an Icon of the UAE 2024. The award was presented at the Icons of the UAE Awards 2024, organised by NKN Media.</p>
<p>Rassal started RAG in Doha, Qatar in 2013 and brought it to Dubai in 2015. Today the group runs three business centres in Dubai, including <a href="/">RAG Biz HQ on Sheikh Zayed Road</a>. It also offers <a href="{$setup}" target="_blank" rel="noopener">business setup</a>, PRO services and market research.</p>
<p>For the team, the award is a thank-you to the clients who have trusted RAG along the way. RAG has served 9,500+ clients since 2013. You can watch the award moment in the video above.</p>
<p>Want to see where it all happens? {$tour}.</p>
HTML,
        ]);
    }

    private function redirects(): void
    {
        $ragroup = 'https://www.ragroup.ae';

        $redirects = [
            '/corporate-office' => '/private-office',
            '/flexi-office' => '/closed-flexi',
            '/office-space' => '/',
            '/smart-office' => '/virtual-office',
            '/shared-office' => '/coworking-space',
            '/services' => '/',
            '/packages' => '/',
            '/package/office' => '/closed-flexi',
            '/sample-page' => '/',
            '/brands' => '/',
            '/career' => "{$ragroup}/careers/",
            '/mainland-licensing' => "{$ragroup}/services/mainland-licensing/",
            '/free-zone-licensing' => "{$ragroup}/services/free-zone-licensing/",
            '/offshore-licensing' => "{$ragroup}/services/offshore-licensing/",
            '/local-sponsorship' => "{$ragroup}/services/local-sponsorship/",
            '/business-setup' => "{$ragroup}/services/business-setup-in-dubai/",
            '/business-consulting' => "{$ragroup}/services/business-setup-consulting/",
            '/pro-services' => "{$ragroup}/services/pro-services/",
            '/market-research' => "{$ragroup}/services/market-research/",
            '/feasibility-study' => "{$ragroup}/services/market-research/",
            '/e-book' => "{$ragroup}/",
            '/news/dubai-opens-its-doors-to-entrepreneurs-worldwide' => '/news/community-arena-dubai-30x30',
            '/privacy-policy-2' => '/privacy-policy',
        ];

        foreach ($redirects as $from => $to) {
            Redirect::firstOrCreate(['from_path' => $from], ['to_url' => $to, 'status_code' => 301]);
        }
    }
}
