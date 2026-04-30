@php
    $seo = \App\Services\SEOService::getMeta(request()->route() ? request()->route()->getName() : null);
@endphp

<!-- Primary Meta Tags -->
<title>{{ $seo['title'] }}</title>
<meta name="title" content="{{ $seo['title'] }}">
<meta name="description" content="{{ $seo['description'] }}">
<meta name="keywords" content="{{ $seo['keywords'] }}">
<meta name="author" content="VLA Softwares">
<meta name="robots" content="index, follow">
<meta name="language" content="English">
<meta name="revisit-after" content="7 days">

<!-- Canonical URL -->
<link rel="canonical" href="{{ $seo['canonical'] }}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="{{ $seo['canonical'] }}">
<meta property="og:title" content="{{ $seo['title'] }}">
<meta property="og:description" content="{{ $seo['description'] }}">
<meta property="og:image" content="{{ $seo['image'] }}">
<meta property="og:site_name" content="{{ $seo['site_name'] }}">
<meta property="og:locale" content="en_US">

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ $seo['canonical'] }}">
<meta property="twitter:title" content="{{ $seo['title'] }}">
<meta property="twitter:description" content="{{ $seo['description'] }}">
<meta property="twitter:image" content="{{ $seo['image'] }}">
<meta property="twitter:site" content="{{ $seo['twitter_handle'] }}">
<meta property="twitter:creator" content="{{ $seo['twitter_handle'] }}">

<!-- Favicon -->
<link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
<link rel="apple-touch-icon" href="{{ asset('logo.png') }}">
<link rel="shortcut icon" href="{{ asset('logo.png') }}">

<!-- Structured Data -->
<script type="application/ld+json">
{!! \App\Services\SEOService::getOrganizationSchema() !!}
</script>

<script type="application/ld+json">
{!! \App\Services\SEOService::getWebApplicationSchema(request()->route() ? request()->route()->getName() : null) !!}
</script>
