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
        initExpand();
        initNumericInputs();
    });
})();
