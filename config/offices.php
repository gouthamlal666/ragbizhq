<?php

// Copy for the four office pages, exactly as written in the 11 Dec 2026 handover.
// FAQs live in the database (faqs.page = the key below) so they can be edited in the admin.

$setup = 'https://www.ragroup.ae/services/business-setup-in-dubai/';

return [
    'private-office' => [
        'label' => 'Private Office',
        'eyebrow' => 'Private Office',
        'h1' => 'Private Serviced Office in Dubai',
        'hero' => 'Your own lockable office at RAG Biz HQ on Sheikh Zayed Road. Furnished, connected and ready for your team, with 24/7 access.',
        'hero_button' => 'Book a free tour',
        'image' => '/images/space/render-offices.jpg',
        'image_alt' => 'Glass-fronted private offices at RAG Biz HQ',
        'side_image' => '/images/space/lounge.jpg',
        'card' => 'Your own lockable office for your team. Furnished, connected and ready when you sign.',
        'included_title' => 'What Comes With Your Office',
        'included' => [
            'Furniture, fast Wi-Fi and a phone line from day one',
            'A reception team to greet your visitors and take your couriers',
            'Meeting rooms and a boardroom for client meetings',
            'Lounge, pantry, in-house café and a podcast studio for clients',
            '24/7 access, with parking at the building',
        ],
        'sections' => [
            ['Pick an Office That Fits Your Team', 'Our private offices come in different sizes, from a small office for two people to rooms for bigger teams. As you hire, you can move to a larger office in the same building. Your address stays the same.', '/images/space/render-boardroom.jpg'],
            ['Why Choose a Serviced Office', 'You skip the fit-out, the furniture shopping and the separate service contracts. One agreement covers your office, the shared spaces and the help you get from our team. Clients find you easily on Sheikh Zayed Road, about nine minutes on foot from Business Bay Metro.', '/images/space/reception.jpg'],
        ],
        'faq_title' => 'Questions About Private Offices',
        'cta_title' => 'Tell Us Your Team Size',
        'cta_text' => "We'll show you the offices that fit and send a written quote.",
        'cta_button' => 'Get a quote',
        'cta_source' => 'quote',
    ],

    'closed-flexi' => [
        'label' => 'Closed Flexi',
        'eyebrow' => 'Closed Flexi',
        'h1' => 'Closed Flexi: A Private Flexi Desk in Dubai',
        'hero' => 'A small cabin with a door that locks, at RAG Biz HQ on Sheikh Zayed Road. Furnished, connected and open to you 24/7.',
        'hero_button' => 'Book a free tour',
        'image' => '/images/space/phone-booth.jpg',
        'image_alt' => 'Cabins along the window corridor at RAG Biz HQ',
        'side_image' => '/images/space/booth-2.jpg',
        'card' => 'A small private cabin with a door that locks. Good for a small team that wants quiet.',
        'included_title' => 'What You Get With Closed Flexi',
        'included' => [
            'A lockable cabin, furnished and connected',
            'A business address on Sheikh Zayed Road',
            'Reception, courier and mail handling',
            'Meeting rooms when you need to see clients',
            'Lounge, pantry and 24/7 access to the centre',
        ],
        'sections' => [
            ['Privacy Without Renting a Full Office', '<a href="/coworking-space">A shared desk</a> puts you on an open floor. Closed Flexi gives you walls and a door instead. It suits a small team that takes calls, keeps files or just likes quiet.', '/images/space/corridor.jpg'],
            ['Start Small, Grow Into a Bigger Space', 'Many teams begin in a cabin. When you hire, you can move to a <a href="/private-office">private office in the same building</a>, and your address stays the same.', '/images/space/render-offices.jpg'],
        ],
        'faq_title' => 'Questions About Closed Flexi',
        'cta_title' => 'Book a Tour and See the Cabins',
        'cta_text' => 'Visit at a time that suits you, early or late.',
        'cta_button' => 'Book a free tour',
        'cta_source' => 'tour',
    ],

    'coworking-space' => [
        'label' => 'Co-working',
        'eyebrow' => 'Co-working',
        'h1' => 'Coworking Space in Dubai With 24/7 Access',
        'hero' => 'A desk on our shared floor at RAG Biz HQ, Sheikh Zayed Road. Work early, late or at the weekend.',
        'hero_button' => 'Book a free tour',
        'image' => '/images/space/window-desks.jpg',
        'image_alt' => 'Window desks on the shared floor at RAG Biz HQ',
        'side_image' => '/images/space/cafe.jpg',
        'card' => 'A seat on our shared floor with fast Wi-Fi and coffee. Good for freelancers and remote workers.',
        'included_title' => "What's Included",
        'included' => [
            'A seat in our shared office space, with fast Wi-Fi',
            'Lounge, pantry and an in-house café',
            'Phone booths for private calls',
            'Meeting rooms for client meetings',
            'Community Arena events and wellness sessions',
        ],
        'sections' => [
            ['Who Co-working Suits', 'Freelancers, remote workers and founders testing the market use our shared floor. You get a proper base on Sheikh Zayed Road without signing for a whole office. Business Bay Metro is about nine minutes away on foot.', '/images/space/library.jpg'],
            ['More Than a Desk', 'Our shared floor is also where our community meets. The Community Arena has hosted AI bootcamps, founder meet-ups and Dubai 30x30 wellness sessions. Our reception team helps with Wi-Fi, printing and anything else you need. When your team grows, you can move to <a href="/closed-flexi">Closed Flexi</a> or a <a href="/private-office">private office here</a>.', '/images/space/arena.jpg'],
        ],
        'faq_title' => 'Questions About Co-working',
        'cta_title' => 'Come and Try the Space',
        'cta_text' => 'Book a free tour and see the shared floor for yourself.',
        'cta_button' => 'Book a free tour',
        'cta_source' => 'tour',
    ],

    'virtual-office' => [
        'label' => 'Virtual Office',
        'eyebrow' => 'Virtual Office',
        'h1' => 'Virtual Office in Dubai on Sheikh Zayed Road',
        'hero' => 'A business address and front-desk support at RAG Biz HQ, without renting a desk.',
        'hero_button' => 'Talk to us',
        'image' => '/images/space/reception.jpg',
        'image_alt' => 'The reception desk at RAG Biz HQ',
        'side_image' => '/images/space/corridor.jpg',
        'card' => '<a href="/virtual-office">A Sheikh Zayed Road business address</a>, with your mail and couriers received at our front desk.',
        'included_title' => 'What Your Virtual Office Includes',
        'included' => [
            'A business address on Sheikh Zayed Road',
            'Mail and couriers received by our front desk',
            'Meeting rooms for client meetings',
            'A move to a desk or office when you are ready',
            'Licence and visa help from our setup team',
        ],
        'sections' => [
            ['Who a Virtual Office Suits', 'It suits founders who work remotely or travel a lot. You get a proper address for your cards, website and post. When a client wants to meet, book one of our meeting rooms. Your company looks settled from day one.', '/images/space/render-boardroom.jpg'],
            ['Ready for a Desk? Move In Any Time', "When you need a place to work, switch to a <a href=\"/coworking-space\">co-working desk</a>, <a href=\"/closed-flexi\">Closed Flexi cabin</a> or <a href=\"/private-office\">private office</a>. It's all in the same building, so your address stays the same.", '/images/space/window-desks.jpg'],
        ],
        'faq_title' => 'Questions About Virtual Offices',
        'cta_title' => 'Ask Us About a Virtual Office',
        'cta_text' => "Call, WhatsApp or send the form. We'll reply with the details.",
        'cta_button' => 'Get in touch',
        'cta_source' => 'contact',
    ],
];
