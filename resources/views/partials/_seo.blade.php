<title>{{ $seo['title'] ?? 'LimoSchedule' }}</title>
<meta name="description" content="{{ $seo['description'] ?? '' }}">
<meta name="author" content="LimoSchedule">
<meta name="robots" content="{{ $seo['robots'] ?? 'index, follow' }}">
@if (($seo['canonical'] ?? null) !== false)
<link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">
@endif
<link rel="icon" type="image/x-icon" href="{{ url('public/favicon.ico') }}?v=3">
<link rel="shortcut icon" href="{{ url('public/favicon.ico') }}?v=3">

<!-- Open Graph -->
<meta property="og:type"        content="{{ $seo['og_type'] ?? 'website' }}">
<meta property="og:url"         content="{{ ($seo['canonical'] ?? null) ?: url()->current() }}">
<meta property="og:title"       content="{{ $seo['title'] ?? 'LimoSchedule' }}">
<meta property="og:description" content="{{ $seo['description'] ?? '' }}">
<meta property="og:image"       content="{{ $seo['og_image'] ?? url('public/assets/images/og/limoschedule-og.jpg') }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="en_US">
<meta property="og:site_name"   content="LimoSchedule">
@if (!empty($seo['og_published_time']))
<meta property="article:published_time" content="{{ $seo['og_published_time'] }}">
@endif
@if (!empty($seo['og_section']))
<meta property="article:section" content="{{ $seo['og_section'] }}">
@endif

<!-- Twitter Card -->
<meta name="twitter:card"        content="{{ $seo['twitter_card'] ?? 'summary_large_image' }}">
<meta name="twitter:title"       content="{{ $seo['title'] ?? 'LimoSchedule' }}">
<meta name="twitter:description" content="{{ $seo['description'] ?? '' }}">
<meta name="twitter:image"       content="{{ $seo['og_image'] ?? url('public/assets/images/og/limoschedule-og.jpg') }}">
<link rel="alternate" type="text/plain" title="LLM summary" href="{{ url('/llms.txt') }}">
