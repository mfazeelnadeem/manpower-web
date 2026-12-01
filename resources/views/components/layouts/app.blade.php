@props([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'ogImage' => null,
    'noindex' => false,
    'transparentHeader' => false,
])

@php
    $resolvedOgImage = $ogImage ?? asset(config('site.seo.og_image'));
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <x-seo-meta
            :title="$title"
            :description="$description"
            :canonical="$canonical"
            :ogImage="$resolvedOgImage"
            :noindex="$noindex"
        />

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="flex min-h-dvh flex-col bg-ivory font-sans text-navy-950 antialiased">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-navy-950 focus:px-4 focus:py-2.5 focus:text-xs focus:font-medium focus:tracking-widest focus:uppercase focus:text-ivory"
        >
            Skip to main content
        </a>

        <x-page-transition />

        <x-site-header :transparent="$transparentHeader" />

        <main id="main-content" data-page-main class="flex-1">
            {{ $slot }}
        </main>

        <x-site-footer />

        @stack('scripts')
    </body>
</html>
