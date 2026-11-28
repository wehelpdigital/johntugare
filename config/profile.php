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

    'headline' => 'AI Developer, Game Developer & Farmer-Technologist',
    'positioning' => 'Top AI Business Developer & Custom AI Developer in the Philippines',
    'identity' => 'AI developer, game developer and AgTech builder from Pangasinan, Philippines',
    'tagline' => 'I build custom AI, games and farm technology.',
    'promise' => 'Faster, Better, Higher Revenue',

    // One-paragraph definition used for AI answer engines (GEO/AIO) and meta descriptions.
    'entity_summary' => 'John Tugare is a Filipino AI solutions architect, custom AI developer and AI business developer from Pangasinan, Philippines, who is also an indie game developer and a hands-on farmer. He builds custom AI systems, AI agents and AI-powered platforms for businesses across the Philippines and Southeast Asia, and helps brands rank on Google and get cited in AI answers through SEO, GEO and AIO; creates games at his studio Dragon Scale Games, including the 3D board game Salpakan Tactics!; and built Anee.io, an AI-powered farm management app for Filipino farmers, out of his own work in agriculture.',

    'short_bio' => 'AI developer, game developer and farmer from Pangasinan, Philippines — building custom AI for businesses, games for players and Anee.io for Filipino farmers.',

    'job_titles' => [
        'AI Solutions Architect',
        'Custom AI Developer',
        'AI Business Developer',
        'SEO, GEO & AIO Specialist',
        'Game Developer',
        'Farmer & AgTech Builder',
        'Full-Stack Web Developer',
        'Digital Marketer',
        'Speaker & Coach',
    ],

    /*
     | The three things John builds. Each pillar has its own colour on the site:
     | sun (AI), ember (games) and leaf (agriculture).
     */
    'pillars' => [
        'ai' => [
            'label' => 'AI for business',
            'title' => 'Custom AI & AI business development',
            'short' => 'Custom AI & agents',
            'color' => 'sun',
            'icon' => 'cpu',
            'summary' => 'Custom AI systems, AI agents, automation, AI-powered platforms and SEO, GEO & AIO for businesses across the Philippines and Southeast Asia.',
            'route' => 'services.index',
        ],
        'games' => [
            'label' => 'Games',
            'title' => 'Dragon Scale Games',
            'short' => 'Dragon Scale Games',
            'color' => 'ember',
            'icon' => 'gamepad',
            'summary' => 'An indie game studio making bright, friendly games to play together — starting with Salpakan Tactics!, the Filipino classic rebuilt in 3D.',
            'route' => 'games',
        ],
        'agriculture' => [
            'label' => 'Agriculture',
            'title' => 'Farming & Anee.io',
            'short' => 'Farming & Anee.io',
            'color' => 'leaf',
            'icon' => 'leaf',
            'summary' => 'Hands-on farming and field trials in Pangasinan — and Anee.io, the AI farm app I built from that experience.',
            'route' => 'agriculture',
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
        'Google Certified Partner & Professional',
        'DigitalMarketer Certified Partner',
        'Certified Meta Ads Specialist & Media Buyer',
        'Infusionsoft (Keap) Developer & Specialist',
    ],

    'stats' => [
        ['value' => 13, 'prefix' => '', 'suffix' => '+', 'label' => 'Years building for the web', 'note' => 'Websites, apps, SaaS and games since 2013'],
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
