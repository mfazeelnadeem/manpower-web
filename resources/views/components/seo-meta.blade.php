@props([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'ogImage' => null,
    'noindex' => false,
])

@php
    $brandName = config('site.brand.legal_name');
    $separator = config('site.seo.title_separator', '—');
    $resolvedTitle = $title
        ? "{$title} {$separator} {$brandName}"
        : config('site.seo.default_title');
    $resolvedDescription = $description ?? config('site.seo.default_description');
    $resolvedCanonical = $canonical ?? url()->current();
    $schemaData = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $brandName,
        'url' => config('app.url'),
        'email' => config('site.contact.email'),
        'telephone' => config('site.contact.phone'),
    ];
@endphp

<title>{{ $resolvedTitle }}</title>
<meta name="description" content="{{ $resolvedDescription }}">
<meta name="theme-color" content="#071B33">
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
<link rel="apple-touch-icon" href="{{ asset('favicon-32x32.png') }}">
<link rel="canonical" href="{{ $resolvedCanonical }}">

@if ($noindex)
    <meta name="robots" content="noindex, nofollow">
@endif

<meta property="og:type" content="{{ config('site.seo.og_type', 'website') }}">
<meta property="og:site_name" content="{{ $brandName }}">
<meta property="og:title" content="{{ $resolvedTitle }}">
<meta property="og:description" content="{{ $resolvedDescription }}">
<meta property="og:url" content="{{ $resolvedCanonical }}">
@if ($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
@endif

<meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $resolvedTitle }}">
<meta name="twitter:description" content="{{ $resolvedDescription }}">

<script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
