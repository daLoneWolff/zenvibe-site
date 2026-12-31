@php
  $isHome = trim($page?->path ?? '', '/') === '';
@endphp
<!doctype html>
<html lang="en-NP">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="theme-color" content="#0c1934">
  <title>{{ $seo['title'] ?? '' }}</title>
  <meta name="description" content="{{ $seo['description'] ?? '' }}">
  <meta name="robots" content="{{ $seo['robots'] ?? 'index,follow' }}">
  <link rel="canonical" href="{{ $seo['canonical'] ?? '' }}">
  <meta property="og:title" content="{{ $seo['og_title'] ?: ($seo['title'] ?? '') }}">
  <meta property="og:description" content="{{ $seo['og_description'] ?: ($seo['description'] ?? '') }}">
  <meta property="og:url" content="{{ $seo['canonical'] ?? '' }}">
  <meta property="og:type" content="{{ $ogType ?? 'website' }}">
  <meta property="og:image" content="{{ $seo['image'] ?? '' }}">
  <link rel="icon" type="image/png" sizes="256x256" href="/favicon.png?v={{ filemtime(public_path('favicon.png')) }}">
  <link rel="apple-touch-icon" href="/favicon.png?v={{ filemtime(public_path('favicon.png')) }}">
  <link rel="preload" href="/assets/vibezen-wordmark.svg?v={{ filemtime(public_path('assets/vibezen-wordmark.svg')) }}" as="image" type="image/svg+xml">
  <link rel="preload" href="/assets/fonts/instrument-sans.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/assets/fonts/special-gothic-expanded-one.woff2" as="font" type="font/woff2" crossorigin>
  @if($isHome)
    <link rel="preload" href="/assets/fonts/comforter-brush.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="preload" as="image" href="/assets/home/hero-spark-hands.jpg" fetchpriority="high">
  @endif
  <script>
    try {
      document.documentElement.dataset.theme = "light";
      var _vzDk = localStorage.getItem("vz_dark_preview");
      if (_vzDk === "obsidian" || _vzDk === "navy" || _vzDk === "slate") {
        document.documentElement.setAttribute("data-dark-style", "obsidian");
      }
    } catch {}
  </script>
  <link rel="stylesheet" href="/assets/style.css">
  <link rel="stylesheet" href="/assets/theme.css">
  <link rel="stylesheet" href="/assets/archive.css">
  <link rel="stylesheet" href="/assets/motion.css">
  <link rel="stylesheet" href="/assets/services.css">
  <link rel="stylesheet" href="/assets/solutions.css">
  <link rel="stylesheet" href="/assets/footer.css">
  <link rel="stylesheet" href="/assets/vibezen-redesign.css?v={{ filemtime(public_path('assets/vibezen-redesign.css')) }}">
  @if($isHome)
    <link rel="stylesheet" href="/assets/hero-spark.css?v={{ filemtime(public_path('assets/hero-spark.css')) }}">
  @endif
  @if(!empty($schema))
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) !!}</script>
  @endif
  <meta name="keywords" content="{{ $seo['keywords'] ?? '' }}">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $seo['og_title'] ?: ($seo['title'] ?? '') }}">
  <meta name="twitter:description" content="{{ $seo['og_description'] ?: ($seo['description'] ?? '') }}">
  <meta name="twitter:image" content="{{ $seo['image'] ?? '' }}">
  @if(!empty($themeCss))
    <style>html:not([data-theme=dark]),html:not([data-theme=dark]) body{!! '{'.$themeCss.'}' !!}html:not([data-theme=dark]) .btn{background:var(--blue)}</style>
  @endif
</head>
<body id="top" class="{{ $isHome ? 'is-home' : 'is-inner' }}">
  <x-site.header :page="$page" :services="$services ?? collect()" :solutions="$solutions ?? collect()" />
  <main id="content">
    @yield('content')
  </main>
  <x-site.footer :page="$page" :services="$services ?? collect()" :solutions="$solutions ?? collect()" :projects="$projects ?? collect()" :posts="$posts ?? collect()" />
  <x-site.christmas-promo />
  <div id="cursor-trail-root" style="display:contents"></div>
  <script defer src="/assets/main.js?v={{ filemtime(public_path('assets/main.js')) }}"></script>
  <script defer src="/assets/motion.js"></script>
  <script defer src="/assets/services.js"></script>
  <script defer src="/assets/solutions.js"></script>
  <script defer src="/assets/footer.js?v={{ filemtime(public_path('assets/footer.js')) }}"></script>
  <script defer src="/assets/lenis.min.js"></script>
  <script defer src="/assets/vibezen-feel.js?v={{ filemtime(public_path('assets/vibezen-feel.js')) }}"></script>
  @if($isHome)
    <script defer src="/assets/hero-spark.js?v={{ filemtime(public_path('assets/hero-spark.js')) }}"></script>
  @endif
</body>
</html>
