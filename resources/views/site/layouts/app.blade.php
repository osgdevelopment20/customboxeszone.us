<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    {!! SEOMeta::generate() !!}
    {!! OpenGraph::generate() !!}
    {!! Twitter::generate() !!}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="2iqFF6MyIp31jUamRL1T8tgZsO9umOxsy633OgnWrY8">
    <meta name="theme-color" content="#225775">
    <link rel="icon" href="{{ asset('favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://res.cloudinary.com" crossorigin>
    <link rel="dns-prefetch" href="//www.googletagmanager.com">

    {{-- League Spartan (display), IBM Plex Sans (text), IBM Plex Mono (specs). Non-blocking. --}}
    @php($fonts = 'https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=IBM+Plex+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=League+Spartan:wght@500;600;700&display=swap')
    <link rel="preload" as="style" href="{{ $fonts }}" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ $fonts }}"></noscript>

    <link rel="preload" as="image" href="https://res.cloudinary.com/dhxnzgb0d/image/upload/v1749666522/logo_iiokuk.svg" fetchpriority="high">
    @stack('preload')

    <link rel="stylesheet" href="{{ versioned_asset('assets/css/site.css') }}">

    @if (isset($schemaWebsite, $schemaOrganization, $schemaBusiness))
        {!! $schemaWebsite->toScript() !!}
        {!! $schemaOrganization->toScript() !!}
        {!! $schemaBusiness->toScript() !!}
    @endif

    @include('site.partials.analytics')

    @stack('styles')
    @yield('schema')
    @livewireStyles
</head>

<body class="flex min-h-screen flex-col">
    <a href="#main" class="sr-only z-50 rounded-sm bg-navy px-4 py-2 text-ink-inverse focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Skip to content</a>

    <x-site.header />

    <main id="main" class="flex-1">
        @yield('content')
    </main>

    @include('site.partials.footer')

    @include('site.partials.whatsapp')

    @livewireScripts
    <script src="{{ versioned_asset('assets/js/site.js') }}" defer></script>
    @stack('scripts')

    {{-- Tawk.to live chat --}}
    <script>
        var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
        (function () {
            var s1 = document.createElement('script'), s0 = document.getElementsByTagName('script')[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/6a626250ab56b61d4772470e/1ju85036n';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
</body>
</html>
