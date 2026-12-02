{{-- Google Analytics 4: loaded on idle or first interaction so it never blocks rendering. --}}
<script data-cfasync="false">
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    function loadAnalytics() {
        if (window.__gaLoaded) return;
        window.__gaLoaded = true;
        var s = document.createElement('script');
        s.async = true;
        s.src = 'https://www.googletagmanager.com/gtag/js?id=G-292914182';
        s.onload = function() {
            gtag('js', new Date());
            gtag('config', 'G-292914182');
            gtag('config', 'G-TLMSNZERH4');
        };
        document.head.appendChild(s);
    }
    if ('requestIdleCallback' in window) {
        requestIdleCallback(loadAnalytics, {timeout: 4000});
    } else {
        setTimeout(loadAnalytics, 3000);
    }
    ['scroll', 'click', 'touchstart'].forEach(function(evt) {
        window.addEventListener(evt, loadAnalytics, {once: true, passive: true});
    });
</script>

{{-- Google Ads conversion tag --}}
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-18420525501"></script>
<script>
    gtag('js', new Date());
    gtag('config', 'AW-18420525501');
</script>
