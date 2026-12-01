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

    @if (filled(sys_settings('whatsapp')))
        <a href="https://wa.me/{{ sys_settings('whatsapp') }}?text={{ rawurlencode("Hi there! I'm interested in your custom packaging solutions") }}"
           class="fixed bottom-5 left-5 z-40 inline-grid size-14 place-items-center rounded-full bg-[#25d366] text-white shadow-raise transition-transform duration-150 hover:-translate-y-0.5 hover:bg-[#128c7e]"
           target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp" title="Chat with us on WhatsApp">
            <svg width="28" height="28" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true" focusable="false"><path d="M19.11 17.346c-.278-.139-1.642-.809-1.896-.9-.254-.093-.439-.14-.624.14-.186.278-.717.9-.88 1.085-.162.186-.324.21-.602.07-.278-.14-1.176-.434-2.24-1.385-.828-.737-1.387-1.648-1.55-1.927-.162-.278-.017-.429.123-.568.127-.126.278-.324.417-.486.14-.162.186-.278.278-.463.093-.186.047-.349-.023-.488-.07-.14-.624-1.507-.855-2.064-.225-.54-.455-.466-.624-.475l-.532-.01c-.186 0-.487.07-.741.349s-.973.951-.973 2.318 1 2.69 1.137 2.876c.139.186 1.965 3.003 4.762 4.21.666.287 1.186.458 1.592.586.668.212 1.276.182 1.757.11.536-.08 1.642-.67 1.875-1.316.232-.647.232-1.2.162-1.317-.07-.116-.254-.186-.532-.325zM16.04 28c-2.112 0-4.073-.62-5.716-1.69l-3.988 1.041 1.066-3.886C5.26 21.76 4.64 19.81 4.64 17.72 4.64 11.807 9.807 6.64 15.72 6.64c3.023 0 5.86 1.177 7.994 3.31 2.133 2.134 3.31 4.971 3.31 7.994 0 5.913-5.167 11.18-11.98 11.18zm9.164-21.344C22.733 4.185 19.383 2.88 15.72 2.88 8.75 2.88 3 8.63 3 15.6c0 2.744.747 5.298 2.164 7.56L3 30l6.989-2.132c2.186 1.197 4.665 1.83 7.05 1.83 6.97 0 12.72-5.75 12.72-12.72 0-3.664-1.433-7.013-3.955-9.322z"/></svg>
        </a>
    @endif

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
