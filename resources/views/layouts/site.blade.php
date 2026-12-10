<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $seoPage = match (request()->route()?->getName()) {
            'home' => 'home',
            'about' => 'about',
            'products' => 'products',
            'news' => 'news',
            default => null,
        };
        $seoItems = \App\Models\CmsSection::seoMetas(\App\Models\CmsSection::content('seo.metas'));
        $seo = $seoPage ? collect($seoItems)->firstWhere('page', $seoPage) : null;
        $pageTitle = ($seo['meta_title'] ?? '') !== '' ? $seo['meta_title'] : (trim($__env->yieldContent('title')) ?: 'ISS — Solusi Alat Kesehatan Terpercaya untuk Indonesia');
        $pageDescription = ($seo['meta_description'] ?? '') !== '' ? $seo['meta_description'] : (trim($__env->yieldContent('meta_description')) ?: 'PT Interskala Sehat Sejahtera mengimpor dan mendistribusikan alat kesehatan berkualitas ke seluruh Indonesia, dengan fokus pada solusi hemodialisis.');
        $canonicalUrl = ($seo['canonical_url'] ?? '') !== '' ? $seo['canonical_url'] : request()->url();
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    @if (($seo['robots_index'] ?? '1') !== '1')
        <meta name="robots" content="noindex,nofollow">
    @endif
    <meta name="theme-color" content="#062f3a">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ISS — Interskala Sehat Sejahtera">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ asset('images/hero-building.jpg') }}">

    <link rel="icon" href="{{ asset('favicon.png') }}?v=4" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=4">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-sand-50 font-sans text-slate-600">
    <a href="#main" class="sr-only z-[100] rounded-full bg-iss-950 px-5 py-3 text-sm font-semibold text-white focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
        Lewati ke konten utama
    </a>

    @include('partials.site-header')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.site-footer')
</body>
</html>
