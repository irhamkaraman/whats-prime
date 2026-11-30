<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        <script>
            (function () {
                var appearance = @json($appearance ?? 'system');
                try {
                    var stored = localStorage.getItem('appearance');
                    if (
                        stored === 'light' ||
                        stored === 'dark' ||
                        stored === 'system'
                    ) {
                        appearance = stored;
                    }
                } catch {}
                var isDark =
                    appearance === 'dark' ||
                    (appearance === 'system' &&
                        window.matchMedia('(prefers-color-scheme: dark)')
                            .matches);
                document.documentElement.classList.toggle('dark', isDark);
                document.documentElement.style.colorScheme = isDark
                    ? 'dark'
                    : 'light';
            })();
        </script>

        @php
            $seoData = $seo ?? app(\App\Services\SeoMetadataService::class)->forRequest(request());
        @endphp

        <meta id="seo-description" name="description" content="{{ $seoData['description'] }}">
        <meta id="seo-keywords" name="keywords" content="{{ $seoData['keywords'] }}">
        <meta id="seo-robots" name="robots" content="{{ $seoData['robots'] }}">
        <link id="seo-canonical" rel="canonical" href="{{ $seoData['canonical'] }}">
        <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ $seoData['sitemapUrl'] }}">
        <link rel="alternate" type="text/plain" title="WhatsPrime LLMs Guide" href="{{ $seoData['llmsUrl'] }}">

        <meta id="seo-og-type" property="og:type" content="{{ $seoData['ogType'] }}">
        <meta id="seo-og-site-name" property="og:site_name" content="{{ $seoData['siteName'] }}">
        <meta id="seo-og-locale" property="og:locale" content="{{ $seoData['locale'] }}">
        <meta id="seo-og-title" property="og:title" content="{{ $seoData['title'] }}">
        <meta id="seo-og-description" property="og:description" content="{{ $seoData['description'] }}">
        <meta id="seo-og-url" property="og:url" content="{{ $seoData['canonical'] }}">
        <meta id="seo-og-image" property="og:image" content="{{ $seoData['ogImage'] }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">

        <meta id="seo-twitter-card" name="twitter:card" content="summary_large_image">
        <meta id="seo-twitter-title" name="twitter:title" content="{{ $seoData['title'] }}">
        <meta id="seo-twitter-description" name="twitter:description" content="{{ $seoData['description'] }}">
        <meta id="seo-twitter-image" name="twitter:image" content="{{ $seoData['ogImage'] }}">

        @if (! empty($seoData['jsonLd']))
            <script id="seo-jsonld" type="application/ld+json">{!! json_encode($seoData['jsonLd'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @else
            <script id="seo-jsonld" type="application/ld+json">[]</script>
        @endif

        @vite(['resources/css/app.css', 'resources/js/app.ts'])
        <x-inertia::head>
            <title>{{ $seoData['title'] }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
