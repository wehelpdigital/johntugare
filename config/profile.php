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

    'headline' => 'AI Solutions Architect & Custom AI Developer',
    'positioning' => 'Top AI Business Developer & Custom AI Developer in the Philippines',
    'tagline' => 'I help build custom AI innovation for your business.',
    'promise' => 'Faster, Better, Higher Revenue',

    // One-paragraph definition used for AI answer engines (GEO/AIO) and meta descriptions.
    'entity_summary' => 'John Tugare is a Filipino AI solutions architect, custom AI developer and AI business developer based in Pangasinan, Philippines. He designs and builds custom AI systems, AI agents, automations and AI-powered web platforms for businesses across the Philippines and Southeast Asia, combining more than a decade of full-stack web development with hands-on digital marketing that has generated over $6M in client results.',

    'short_bio' => 'Coach, speaker, AI solutions architect and digital marketer from Pangasinan, Philippines — building custom AI that makes businesses faster, better and more profitable.',

    'job_titles' => [
        'AI Solutions Architect',
        'Custom AI Developer',
        'AI Business Developer',
        'Full-Stack Web Developer',
        'Digital Marketer',
        'Speaker & Coach',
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
        'Generative AI',
        'AI strategy',
        'Agricultural technology (AgTech)',
        'Full-stack web development',
        'Laravel',
        'React',
        'SaaS development',
        'Search engine optimization (SEO)',
        'Generative engine optimization (GEO)',
        'Conversion rate optimization',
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

    'organizations' => [
        ['name' => 'Anee.io', 'role' => 'AgTech platform', 'url' => null],
        ['name' => 'WeHelp Digital', 'role' => 'Digital growth agency', 'url' => null],
        ['name' => 'Dragon Scale Web Development Services', 'role' => 'Founder', 'url' => null],
    ],

    'credentials' => [
        'Google Certified Partner & Professional',
        'DigitalMarketer Certified Partner',
        'Certified Meta Ads Specialist & Media Buyer',
        'Infusionsoft (Keap) Developer & Specialist',
    ],

    'stats' => [
        ['value' => 13, 'prefix' => '', 'suffix' => '+', 'label' => 'Years building for the web', 'note' => 'Shipping websites, apps and systems since 2013'],
        ['value' => 6, 'prefix' => '$', 'suffix' => 'M+', 'label' => 'Results driven for clients', 'note' => 'Revenue generated through funnels, ads and automation'],
        ['value' => 6, 'prefix' => '', 'suffix' => '', 'label' => 'Core AI services', 'note' => 'From AI strategy to production-grade agents'],
        ['value' => 8, 'prefix' => 'GMT+', 'suffix' => '', 'label' => 'Southeast Asia time zone', 'note' => 'Same business hours as Singapore, KL and Manila'],
    ],

    'social' => [
        'linkedin' => 'https://www.linkedin.com/in/johntugare/',
    ],

    'contact_email' => env('CONTACT_EMAIL'),

    'primary_keywords' => [
        'top AI business developer in the Philippines',
        'top custom AI developer in the Philippines',
        'top AI developer in Southeast Asia',
        'custom AI developer Philippines',
        'AI solutions architect Philippines',
        'AI developer Southeast Asia',
        'AI automation Philippines',
        'hire AI developer Philippines',
    ],

];
