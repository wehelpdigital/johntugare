@props([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'image' => null,
    'imageAlt' => null,
    'type' => 'website',
    'schema' => [],
    'noindex' => false,
    'published' => null,
    'modified' => null,
])
@php
    $iconVersion = substr((string) md5_file(public_path('favicon.svg')), 0, 8);
    $profile = config('profile');
    $title = $title ?: $profile['name'].' — '.$profile['positioning'];
    $fullTitle = str_contains($title, $profile['name']) ? $title : $title.' | '.$profile['name'];
    $description = $description ?: \Illuminate\Support\Str::limit($profile['entity_summary'], 158);
    $canonical = $canonical ?: url()->current();
    $image = $image ?: asset('images/og-john-tugare.jpg');
    $imageAlt = $imageAlt ?: $profile['name'].' — custom AI developer and AI business developer in the Philippines';
@endphp
<!DOCTYPE html>
<html lang="en-PH" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <script>document.documentElement.classList.replace('no-js', 'js');</script>

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    <link rel="alternate" hreflang="en-PH" href="{{ $canonical }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonical }}">
    <meta name="robots" content="{{ $noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}">
    <meta name="author" content="{{ $profile['name'] }}">
    <meta name="creator" content="{{ $profile['name'] }}">
    <meta name="keywords" content="{{ implode(', ', array_merge(['John Tugare'], $profile['primary_keywords'])) }}">

    {{-- Local / regional signals (GEO) --}}
    <meta name="geo.region" content="PH-PAN">
    <meta name="geo.placename" content="Pangasinan, Philippines">
    <meta name="geo.position" content="{{ $profile['location']['latitude'] }};{{ $profile['location']['longitude'] }}">
    <meta name="ICBM" content="{{ $profile['location']['latitude'] }}, {{ $profile['location']['longitude'] }}">

    {{-- Open Graph / social --}}
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:site_name" content="{{ $profile['name'] }}">
    <meta property="og:locale" content="en_PH">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $imageAlt }}">
    @if ($type === 'profile')
        <meta property="profile:first_name" content="{{ $profile['given_name'] }}">
        <meta property="profile:last_name" content="{{ $profile['family_name'] }}">
        <meta property="profile:username" content="johntugare">
    @endif
    @if ($type === 'article')
        <meta property="article:author" content="{{ $profile['social']['linkedin'] }}">
        @if ($published)<meta property="article:published_time" content="{{ $published }}">@endif
        @if ($modified)<meta property="article:modified_time" content="{{ $modified }}">@endif
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $image }}">
    <meta name="twitter:image:alt" content="{{ $imageAlt }}">

    {{-- Identity, discovery & app --}}
    <link rel="me" href="{{ $profile['social']['linkedin'] }}">
    <link rel="author" href="{{ route('about') }}">
    <link rel="alternate" type="text/markdown" href="{{ route('llms') }}" title="{{ $profile['name'] }} — llms.txt">
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v={{ $iconVersion }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v={{ $iconVersion }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}?v={{ $iconVersion }}" sizes="48x48">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v={{ $iconVersion }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}?v={{ $iconVersion }}">
    <meta name="theme-color" content="#ffffff">
    <meta name="color-scheme" content="light">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <script type="application/ld+json">{!! \App\Support\Schema::render(array_merge(\App\Support\Schema::base(), $schema)) !!}</script>
</head>
<body class="min-h-screen">
    <a href="#main" class="skip-link">Skip to content</a>
    <div class="scroll-progress" data-scroll-progress aria-hidden="true"></div>

    <x-site.header />

    <main id="main">
        {{ $slot }}
    </main>

    <x-site.footer />
</body>
</html>
