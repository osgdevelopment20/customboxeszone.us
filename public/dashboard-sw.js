/*
 * Dashboard alerts service worker (registered by assets/js/dashboard-alerts.js
 * with scope /dashboard/). Runs in the background, so alerts show even when
 * no dashboard tab is open, as long as the browser itself is running.
 *
 * Payload (from App\Support\AdminAlerts): { title, body, url, tag }
 */

self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (event) => event.waitUntil(self.clients.claim()));

self.addEventListener('push', (event) => {
    let data = {};
    try {
        data = event.data ? event.data.json() : {};
    } catch (e) {
        data = { body: event.data ? event.data.text() : '' };
    }

    // Browsers require a visible notification for every push.
    event.waitUntil(self.registration.showNotification(data.title || 'New submission', {
        body: data.body || '',
        tag: data.tag || undefined,
        icon: '/favicon.png',
        badge: '/favicon.png',
        requireInteraction: true,
        data: { url: data.url || '/dashboard/home' },
    }));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const url = new URL(event.notification.data && event.notification.data.url || '/dashboard/home', self.location.origin);

    // Only ever open pages on this site.
    if (url.origin !== self.location.origin) {
        return;
    }

    // Focus a tab already showing this record; otherwise open a new one.
    // Never navigate an existing tab: it may hold unsaved edits.
    event.waitUntil((async () => {
        const windows = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
        const sameRecord = windows.find((client) => client.url === url.href);

        if (sameRecord) {
            return sameRecord.focus();
        }

        return self.clients.openWindow(url.href);
    })());
});
