<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $site->settings?->locale ?? 'en') }}" data-theme="{{ $site->themeKey() }}" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $seo->title }}</title>
    @if ($seo->description)
        <meta name="description" content="{{ $seo->description }}">
    @endif
    <meta name="robots" content="{{ $seo->robots }}">
    @if ($seo->canonical)
        <link rel="canonical" href="{{ $seo->canonical }}">
    @endif

    <meta property="og:site_name" content="{{ $site->name() }}">
    <meta property="og:type" content="{{ $seo->type === 'product' ? 'website' : $seo->type }}">
    <meta property="og:title" content="{{ $seo->title }}">
    @if ($seo->description)
        <meta property="og:description" content="{{ $seo->description }}">
    @endif
    @if ($seo->canonical)
        <meta property="og:url" content="{{ $seo->canonical }}">
    @endif
    @if ($seo->image)
        <meta property="og:image" content="{{ url($seo->image) }}">
        <meta name="twitter:card" content="summary_large_image">
    @else
        <meta name="twitter:card" content="summary">
    @endif

    @if ($favicon = $site->favicon())
        <link rel="icon" href="{{ $favicon->url() }}" type="{{ $favicon->mime_type }}">
    @endif
    <meta name="theme-color" content="{{ $site->tokens->get('header') }}">

    {{-- Brand colour tokens. Values are validated #rrggbb strings (App\Themes\ThemeTokens), never raw input. --}}
    <style id="brand-tokens">{!! $site->tokens->toCss() !!}</style>

    {{-- Enable motion styles only when scripts run and the visitor has not asked for reduced motion.
         A failsafe removes the class again if the animation bundle never reports in. --}}
    <script>
        (function (d) {
            var h = d.documentElement;
            h.classList.remove('no-js');
            h.classList.add('js');
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                h.classList.add('has-motion');
                setTimeout(function () { if (!window.__siteMotionReady) h.classList.remove('has-motion'); }, 3500);
            }
        })(document);
    </script>

    @vite(['resources/css/themes/'.$site->themeKey().'.css', 'resources/js/site/main.ts'])

    {{-- Optional typography override from the Branding Manager (keys validated against App\Themes\FontCatalog). --}}
    @if ($fonts = $site->fontOverrides())
        @vite(array_map(fn ($key) => 'resources/css/fonts/'.$key.'.css', array_values(array_unique($fonts))))
        <style id="brand-fonts">{!! $site->fontCss() !!}</style>
    @endif

    @foreach ($seo->jsonLd as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @endforeach
</head>
<body class="theme-{{ $site->themeKey() }} @yield('body-class')" data-header-style="{{ $site->headerStyle() }}" data-footer-style="{{ $site->footerStyle() }}" @if ($site->isPreview) data-preview="true" @endif>
    <a class="skip-link" href="#main">Skip to content</a>

    @include($site->view('partials.header'))

    <main id="main" tabindex="-1">
        @yield('content')
    </main>

    @include($site->view('partials.footer'))

    @if ($site->showWhatsappButton())
        <a class="wa-float" href="{{ $site->whatsappLink('Hello! I would like to know more about your travel packages.') }}" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
            {{ icon('whatsapp') }}
        </a>
    @endif

    @include($site->view('partials.quote-modal'))

    @if ($site->isPreview)
        <div class="preview-ribbon" role="status">Preview mode — unpublished content, not visible to the public</div>
    @endif
</body>
</html>
