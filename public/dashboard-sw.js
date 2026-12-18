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

    event.waitUntil((async () => {
        const windows = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
        const dashboardTab = windows.find((client) => new URL(client.url).pathname.startsWith('/dashboard'));

        if (dashboardTab) {
            await dashboardTab.focus();
            return dashboardTab.navigate(url.href);
        }

        return self.clients.openWindow(url.href);
    })());
});
