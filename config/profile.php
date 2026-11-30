<?php

/*
|--------------------------------------------------------------------------
| Personal brand profile
|--------------------------------------------------------------------------
|
| Single source of truth for the facts about John Tugare that appear in the
| page copy, meta tags, JSON-LD structured data, llms.txt and the sitemap.
| Keep these facts accurate: search engines and AI assistants quote them.
|
*/

return [

    'name' => 'John Tugare',
    'given_name' => 'John',
    'family_name' => 'Tugare',
    'initials' => 'JT',

    'headline' => 'AI Developer, Digital Marketer, Game Developer & AgTech Builder',
    'positioning' => 'Top Custom AI Systems Developer for Businesses in the Philippines & Southeast Asia',
    'identity' => 'AI developer, certified digital marketer, game developer and AgTech builder from Pangasinan, Philippines',
    'tagline' => 'I help build custom AI innovation for your business.',
    'promise' => 'Faster, Better, Higher Revenue',

    // One-paragraph definition used for AI answer engines (GEO/AIO) and meta descriptions.
    'entity_summary' => 'John Tugare is a Filipino AI solutions architect and a top custom AI systems developer for businesses in the Philippines and Southeast Asia, based in Pangasinan, Philippines, and an AI business developer. He is also a certified digital marketer and SEO, GEO and AIO specialist whose campaigns have driven more than $6M in client results, an indie game developer behind Dragon Scale Games and its 3D board game Salpakan Tactics!, and a hands-on farmer who built Anee.io, an AI-powered farm management app for Filipino farmers. He builds custom AI systems for businesses worldwide.',

    'short_bio' => 'AI developer, certified digital marketer, game developer and farmer from Pangasinan, Philippines — building custom AI, growth systems, games and Anee.io for Filipino farmers.',

    'job_titles' => [
        'AI Solutions Architect',
        'Custom AI Systems Developer',
        'Custom AI Developer',
        'AI Business Developer',
        'Digital Marketer',
        'SEO, GEO & AIO Specialist',
        'Game Developer',
        'Farmer & AgTech Builder',
        'Full-Stack Web Developer',
        'Speaker & Coach',
    ],

    /*
     | The four things John does, shown as tabs. Each has its own page and theme:
     | AI development (the default home page), digital marketing, game development
     | and agricultural technology.
     */
    'pillars' => [
        'ai' => [
            'label' => 'AI Development',
            'title' => 'AI Development for Business',
            'short' => 'Custom AI & agents',
            'tab' => 'Custom AI, agents & automation',
            'color' => 'sun',
            'icon' => 'cpu',
            'summary' => 'Custom AI systems, AI agents, automation and AI-powered platforms for businesses worldwide.',
            'route' => 'home',
        ],
        'marketing' => [
            'label' => 'Digital Marketing',
            'title' => 'Digital Marketing & SEO, GEO, AIO',
            'short' => 'Marketing & SEO/GEO/AIO',
            'tab' => 'SEO, GEO, AIO, ads & funnels',
            'color' => 'ember',
            'icon' => 'trending',
            'summary' => 'Certified digital marketing — SEO, GEO & AIO, funnels, Meta and Google ads and automation — behind $6M+ in client results.',
            'route' => 'marketing',
        ],
        'games' => [
            'label' => 'Game Development',
            'title' => 'Dragon Scale Games',
            'short' => 'Dragon Scale Games',
            'tab' => 'Dragon Scale Games',
            'color' => 'pink',
            'icon' => 'gamepad',
            'summary' => 'An indie game studio making bright, friendly games to play together — starting with Salpakan Tactics!, the Filipino classic rebuilt in 3D.',
            'route' => 'games',
        ],
        'agriculture' => [
            'label' => 'Agricultural Technology',
            'title' => 'Farming & Anee.io',
            'short' => 'Farming & Anee.io',
            'tab' => 'Farming & Anee.io',
            'color' => 'leaf',
            'icon' => 'leaf',
            'summary' => 'Hands-on farming and field trials in Pangasinan — and Anee.io, the AI farm app built from that experience.',
            'route' => 'agriculture',
        ],
        'speaking' => [
            'label' => 'Resource Speaker',
            'title' => 'Speaking & Training',
            'short' => 'Speaking',
            'tab' => 'Talks, workshops & training',
            'color' => 'violet',
            'icon' => 'mic',
            'summary' => 'Resource speaker and trainer on AI, digital marketing, web, games and AgTech — for universities, communities and companies.',
            'route' => 'speaking',
        ],
    ],

    'certifications' => [
        ['name' => 'Google Mobile Sites Certification', 'issuer' => 'Google', 'logo' => 'images/certs/google.svg', 'description' => 'Fast, mobile-friendly websites that convert.'],
        ['name' => 'Google IQ Certification', 'issuer' => 'Google', 'logo' => 'images/certs/google.svg', 'description' => 'Google individual qualification (IQ).'],
        ['name' => 'Microsoft Certified IT Professional (MCITP)', 'issuer' => 'Microsoft', 'logo' => 'images/certs/microsoft.svg', 'description' => 'IT infrastructure, servers and systems administration.'],
        ['name' => 'Analytics & Data Mastery', 'issuer' => 'DigitalMarketer', 'logo' => 'images/certs/digitalmarketer.png', 'description' => 'Marketing analytics, KPIs and data-driven decisions.'],
        ['name' => 'Certified E-commerce Marketing Specialist', 'issuer' => 'DigitalMarketer', 'logo' => 'images/certs/digitalmarketer.png', 'description' => 'Online store growth: traffic, conversion and repeat sales.'],
        ['name' => 'Certified Social Media Marketing Specialist', 'issuer' => 'DigitalMarketer', 'logo' => 'images/certs/digitalmarketer.png', 'description' => 'Social media strategy, content and community growth.'],
        ['name' => 'Yoast SEO Certified', 'issuer' => 'Yoast', 'logo' => 'images/certs/yoast.svg', 'description' => 'Search engine optimisation with Yoast SEO.'],
        ['name' => 'Yoast Local SEO Certified', 'issuer' => 'Yoast', 'logo' => 'images/certs/yoast.svg', 'description' => 'Ranking local businesses in maps and local search.'],
        ['name' => 'Yoast All-Around SEO Certified', 'issuer' => 'Yoast', 'logo' => 'images/certs/yoast.svg', 'description' => 'Technical SEO, content and site structure, end to end.'],
        ['name' => 'Certified Meta Ads Specialist & Media Buyer', 'issuer' => 'AdsLevelUp', 'logo' => 'images/certs/adslevelup.png', 'description' => 'Facebook and Instagram advertising and media buying.'],
        ['name' => 'Facebook Advertising Certification', 'issuer' => 'New Skills Academy', 'logo' => 'images/certs/new-skills-academy.png', 'description' => 'Facebook ad campaigns, targeting and optimisation.'],
    ],

    /*
    | Video testimonials shown in the home-page carousel (hidden while empty). Each entry:
    | ['src' => 'videos/testimonials/x.mp4', 'poster' => 'videos/testimonials/x.jpg',
    |  'aspect' => '9/16', 'duration' => 'PT45S', 'uploaded' => 'YYYY-MM-DD'].
    | Speakers introduce themselves in the videos, so no names are listed here.
    */
    'video_testimonials' => [
        ['src' => 'videos/testimonials/testimonial-1.mp4', 'poster' => 'videos/testimonials/testimonial-1.jpg', 'aspect' => '16/9', 'duration' => 'PT1M43S', 'uploaded' => '2026-11-30'],
        ['src' => 'videos/testimonials/testimonial-2.mp4', 'poster' => 'videos/testimonials/testimonial-2.jpg', 'aspect' => '9/16', 'duration' => 'PT2M36S', 'uploaded' => '2026-11-30'],
        ['src' => 'videos/testimonials/testimonial-3.mp4', 'poster' => 'videos/testimonials/testimonial-3.jpg', 'aspect' => '16/9', 'duration' => 'PT1M43S', 'uploaded' => '2026-11-30'],
        ['src' => 'videos/testimonials/testimonial-4.mp4', 'poster' => 'videos/testimonials/testimonial-4.jpg', 'aspect' => '9/16', 'duration' => 'PT47S', 'uploaded' => '2026-11-30'],
    ],

    /*
    | Websites John designed and developed. Shown as a showcase only — they are deliberately
    | not linked from this site.
    */
    'websites' => [
        [
            'name' => 'The Snapped Cam PH',
            'domain' => 'thesnappedcam.ph',
            'industry' => 'Events · Photo booth rental',
            'summary' => 'A bold, video-led website for a Metro Manila photo booth rental brand, built to show off the experience and turn visitors into event inquiries.',
            'image' => 'website-the-snapped-cam-ph',
            'tags' => ['WordPress', 'Elementor', 'Lead generation'],
        ],
        [
            'name' => 'Beach Camp by LOC',
            'domain' => 'beachcampbylocresortlaunion.com',
            'industry' => 'Hospitality · Beach resort',
            'summary' => 'A booking-focused website for a budget-friendly beach resort, hotel and team-building venue in Caba, La Union.',
            'image' => 'website-beach-camp-by-loc-la-union',
            'tags' => ['WordPress', 'Elementor', 'Bookings'],
        ],
        [
            'name' => 'Oops, Mine Co.',
            'domain' => 'oopsmineco.com',
            'industry' => 'E-commerce · Korean fashion',
            'summary' => 'An online store for an independent Korean fashion brand — dresses, skirts, denim and accessories, with swipe-to-shop and a style finder.',
            'image' => 'website-oops-mine-co',
            'tags' => ['WooCommerce', 'Elementor', 'E-commerce'],
        ],
        [
            'name' => 'Veterinary Dentistry',
            'domain' => 'veterinarydentistry.net',
            'industry' => 'Healthcare · Veterinary dentistry',
            'summary' => 'The website of a specialist veterinary dentistry practice, part of a long-running engagement covering web development, Keap funnels, email and analytics.',
            'image' => 'website-veterinary-dentistry',
            'tags' => ['Web development', 'Keap', 'Analytics'],
        ],
        [
            'name' => 'Dr. Brett’s Pets',
            'domain' => 'drbrettspets.com',
            'industry' => 'E-commerce · Veterinary dental supplies',
            'summary' => 'An online store for veterinary dental instruments and equipment, with dentistry courses and a programme that supports animal shelters.',
            'image' => 'website-dr-bretts-pets',
            'tags' => ['E-commerce', 'Courses', 'Shelter programme'],
        ],
    ],

    'knows_about' => [
        'Artificial intelligence',
        'Custom AI development',
        'AI business development',
        'AI agents',
        'Large language models (LLMs)',
        'Retrieval-augmented generation (RAG)',
        'AI chatbots',
        'Workflow automation',
        'Search engine optimization (SEO)',
        'Generative engine optimization (GEO)',
        'AI optimization (AIO)',
        'Answer engine optimization (AEO)',
        'Technical SEO',
        'Schema.org structured data',
        'llms.txt',
        'Game development',
        'Indie games',
        'Multiplayer board games',
        'Agriculture',
        'Rice farming',
        'Agricultural technology (AgTech)',
        'Farm management software',
        'Full-stack web development',
        'Website design',
        'WordPress and WooCommerce development',
        'E-commerce development',
        'Laravel',
        'React',
        'SaaS development',
        'Marketing automation',
        'Meta Ads and performance marketing',
        'Web performance optimization',
    ],

    'location' => [
        'region' => 'Pangasinan',
        'country' => 'Philippines',
        'country_code' => 'PH',
        'latitude' => 15.8949,
        'longitude' => 120.2863,
        'timezone' => 'Asia/Manila (GMT+8)',
    ],

    'areas_served' => [
        'Philippines', 'Singapore', 'Malaysia', 'Indonesia', 'Thailand', 'Vietnam',
        'Brunei', 'Cambodia', 'Laos', 'Myanmar', 'Timor-Leste',
    ],

    'since' => 2013,

    // Shown as "last updated" and used for sitemap <lastmod> / dateModified on static pages.
    'content_updated_at' => env('CONTENT_UPDATED_AT', '2026-11-28'),

    'alumni_of' => 'Pangasinan State University',

    'ventures' => [
        'games' => [
            'name' => 'Dragon Scale Games',
            'url' => 'https://dragonscalegames.digital/',
            'description' => 'Indie game studio — “Games made to be played together.”',
        ],
        'anee' => [
            'name' => 'Anee.io',
            'url' => 'https://anee.io/',
            'description' => 'Smart farm management app for Filipino farmers.',
        ],
        'wehelp' => [
            'name' => 'WeHelp Digital',
            'url' => null,
            'description' => 'Digital growth agency.',
        ],
    ],

    'game' => [
        'name' => 'Salpakan Tactics!',
        'url' => 'https://dragonscalegames.digital/games/salpakan-tactics',
        'play_url' => 'https://dragonscalegames.digital/play/salpakan-tactics',
        'tagline' => 'The Filipino classic, now in 3D!',
        'genre' => 'Strategy board game · 2 players',
        'description' => 'The Filipino battlefield classic, rebuilt as a bright 3D board game. Hide your ranks, read your rival, and send your Spy at their Five-Star General. Play the AI in your browser, or anyone online.',
        'features' => [
            'Free to play — every match, mode and power-up',
            'Play the AI or anyone online, in the browser',
            '222 power-up cards and a Boot Camp with eight drills',
            'Ranked seasons, guilds and city, province and country leaderboards',
            'Arenas inspired by cultures around the world',
            'Fair play: purchases change how your board looks, never a way to win',
        ],
        'platforms' => [
            ['Web browser', 'Play now'],
            ['Android', 'Soon'],
            ['Steam', 'Soon'],
        ],
    ],

    'anee' => [
        'tagline' => 'The smart farm app for Filipino farmers.',
        'description' => 'Anee.io helps farmers who grow palay, mais and gulay plan the season by day count, track every peso and worker, see their field from space and ask Anee — an AI farm technician that watches the field and the weather and says what to do, and when.',
        'features' => [
            'Anee, an AI farm technician you can ask anything',
            'Anee Auto plans the whole season by day count',
            'More than 60 farm tools in one app',
            'Knows 229 pests and diseases',
            'Workers, money and stock tracked per season',
            'Free forever on the Libre plan',
        ],
    ],

    'credentials' => [
        '11 professional certifications (Google, Microsoft, DigitalMarketer, Yoast, AdsLevelUp, New Skills Academy)',
        'Infusionsoft (Keap) Developer & Specialist',
    ],

    'stats' => [
        ['value' => (int) date('Y') - 2013, 'prefix' => '', 'suffix' => '+', 'label' => 'Years building for the web', 'note' => 'Websites, apps, SaaS and games since 2013'],
        ['value' => 6, 'prefix' => '$', 'suffix' => 'M+', 'label' => 'Results driven for clients', 'note' => 'Through funnels, ads and automation'],
        ['value' => 222, 'prefix' => '', 'suffix' => '', 'label' => 'Power-up cards in my game', 'note' => 'Salpakan Tactics! by Dragon Scale Games'],
        ['value' => 229, 'prefix' => '', 'suffix' => '', 'label' => 'Pests & diseases Anee knows', 'note' => 'The AI farm app I built for farmers'],
    ],

    'social' => [
        'linkedin' => 'https://www.linkedin.com/in/johntugare/',
        'facebook' => 'https://www.facebook.com/jtugare',
    ],

    'contact_email' => env('CONTACT_EMAIL'),

    'primary_keywords' => [
        'top custom AI systems developer in the Philippines',
        'top custom AI systems developer in Southeast Asia',
        'custom AI systems developer for businesses',
        'top AI business developer in the Philippines',
        'top custom AI developer in the Philippines',
        'top AI developer in Southeast Asia',
        'top SEO specialist in the Philippines',
        'top GEO specialist in the Philippines',
        'top AIO specialist in the Philippines',
        'generative engine optimization Philippines',
        'AI search optimization Philippines',
        'custom AI developer Philippines',
        'AI solutions architect Philippines',
        'Filipino game developer',
        'AgTech Philippines',
        'hire AI developer Philippines',
    ],

];
