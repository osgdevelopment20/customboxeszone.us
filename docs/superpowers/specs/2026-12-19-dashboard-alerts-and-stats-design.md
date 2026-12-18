# Dashboard alerts and submission stats — design

Approved 2026-12-19.

## Why
Staff should hear about new leads the moment they land, without waiting for the
notification email, and see at a glance how many came in over a period.

## Goals
- A system (browser) notification for every new **Query** (quote forms),
  **Order** (product-page variation quote) and **Cart Order**, delivered even
  when no dashboard tab is open, as long as the browser process is running.
- Dashboard home: one card per type with the count for Today / Yesterday /
  Last 7 days / Custom range, plus change versus the previous equal-length period.
  Each card links to its list filtered to the same dates.

## Non-goals / anti-goals
- No change to the customer-facing forms' behaviour or speed. A push failure must
  never block a submission or the existing email.
- No alerts to staff who can't open the list in question.
- Not a realtime in-page feed; the browser notification is the alert.

## Approaches considered
1. **Web Push (service worker + VAPID) — picked.** Works with no tab open, standard
   in Chrome/Edge/Firefox/Safari, no third-party account. Needs HTTPS (already)
   and one "Allow" click per browser.
2. Polling from an open dashboard tab — fails the "browser closed" requirement.
3. Third-party push service (OneSignal/FCM SDK) — extra account and script on the
   dashboard for no gain over plain Web Push.

## Design
- **Triggers:** Eloquent `created` observers on `Quote`, `VariationQuote`,
  `CartOrder` (after commit), so every creation path is covered — there are several
  Livewire forms plus controller paths that save `Quote`.
- **Sending:** `minishlink/web-push`, dispatched after the response is sent
  (queue is `sync` in production). Expired subscriptions (404/410) are deleted.
- **Recipients:** users holding `manage-queries` (Queries) or `manage-orders`
  (Orders, Cart Orders), via spatie/permission.
- **Storage:** `push_subscriptions` table (user, endpoint + hash, keys, UA).
- **UI:** "Turn on alerts" bell in the dashboard top bar; states on / off /
  blocked / unsupported, with a test-notification action. Service worker at
  `/dashboard-sw.js` scoped to `/dashboard/`. Notification click opens the record.
- **Stats:** server-rendered from query string `?range=today|yesterday|7d|custom&from=&to=`.
  Cards only for types the user can access. Lists accept the same `from`/`to`.
- **Keys:** `php artisan webpush:vapid` prints a key pair for `.env`.

## Builder's calls
- **Timezone:** "today" is measured in `BUSINESS_TIMEZONE` (default
  `America/New_York`); the app itself stays on UTC.
- **Notification text:** "New query: {name}" / "New order: {name} — {product}" /
  "New cart order #{number}: {name}, {n} items".
