{{--
    Third-party tags (GA4, Google Ads, Tawk.to chat) load on the visitor's first interaction
    (scroll, tap, click, key, mouse move) so they never compete with the page's own content
    for bandwidth or main-thread time. That keeps LCP/TBT low and stops Ads setting
    third-party cookies before the visitor engages.

    Conversion pages (thank-you) load everything straight away: a Google Ads URL-based
    conversion must fire even if the visitor never touches the page.

    window.cbzLoadThirdParty() loads everything on demand (used by the "Chat with us" buttons).
--}}
@php
    $loadThirdPartyNow = request()->routeIs('thankyou');
@endphp
<script data-cfasync="false">
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-292914182');
    gtag('config', 'G-TLMSNZERH4');
    gtag('config', 'AW-18420525501');

    var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();

    (function () {
        var events = ['scroll', 'wheel', 'touchstart', 'pointerdown', 'mousemove', 'keydown'];
        var loaded = false;

        function add(src, attrs) {
            var s = document.createElement('script');
            s.async = true;
            s.src = src;
            for (var k in attrs) s.setAttribute(k, attrs[k]);
            document.head.appendChild(s);
        }

        window.cbzLoadThirdParty = function () {
            if (loaded) return;
            loaded = true;
            events.forEach(function (e) { window.removeEventListener(e, window.cbzLoadThirdParty, {passive: true}); });
            add('https://www.googletagmanager.com/gtag/js?id=G-292914182', {});
            add('https://embed.tawk.to/6a626250ab56b61d4772470e/1ju85036n', {charset: 'UTF-8', crossorigin: '*'});
        };

        @if ($loadThirdPartyNow)
            window.cbzLoadThirdParty();
        @else
            events.forEach(function (e) { window.addEventListener(e, window.cbzLoadThirdParty, {once: true, passive: true}); });
        @endif
    })();
</script>
