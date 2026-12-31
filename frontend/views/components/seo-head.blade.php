@php
    $siteName = $hospital->hospital_name ?? 'Jan Kalyan Charitable Emergency Hospital';
    $metaTitle = $title ?? ($seo->meta_title ?? $siteName);
    $metaDescription = $description ?? ($seo->meta_description ?? ($hospital->tagline ?? 'Multi-speciality charitable and emergency healthcare hospital.'));
    $metaKeywords = $keywords ?? ($seo->meta_keywords ?? 'hospital, emergency care, doctors, OPD, Jan Kalyan Charitable Emergency Hospital');
    $canonical = $canonical ?? ($seo->canonical_url ?? url()->current());
    $robots = $robots ?? ($seo->robots_directive ?? 'index, follow');
    $ogTitle = $ogTitle ?? ($seo->og_title ?? $metaTitle);
    $ogDescription = $ogDescription ?? ($seo->og_description ?? $metaDescription);
    $ogImage = $ogImage ?? ($seo?->og_image_url ?? $hospital->logo_url);
@endphp

<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<meta name="keywords" content="{{ $metaKeywords }}">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $canonical }}">

<!-- Open Graph -->
<meta property="og:type" content="{{ $ogType ?? 'website' }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ $canonical }}">
@if($ogImage)
<meta property="og:image" content="{{ $ogImage }}">
@endif

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDescription }}">
@if($ogImage)
<meta name="twitter:image" content="{{ $ogImage }}">
@endif

@php
    $hospitalSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Hospital',
        'name' => $siteName,
        'url' => url('/'),
        'logo' => $hospital->logo_url,
        'telephone' => $hospital->primary_phone,
        'email' => $hospital->email,
        'address' => array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $hospital->address,
            'addressLocality' => $hospital->city,
            'addressRegion' => $hospital->state,
            'postalCode' => $hospital->pincode,
            'addressCountry' => 'IN',
        ]),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($hospitalSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

@if(!empty($extraSchema))
<script type="application/ld+json">{!! json_encode($extraSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif

@if(!empty($breadcrumbs) && count($breadcrumbs) > 0)
@php
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => collect($breadcrumbs)->values()->map(function ($crumb, $index) {
            return [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['label'],
                'item' => $crumb['url'] ?? url()->current(),
            ];
        })->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
