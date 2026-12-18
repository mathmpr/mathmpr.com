<meta name="description" content="{{ $description }}">
<meta name="author" content="Matheus Prado Rodrigues">
<meta name="robots" content="index, follow, max-image-preview:large">
<link rel="canonical" href="{{ $canonicalUrl }}">
@foreach($alternateUrls as $locale => $url)
<link rel="alternate" hreflang="{{ $locale }}" href="{{ $url }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ $alternateUrls['pt'] ?? reset($alternateUrls) }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:site_name" content="Matheus Prado Rodrigues">
<meta property="og:locale" content="{{ ['pt' => 'pt_BR', 'en' => 'en_US', 'es' => 'es_ES'][$lang] }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $imageUrl }}">
<meta property="og:image:alt" content="{{ trans('profile.photo') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $imageUrl }}">
