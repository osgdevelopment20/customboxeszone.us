/*
 * Custom Boxes Zone — site behaviour for the redesigned layout.
 * Plain JavaScript, no dependencies. Loaded with `defer`.
 */
(function () {
    'use strict';

    var $ = function (sel, root) { return (root || document).querySelector(sel); };
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

    /* Sticky header: add a shadow once it is stuck to the top. */
    function initStickyHeader() {
        var header = $('[data-site-header]');
        if (!header) return;
        var ticking = false;
        var update = function () {
            header.dataset.stuck = String(window.scrollY > 0 && header.getBoundingClientRect().top <= 0);
            ticking = false;
        };
        window.addEventListener('scroll', function () {
            if (!ticking) { ticking = true; window.requestAnimationFrame(update); }
        }, { passive: true });
        update();
    }

    /* Mega menus: open on hover (with a short intent delay) or click, close on Escape,
       an outside click or leaving the menu. One open at a time; the page dims behind it. */
    function initMegaMenu() {
        var root = $('[data-megamenu]');
        if (!root) return;
        var triggers = $$('[data-megamenu-trigger]', root);
        var backdrop = $('[data-megamenu-backdrop]');
        var canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        var openTimer = null, closeTimer = null;

        var panelFor = function (t) { return document.getElementById(t.getAttribute('aria-controls')); };
        var current = function () { return triggers.filter(function (t) { return t.getAttribute('aria-expanded') === 'true'; })[0]; };

        var setOpen = function (trigger, isOpen) {
            var panel = panelFor(trigger);
            trigger.setAttribute('aria-expanded', String(isOpen));
            if (panel) panel.dataset.open = String(isOpen);
        };
        var closeAll = function () {
            triggers.forEach(function (t) { setOpen(t, false); });
            if (backdrop) backdrop.dataset.open = 'false';
        };
        var open = function (trigger) {
            triggers.forEach(function (t) { if (t !== trigger) setOpen(t, false); });
            setOpen(trigger, true);
            if (backdrop) backdrop.dataset.open = 'true';
        };

        triggers.forEach(function (trigger) {
            var panel = panelFor(trigger);
            trigger.addEventListener('click', function () {
                window.clearTimeout(openTimer);
                if (trigger.getAttribute('aria-expanded') === 'true') closeAll(); else open(trigger);
            });
            trigger.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowDown' && panel) {
                    e.preventDefault();
                    open(trigger);
                    var tab = $('[data-mega-group][aria-selected="true"]', panel);
                    if (tab) tab.focus();
                }
            });
            if (canHover) {
                trigger.addEventListener('mouseenter', function () {
                    window.clearTimeout(closeTimer);
                    window.clearTimeout(openTimer);
                    openTimer = window.setTimeout(function () { open(trigger); }, current() ? 0 : 120);
                });
                trigger.addEventListener('mouseleave', function () { window.clearTimeout(openTimer); });
            }
        });

        if (canHover) {
            root.addEventListener('mouseenter', function () { window.clearTimeout(closeTimer); });
            root.addEventListener('mouseleave', function () {
                window.clearTimeout(openTimer);
                closeTimer = window.setTimeout(closeAll, 220);
            });
        }

        document.addEventListener('click', function (e) { if (!root.contains(e.target)) closeAll(); });
        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape') return;
            var t = current();
            closeAll();
            if (t) t.focus();
        });
        root.addEventListener('focusout', function (e) {
            if (e.relatedTarget && !root.contains(e.relatedTarget)) closeAll();
        });

        // Group rail and preview inside each panel.
        $$('[data-mega-rail]', root).forEach(function (rail) {
            var tabs = $$('[data-mega-group]', rail);
            var img = $('[data-mega-preview-img]', rail);
            var name = $('[data-mega-preview-name]', rail);
            var link = $('[data-mega-preview-link]', rail);

            var preview = function (item) {
                if (!item) return;
                if (name) name.textContent = item.dataset.name;
                if (link) link.href = item.href;
                if (!img) return;
                img.removeAttribute('data-defer-src'); // shown on demand now; initDeferredImages must not overwrite it
                var src = item.dataset.preview;
                if (!src) { img.hidden = true; return; }
                img.hidden = false;
                if (img.getAttribute('src') === src) { img.style.opacity = '1'; return; }
                img.loading = 'eager';
                img.style.opacity = '0';
                img.onload = img.onerror = function () { img.style.opacity = '1'; };
                img.src = src;
                if (img.complete) img.style.opacity = '1';
            };

            var select = function (tab, focus) {
                tabs.forEach(function (t) {
                    var on = t === tab;
                    t.setAttribute('aria-selected', String(on));
                    t.tabIndex = on ? 0 : -1;
                    var p = document.getElementById(t.getAttribute('aria-controls'));
                    if (p) p.hidden = !on;
                });
                if (focus) tab.focus();
                var pane = document.getElementById(tab.getAttribute('aria-controls'));
                var items = pane ? $$('[data-mega-item]', pane) : [];
                preview(items.filter(function (i) { return i.dataset.preview; })[0] || items[0]);
            };

            tabs.forEach(function (tab, i) {
                tab.addEventListener('click', function () { select(tab); });
                tab.addEventListener('focus', function () { if (tab.getAttribute('aria-selected') !== 'true') select(tab); });
                if (canHover) tab.addEventListener('mouseenter', function () { select(tab); });
                tab.addEventListener('keydown', function (e) {
                    var next = null;
                    if (e.key === 'ArrowDown') next = tabs[(i + 1) % tabs.length];
                    if (e.key === 'ArrowUp') next = tabs[(i - 1 + tabs.length) % tabs.length];
                    if (e.key === 'ArrowRight') {
                        e.preventDefault();
                        var pane = document.getElementById(tab.getAttribute('aria-controls'));
                        var first = pane && $('[data-mega-item]', pane);
                        if (first) first.focus();
                        return;
                    }
                    if (next) { e.preventDefault(); select(next, true); }
                });
            });

            $$('[data-mega-item]', rail).forEach(function (item) {
                item.addEventListener('mouseenter', function () { preview(item); });
                item.addEventListener('focus', function () { preview(item); });
            });
        });
    }

    /* Mobile drawer */
    function initDrawer() {
        var drawer = $('[data-drawer]');
        var opener = $('[data-drawer-open]');
        if (!drawer || !opener) return;

        var open = function () {
            drawer.hidden = false;
            opener.setAttribute('aria-expanded', 'true');
            document.documentElement.style.overflow = 'hidden';
            var first = $('[data-drawer-close][aria-label]', drawer);
            if (first) first.focus();
        };
        var close = function () {
            drawer.hidden = true;
            opener.setAttribute('aria-expanded', 'false');
            document.documentElement.style.overflow = '';
            opener.focus();
        };

        opener.addEventListener('click', open);
        $$('[data-drawer-close]', drawer).forEach(function (el) { el.addEventListener('click', close); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !drawer.hidden) close();
        });
        window.matchMedia('(min-width: 992px)').addEventListener('change', function (mq) {
            if (mq.matches && !drawer.hidden) close();
        });
    }

    /* Header search suggestions (JSON from the existing /search endpoint). */
    function initSearch() {
        var form = $('[data-search]');
        if (!form) return;
        var input = $('[data-search-input]', form);
        var list = $('[data-search-results]', form);
        var timer = null;
        var controller = null;
        var active = -1;

        var hide = function () {
            list.hidden = true;
            input.setAttribute('aria-expanded', 'false');
            input.removeAttribute('aria-activedescendant');
            active = -1;
        };

        var render = function (items, query) {
            list.innerHTML = '';
            if (!items.length) {
                var empty = document.createElement('li');
                empty.className = 'px-4 py-2 text-body-sm text-ink-muted';
                empty.textContent = 'No boxes match "' + query + '". Press Enter to search all products.';
                list.appendChild(empty);
            }
            items.forEach(function (item, i) {
                var li = document.createElement('li');
                var a = document.createElement('a');
                li.setAttribute('role', 'presentation');
                a.id = 'site-search-option-' + i;
                a.setAttribute('role', 'option');
                a.href = item.url;
                a.textContent = item.name;
                a.className = 'block px-4 py-2 text-body-sm text-ink no-underline hover:bg-paper-alt aria-selected:bg-navy-tint';
                li.appendChild(a);
                list.appendChild(li);
            });
            list.hidden = false;
            input.setAttribute('aria-expanded', 'true');
        };

        var options = function () { return $$('[role="option"]', list); };
        var highlight = function (index) {
            var opts = options();
            if (!opts.length) return;
            active = (index + opts.length) % opts.length;
            opts.forEach(function (o, i) { o.setAttribute('aria-selected', String(i === active)); });
            input.setAttribute('aria-activedescendant', opts[active].id);
            opts[active].scrollIntoView({ block: 'nearest' });
        };

        input.addEventListener('input', function () {
            var query = input.value.trim();
            window.clearTimeout(timer);
            if (query.length < 2) { hide(); return; }
            timer = window.setTimeout(function () {
                if (controller) controller.abort();
                controller = 'AbortController' in window ? new AbortController() : null;
                fetch(input.dataset.endpoint + '?query=' + encodeURIComponent(query), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    signal: controller ? controller.signal : undefined
                })
                    .then(function (r) { return r.ok ? r.json() : []; })
                    .then(function (items) { render(items || [], query); })
                    .catch(function () {});
            }, 200);
        });

        input.addEventListener('keydown', function (e) {
            if (list.hidden) return;
            if (e.key === 'ArrowDown') { e.preventDefault(); highlight(active + 1); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); highlight(active - 1); }
            else if (e.key === 'Escape') { hide(); }
            else if (e.key === 'Enter' && active > -1) {
                e.preventDefault();
                window.location.href = options()[active].href;
            }
        });

        document.addEventListener('click', function (e) {
            if (!form.contains(e.target)) hide();
        });
    }

    /* Tabs: [data-tabs] wrapping [role=tablist] buttons with aria-controls (WAI-ARIA pattern). */
    function initTabs() {
        $$('[data-tabs]').forEach(function (root) {
            var tabs = $$('[role="tab"]', root);
            var select = function (tab, focus) {
                tabs.forEach(function (t) {
                    var selected = t === tab;
                    t.setAttribute('aria-selected', String(selected));
                    t.tabIndex = selected ? 0 : -1;
                    var panel = document.getElementById(t.getAttribute('aria-controls'));
                    if (panel) panel.hidden = !selected;
                });
                if (focus) tab.focus();
            };
            tabs.forEach(function (tab, i) {
                tab.addEventListener('click', function () { select(tab); });
                tab.addEventListener('keydown', function (e) {
                    var next = null;
                    if (e.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
                    if (e.key === 'ArrowLeft') next = tabs[(i - 1 + tabs.length) % tabs.length];
                    if (e.key === 'Home') next = tabs[0];
                    if (e.key === 'End') next = tabs[tabs.length - 1];
                    if (next) { e.preventDefault(); select(next, true); }
                });
            });
        });
    }

    /* Scroll-snap carousels: [data-carousel] with [data-carousel-track] and prev/next buttons. */
    function initCarousels() {
        $$('[data-carousel]').forEach(function (root) {
            var track = $('[data-carousel-track]', root);
            var prev = $('[data-carousel-prev]', root);
            var next = $('[data-carousel-next]', root);
            if (!track) return;
            var step = function () {
                var item = track.firstElementChild;
                return item ? item.getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 0) : track.clientWidth;
            };
            var update = function () {
                if (prev) prev.disabled = track.scrollLeft <= 2;
                if (next) next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
            };
            if (prev) prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
            if (next) next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: 'smooth' }); });
            track.addEventListener('scroll', function () { window.requestAnimationFrame(update); }, { passive: true });
            window.addEventListener('resize', update);
            update();
        });
    }

    /* Product gallery: a scroll-snap track (native swipe), thumbnails, arrows, a counter,
       and hover zoom on fine pointers that swaps in the full-size image. */
    function initGallery() {
        $$('[data-gallery]').forEach(function (root) {
            var track = $('[data-gallery-track]', root);
            if (!track) return;
            var slides = Array.prototype.slice.call(track.children);
            var thumbs = $$('[data-gallery-thumb]', root);
            var prev = $('[data-gallery-prev]', root);
            var next = $('[data-gallery-next]', root);
            var count = $('[data-gallery-count]', root);
            var current = 0;

            var go = function (i) {
                i = Math.max(0, Math.min(slides.length - 1, i));
                track.scrollTo({ left: i * track.clientWidth, behavior: 'smooth' });
            };
            var sync = function () {
                var i = Math.round(track.scrollLeft / Math.max(1, track.clientWidth));
                if (i === current && count && count.dataset.ready) return;
                current = i;
                thumbs.forEach(function (t) {
                    if (Number(t.dataset.galleryThumb) === i) t.setAttribute('aria-current', 'true');
                    else t.removeAttribute('aria-current');
                });
                if (count) { count.textContent = (i + 1) + ' / ' + slides.length; count.dataset.ready = '1'; }
                if (prev) prev.disabled = i === 0;
                if (next) next.disabled = i === slides.length - 1;
            };

            thumbs.forEach(function (t) { t.addEventListener('click', function () { go(Number(t.dataset.galleryThumb)); }); });
            if (prev) prev.addEventListener('click', function () { go(current - 1); });
            if (next) next.addEventListener('click', function () { go(current + 1); });
            track.addEventListener('scroll', function () { window.requestAnimationFrame(sync); }, { passive: true });
            track.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowRight') { e.preventDefault(); go(current + 1); }
                if (e.key === 'ArrowLeft') { e.preventDefault(); go(current - 1); }
            });
            sync();

            if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
            $$('[data-zoom]', root).forEach(function (fig) {
                var img = $('img', fig);
                if (!img) return;
                fig.style.cursor = 'zoom-in';
                fig.addEventListener('mouseenter', function () {
                    if (fig.dataset.zoomSrc && !fig.dataset.zoomLoaded) {
                        fig.dataset.zoomLoaded = '1';
                        var full = new Image();
                        full.onload = function () { img.src = fig.dataset.zoomSrc; };
                        full.src = fig.dataset.zoomSrc;
                    }
                });
                fig.addEventListener('mousemove', function (e) {
                    var r = fig.getBoundingClientRect();
                    img.style.transformOrigin = ((e.clientX - r.left) / r.width * 100) + '% ' + ((e.clientY - r.top) / r.height * 100) + '%';
                    img.style.transform = 'scale(2)';
                });
                fig.addEventListener('mouseleave', function () { img.style.transform = ''; });
            });
        });
    }

    /* Quantity steppers: [data-stepper] with an input and [data-step] buttons. */
    function initSteppers() {
        document.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('[data-step]') : null;
            if (!btn) return;
            var root = btn.closest('[data-stepper]');
            var input = root && $('input', root);
            if (!input) return;
            var value = (parseInt(input.value, 10) || 0) + Number(btn.dataset.step);
            input.value = Math.max(1, value);
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
    }

    /* "Quote this size" on the product page: [data-prefill-size] copies a standard size into the
       order form (#o-length, #o-width, #o-height and the unit radios) and scrolls to it. */
    function initPrefillSize() {
        document.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('[data-prefill-size]') : null;
            if (!btn) return;
            var form = document.getElementById('quote');
            if (!form) return;
            var changed = [];
            ['length', 'width', 'height'].forEach(function (field) {
                var input = document.getElementById('o-' + field);
                if (!input) return;
                input.value = btn.dataset[field] || '';
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
                if (input.value) changed.push(input);
            });
            var unit = btn.dataset.units && $('input[name="o-units"][value="' + btn.dataset.units + '"]', form);
            if (unit && !unit.checked) {
                unit.checked = true;
                unit.dispatchEvent(new Event('change', { bubbles: true }));
            }
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            form.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
            changed.forEach(function (input) {
                if (input.animate && !reduce) {
                    input.animate([{ backgroundColor: '#fdeedf' }, { backgroundColor: '#ffffff' }], { duration: 1600, easing: 'ease-out' });
                }
            });
            var first = document.getElementById('o-name');
            if (first) setTimeout(function () { first.focus({ preventScroll: true }); }, reduce ? 0 : 500);
        });
    }

    /* "Read more" for long content: [data-expand] with [data-expand-body] and [data-expand-toggle].
       Collapsing happens only here, so without JavaScript the full text shows. */
    function initExpand() {
        $$('[data-expand]').forEach(function (root) {
            var body = $('[data-expand-body]', root);
            var btn = $('[data-expand-toggle]', root);
            var fade = $('[data-expand-fade]', root);
            var label = $('[data-expand-label]', root);
            if (!body || !btn) return;

            body.dataset.collapsed = 'true';
            if (body.scrollHeight <= body.clientHeight + 48) {
                body.dataset.collapsed = 'false';
                return;
            }
            btn.hidden = false;
            if (fade) fade.hidden = false;

            btn.addEventListener('click', function () {
                var expanded = btn.getAttribute('aria-expanded') === 'true';
                btn.setAttribute('aria-expanded', String(!expanded));
                body.dataset.collapsed = String(expanded);
                if (fade) fade.hidden = !expanded;
                if (label) label.textContent = expanded ? 'Read more' : 'Show less';
                if (expanded) body.scrollIntoView({ block: 'start', behavior: 'smooth' });
            });
        });
    }

    /* Numeric-only text inputs (dimensions): strip anything but digits and one decimal point.
       Capture phase, so the value is clean before Livewire's wire:model reads it. */
    function initNumericInputs() {
        document.addEventListener('input', function (e) {
            var el = e.target;
            if (!el.matches || !el.matches('[data-numeric]')) return;
            var clean = el.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
            if (clean !== el.value) el.value = clean;
        }, true);
    }

    /* "Show more" for long server-rendered lists (the blog index): [data-reveal] with
       data-reveal-step and data-reveal-noun, [data-reveal-item] children, and a hidden
       [data-reveal-footer] holding [data-reveal-more], [data-reveal-status] and [data-reveal-bar].
       Every item stays in the HTML, so it is crawlable and all of it shows without JavaScript. */
    function initReveal() {
        $$('[data-reveal]').forEach(function (root) {
            var items = $$('[data-reveal-item]', root);
            var step = parseInt(root.dataset.revealStep, 10) || 12;
            var footer = $('[data-reveal-footer]', root);
            var btn = $('[data-reveal-more]', root);
            if (!footer || !btn || items.length <= step) return;
            var status = $('[data-reveal-status]', root);
            var bar = $('[data-reveal-bar]', root);
            var noun = root.dataset.revealNoun || 'items';
            var shown = step;
            var render = function () {
                var count = Math.min(shown, items.length);
                items.forEach(function (item, i) { item.hidden = i >= shown; });
                if (status) status.textContent = 'Showing ' + count + ' of ' + items.length + ' ' + noun;
                if (bar) bar.style.width = Math.round(count / items.length * 100) + '%';
                footer.hidden = false;
                btn.hidden = shown >= items.length;
            };
            btn.addEventListener('click', function () {
                var first = items[shown];
                shown += step;
                render();
                var link = first && $('a', first);
                if (link) link.focus({ preventScroll: true });
            });
            render();
        });
    }

    /* Tables in editor content (.cbz-prose) scroll sideways on narrow screens instead of widening the page. */
    function initProseTables() {
        $$('.cbz-prose table').forEach(function (table) {
            var parent = table.parentNode;
            if (!parent || (parent.classList && parent.classList.contains('cbz-table-scroll'))) return;
            var wrap = document.createElement('div');
            wrap.className = 'cbz-table-scroll';
            parent.insertBefore(wrap, table);
            wrap.appendChild(table);
            if (wrap.scrollWidth > wrap.clientWidth) {
                wrap.tabIndex = 0;
                wrap.setAttribute('role', 'region');
                wrap.setAttribute('aria-label', 'Table (scroll sideways)');
            }
        });
    }

    /* FAQ page: [data-faq-filter] hides [data-faq-item] entries that don't contain the typed words,
       updates [data-faq-count] and shows [data-faq-empty] when nothing matches. */
    function initFaqFilter() {
        var input = $('[data-faq-filter]');
        if (!input) return;
        var items = $$('[data-faq-item]');
        var empty = $('[data-faq-empty]');
        var count = $('[data-faq-count]');
        var total = items.length;
        input.addEventListener('input', function () {
            var words = input.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
            var shown = 0;
            items.forEach(function (item) {
                var text = item.textContent.toLowerCase();
                var match = words.every(function (w) { return text.indexOf(w) !== -1; });
                item.hidden = !match;
                if (match) shown++;
            });
            if (empty) empty.hidden = shown > 0;
            if (count) count.textContent = words.length ? shown + ' of ' + total + ' questions' : total + ' questions';
        });
    }

    /* [data-open-chat] opens the Tawk.to chat window. Tawk loads on first interaction
       (site.partials.analytics), so if it isn't ready yet, load it and open on arrival;
       fall back to the page's email link if it never arrives. */
    function initOpenChat() {
        document.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('[data-open-chat]') : null;
            if (!btn) return;
            var api = window.Tawk_API = window.Tawk_API || {};
            if (typeof api.maximize === 'function') {
                api.maximize();
                return;
            }
            var opened = false;
            var prevOnLoad = api.onLoad;
            api.onLoad = function () {
                if (typeof prevOnLoad === 'function') prevOnLoad();
                opened = true;
                api.maximize();
            };
            if (typeof window.cbzLoadThirdParty === 'function') window.cbzLoadThirdParty();
            setTimeout(function () {
                if (opened) return;
                var mail = $('a[href^="mailto:"]');
                if (mail) window.location.href = mail.href;
            }, 6000);
        });
    }

    /* [data-defer-src] (img or iframe): media near the first screen that is never the LCP (extra
       gallery slides, thumbnails, blog cards, mega-menu images, the footer map). Native lazy-loading
       still fetches these straight away because they sit within its look-ahead distance, so they
       would compete with the hero image. Once the page has loaded, rendered ones get their real
       src (native loading="lazy" still holds back far-away ones); ones inside hidden containers
       (display:none, e.g. "show more" lists) wait until they are actually shown. */
    function initDeferredImages() {
        var els = $$('[data-defer-src]');
        if (!els.length) return;
        var swap = function (el) {
            var src = el.getAttribute('data-defer-src');
            if (!src) return;
            el.removeAttribute('data-defer-src');
            el.src = src;
        };
        var run = function () {
            var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (!e.isIntersecting) return;
                    io.unobserve(e.target);
                    swap(e.target);
                });
            }, { rootMargin: '400px 0px' }) : null;
            els.forEach(function (el) {
                if (el.getClientRects().length || !io) swap(el);
                else io.observe(el);
            });
        };
        if (document.readyState === 'complete') run();
        else window.addEventListener('load', run, { once: true });
    }

    /* Visitor location (ipinfo.io) for quote attribution. Livewire forms that want it contain a
       [data-detect-location] marker; the lookup runs once, on the first focus inside such a
       form (well before submit), instead of on every page load. */
    function initLocationDetect() {
        if (!$('[data-detect-location]')) return;
        var done = false;
        document.addEventListener('focusin', function (e) {
            if (done || !e.target.closest) return;
            var root = e.target.closest('[wire\\:id]');
            if (!root || !$('[data-detect-location]', root)) return;
            done = true;
            fetch('https://ipinfo.io/json?token=a31372f75ab60a')
                .then(function (response) { return response.json(); })
                .then(function (data) {
                    if (!window.Livewire) return;
                    window.Livewire.emit('locationDetected', {
                        ip: data.ip,
                        city: data.city,
                        region: data.region,
                        country: data.country,
                        postal: data.postal
                    });
                })
                .catch(function () { /* location is optional */ });
        });
    }

    /*
     * Floating WhatsApp chat ([data-whatsapp], site/partials/whatsapp.blade.php).
     * First open shows a typing indicator, then the greeting; "Start chat" opens
     * WhatsApp with the message pre-typed, plus the page the visitor was on.
     */
    function initWhatsApp() {
        var root = $('[data-whatsapp]');
        if (!root) return;
        var toggle = $('[data-whatsapp-toggle]', root);
        var panel = $('[data-whatsapp-panel]', root);
        var typing = $('[data-whatsapp-typing]', root);
        var message = $('[data-whatsapp-message]', root);
        var start = $('[data-whatsapp-start]', root);
        var badge = $('[data-whatsapp-badge]', root);
        var time = $('[data-whatsapp-time]', root);
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var greeted = false;

        start.href = 'https://wa.me/' + root.getAttribute('data-whatsapp-number') + '?text=' +
            encodeURIComponent(root.getAttribute('data-whatsapp-text') + '\n\n' + window.location.href);

        function showMessage() {
            typing.hidden = true;
            message.hidden = false;
        }

        function open() {
            panel.hidden = false;
            toggle.setAttribute('aria-expanded', 'true');
            if (badge) badge.hidden = true;
            if (!greeted) {
                greeted = true;
                time.textContent = new Date().toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
                if (reduceMotion) {
                    showMessage();
                } else {
                    typing.hidden = false;
                    setTimeout(showMessage, 1500);
                }
            }
            // Focus the dialog itself (no ring); Tab then reaches Close and Start chat.
            panel.focus({ preventScroll: true });
        }

        function close(returnFocus) {
            panel.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
            if (returnFocus) toggle.focus();
        }

        toggle.addEventListener('click', function () {
            if (panel.hidden) open();
            else close(false);
        });
        $$('[data-whatsapp-close]', root).forEach(function (btn) {
            btn.addEventListener('click', function () { close(true); });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !panel.hidden) close(true);
        });
        document.addEventListener('click', function (e) {
            if (!panel.hidden && !root.contains(e.target)) close(false);
        });
    }

    /* Clean URLs for in-page navigation: nothing ever adds a #fragment to the address bar.
       - [data-scroll-to="id"] buttons (x-site.button href="#id" renders one) scroll to #id.
       - Same-page a[href="#id"] links still in editor content (blog TOCs) or the skip link
         scroll the same way instead of navigating.
       - a[data-scroll-target="id"] goes to another page's clean URL; the target is
         remembered and scrolled to when that page loads.
       - A URL that arrives with a #fragment (old links, bookmarks, Google "jump to") or
         gains one later is scrolled to, then cleaned with history.replaceState.
       Targets land 16px below the sticky header, measured at click time. */
    function initCleanAnchors() {
        var KEY = 'cbz-scroll-target';
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        var header = $('[data-site-header]');
        var scrollToId = function (id, smooth) {
            var el = id ? document.getElementById(id) : null;
            if (!el) return;
            // Land just below the sticky header (its real height differs on phones and desktop),
            // rather than stacking scroll-padding-top and scroll-mt-* offsets.
            var offset = (header ? header.getBoundingClientRect().height : 0) + 16;
            var top = el.getBoundingClientRect().top + window.scrollY - offset;
            window.scrollTo({ top: Math.max(0, top), behavior: smooth && !reduce ? 'smooth' : 'instant' });
            // Move focus too, so keyboard and screen-reader users continue from the section.
            if (!el.matches('a[href], button, input, select, textarea, [tabindex]')) {
                el.setAttribute('tabindex', '-1');
                el.setAttribute('data-scroll-focus', '');
            }
            el.focus({ preventScroll: true });
        };

        var cleanUrl = function () {
            if (window.location.hash && window.history && history.replaceState) {
                history.replaceState(history.state, '', window.location.pathname + window.location.search);
            }
        };

        var fromHash = function () {
            var id = window.location.hash.slice(1);
            try { id = decodeURIComponent(id); } catch (err) { /* keep raw */ }
            return id;
        };

        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || !e.target.closest) return;
            var el = e.target.closest('[data-scroll-to], a[href^="#"], a[data-scroll-target]');
            if (!el) return;
            if (el.tagName === 'A' && (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey)) return;

            if (el.hasAttribute('data-scroll-target')) {
                try { sessionStorage.setItem(KEY, el.getAttribute('data-scroll-target')); } catch (err) { /* private mode */ }
                return; // let the browser follow the clean href
            }
            e.preventDefault();
            var id = el.hasAttribute('data-scroll-to') ? el.getAttribute('data-scroll-to') : el.getAttribute('href').slice(1);
            try { id = decodeURIComponent(id); } catch (err) { /* keep raw */ }
            scrollToId(id, true);
        });

        window.addEventListener('hashchange', function () {
            var id = fromHash();
            cleanUrl();
            scrollToId(id, true);
        });

        var target = window.location.hash ? fromHash() : null;
        try {
            target = target || sessionStorage.getItem(KEY);
            sessionStorage.removeItem(KEY);
        } catch (err) { /* private mode */ }
        cleanUrl();
        if (target) scrollToId(target, false);
    }

    var ready = function (fn) {
        if (document.readyState !== 'loading') fn();
        else document.addEventListener('DOMContentLoaded', fn);
    };

    ready(function () {
        initStickyHeader();
        initMegaMenu();
        initDrawer();
        initSearch();
        initTabs();
        initCarousels();
        initGallery();
        initSteppers();
        initPrefillSize();
        initExpand();
        initNumericInputs();
        initReveal();
        initProseTables();
        initFaqFilter();
        initOpenChat();
        initDeferredImages();
        initLocationDetect();
        initWhatsApp();
        initCleanAnchors();
    });
})();
