@php
    $fonts = config('settings.fonts');
    $headingFont = array_key_exists(setting('font_heading'), $fonts) ? setting('font_heading') : 'Libre Franklin';
    $bodyFont = array_key_exists(setting('font_body'), $fonts) ? setting('font_body') : 'Source Sans 3';
    $fontQuery = collect([$headingFont, $bodyFont])->unique()->map(fn ($f) => 'family=' . $fonts[$f][0])->implode('&');

    $pageTitle = trim($__env->yieldContent('title')) ?: setting('seo_title');
    $pageDescription = trim($__env->yieldContent('description')) ?: setting('seo_description');
    $ogImage = trim($__env->yieldContent('og_image')) ?: (setting_image('img_og') ?? setting_image('img_hero'));
    $canonical = trim($__env->yieldContent('canonical')) ?: url()->current();
    $favicon = setting_image('img_favicon');
@endphp
<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $canonical }}">
    @unless (setting_on('search_indexing'))<meta name="robots" content="noindex, nofollow">@endunless
    @if (setting('google_verification'))<meta name="google-site-verification" content="{{ setting('google_verification') }}">@endif

    {{-- Sharing previews (LinkedIn, WhatsApp, X…) --}}
    <meta property="og:site_name" content="{{ setting('site_name') }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:locale" content="en_GB">
    @if ($ogImage)<meta property="og:image" content="{{ $ogImage }}">@endif
    <meta name="twitter:card" content="summary_large_image">

    @if ($favicon)
        <link rel="icon" href="{{ $favicon }}">
        <link rel="apple-touch-icon" href="{{ $favicon }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    <meta name="theme-color" content="#0B1320">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?{{ $fontQuery }}&display=swap" rel="stylesheet">

    {{-- Global CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">

    {{-- Fonts chosen in Admin > Settings (after style.css so they win) --}}
    <style>
        :root {
            --display: '{{ $headingFont }}', {{ $fonts[$headingFont][1] }};
            --body: '{{ $bodyFont }}', {{ $fonts[$bodyFont][1] }};
        }
    </style>

    {{-- Page-specific CSS --}}
    @stack('styles')

    <script type="application/ld+json">
    {!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => setting('site_name'),
        'url' => url('/'),
        'logo' => setting_image('img_logo'),
        'email' => setting('email'),
        'telephone' => setting('phone_intl') ?: setting('phone'),
        'sameAs' => array_values(array_filter([setting('linkedin_url')])),
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>

    @if (setting('ga_id'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode(setting('ga_id')) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json(setting('ga_id')));
        </script>
    @endif
</head>
<body>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.floating-contact')

    <script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>

    {{-- Page-specific JS --}}
    @stack('scripts')
</body>
</html>
