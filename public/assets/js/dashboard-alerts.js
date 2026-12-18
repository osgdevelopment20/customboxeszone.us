/*
 * "Turn on alerts" bell in the dashboard top bar.
 *
 * Registers /dashboard-sw.js, subscribes this browser to Web Push with the
 * site's VAPID public key, and stores the subscription on the server.
 * States: unsupported (bell hidden) · off · on · blocked.
 */
(function () {
    'use strict';

    var root = document.getElementById('dashboard-alerts');
    if (!root) return;

    var supported = 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window && window.isSecureContext;
    if (!supported) return; // root stays hidden

    var userId = root.getAttribute('data-user');
    // Who turned alerts on in this browser. Another user signing in here
    // finds them off and has to opt in themselves (shared computers).
    var OWNER_KEY = 'dashboard-alerts-owner';

    // Every dashboard user gets this element; only those allowed alerts get
    // the bell. For everyone else, just switch off a previous user's alerts.
    if (root.getAttribute('data-can-alert') !== '1') {
        var owner = localStorage.getItem(OWNER_KEY);
        if (owner && owner !== userId) {
            navigator.serviceWorker.getRegistration('/dashboard/').then(function (registration) {
                return registration && registration.pushManager.getSubscription();
            }).then(function (subscription) {
                localStorage.removeItem(OWNER_KEY);
                return subscription && subscription.unsubscribe();
            }).catch(function () {});
        }
        return;
    }

    var vapidKey = root.getAttribute('data-vapid-key');
    var urls = {
        subscribe: root.getAttribute('data-subscribe-url'),
        unsubscribe: root.getAttribute('data-unsubscribe-url'),
        test: root.getAttribute('data-test-url'),
    };
    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content;
    var sessionKey = root.getAttribute('data-session');
    var icon = root.querySelector('[data-alerts-icon]');
    var statusText = root.querySelector('[data-alerts-status]');
    var help = root.querySelector('[data-alerts-help]');
    var buttons = {
        enable: root.querySelector('[data-alerts-enable]'),
        test: root.querySelector('[data-alerts-test]'),
        disable: root.querySelector('[data-alerts-disable]'),
    };
    var registrationPromise = navigator.serviceWorker.register('/dashboard-sw.js', { scope: '/dashboard/' });

    root.hidden = false;

    function keyToBytes(base64url) {
        var padded = (base64url + '==='.slice((base64url.length + 3) % 4)).replace(/-/g, '+').replace(/_/g, '/');
        var raw = atob(padded);
        var bytes = new Uint8Array(raw.length);
        for (var i = 0; i < raw.length; i++) bytes[i] = raw.charCodeAt(i);
        return bytes;
    }

    function sameKey(buffer) {
        if (!buffer) return true; // browser doesn't expose it; assume current
        var a = new Uint8Array(buffer), b = keyToBytes(vapidKey);
        if (a.length !== b.length) return false;
        for (var i = 0; i < a.length; i++) if (a[i] !== b[i]) return false;
        return true;
    }

    function post(url, body) {
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify(body || {}),
        }).then(function (response) {
            return response.json().catch(function () { return {}; }).then(function (data) {
                if (!response.ok) {
                    var message = data.message || ('Request failed (' + response.status + ')');
                    throw new Error(message);
                }
                return data;
            });
        });
    }

    function render(state, message) {
        var on = state === 'on';
        icon.className = (on ? 'ri-notification-3-fill text-success' : (state === 'blocked' ? 'ri-notification-off-line text-danger' : 'ri-notification-3-line')) + ' fs-22';
        root.querySelector('[data-alerts-toggle]').setAttribute('aria-label', on ? 'Alerts are on' : 'Turn on alerts');
        statusText.textContent = {
            on: 'Alerts are on in this browser',
            off: 'Alerts are off in this browser',
            blocked: 'Notifications are blocked',
            working: 'Working…',
        }[state];
        help.textContent = message || (state === 'blocked'
            ? 'Allow notifications for this site in your browser settings (the icon left of the address bar), then reload.'
            : (on ? 'You\'ll get an alert for each new query and order, even with this tab closed, while the browser is running.' : 'Get an alert for each new query and order, even with this tab closed.'));
        buttons.enable.hidden = on || state === 'blocked';
        buttons.test.hidden = !on;
        buttons.disable.hidden = !on;
        buttons.enable.disabled = buttons.test.disabled = buttons.disable.disabled = state === 'working';
    }

    function currentSubscription() {
        return registrationPromise.then(function (registration) {
            return registration.pushManager.getSubscription();
        });
    }

    function refresh() {
        if (Notification.permission === 'denied') return render('blocked');

        return currentSubscription().then(function (subscription) {
            if (!subscription || Notification.permission !== 'granted') {
                return render('off');
            }

            // Turned on by someone else who used this browser.
            if (localStorage.getItem(OWNER_KEY) !== userId) {
                return subscription.unsubscribe().then(function () {
                    localStorage.removeItem(OWNER_KEY);
                    render('off');
                });
            }

            // Subscribed under different server keys (they were regenerated):
            // that subscription can no longer receive alerts.
            if (!sameKey(subscription.options && subscription.options.applicationServerKey)) {
                return subscription.unsubscribe().then(function () {
                    render('off', 'Alerts were reset on the server. Turn them on again.');
                });
            }

            // Re-register once per sign-in: signing out removes the server copy.
            var marker = 'dashboard-alerts:' + sessionKey;
            if (sessionStorage.getItem(marker)) {
                return render('on');
            }
            return post(urls.subscribe, subscription.toJSON()).then(function () {
                sessionStorage.setItem(marker, '1');
                render('on');
            }, function () {
                // The browser is still subscribed; the server copy will be
                // re-sent on the next page load.
                render('on');
            });
        }).catch(function () { render('off'); });
    }

    buttons.enable.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation(); // keep the dropdown open to show the result
        render('working');

        Notification.requestPermission().then(function (permission) {
            if (permission !== 'granted') {
                return render(permission === 'denied' ? 'blocked' : 'off');
            }

            return registrationPromise.then(function (registration) {
                return registration.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: keyToBytes(vapidKey) });
            }).then(function (subscription) {
                return post(urls.subscribe, subscription.toJSON());
            }).then(function () {
                localStorage.setItem(OWNER_KEY, userId);
                sessionStorage.setItem('dashboard-alerts:' + sessionKey, '1');
                render('on', 'Alerts are on. Use "Send test alert" to check.');
            });
        }).catch(function (error) {
            render('off', 'Could not turn on alerts: ' + error.message);
        });
    });

    buttons.test.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        render('working');
        post(urls.test).then(function () {
            render('on', 'Test alert sent. It should appear in a few seconds.');
        }).catch(function (error) {
            render('on', 'The test alert could not be sent: ' + error.message);
        });
    });

    buttons.disable.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        render('working');
        currentSubscription().then(function (subscription) {
            if (!subscription) return;
            var endpoint = subscription.endpoint;
            return subscription.unsubscribe().then(function () {
                return post(urls.unsubscribe, { endpoint: endpoint });
            });
        }).then(function () {
            localStorage.removeItem(OWNER_KEY);
            render('off', 'Alerts are off in this browser.');
        }).catch(function (error) {
            refresh();
            help.textContent = 'Could not turn off alerts: ' + error.message;
        });
    });

    refresh();
})();
