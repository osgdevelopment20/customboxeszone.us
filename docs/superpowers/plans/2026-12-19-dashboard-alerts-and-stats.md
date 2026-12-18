# Dashboard Alerts and Stats Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Browser push alerts for new Queries / Orders / Cart Orders, and a date-filtered count panel on the dashboard home.

**Architecture:** Eloquent `created` observers hand each new record to `App\Support\AdminAlerts`, which (after the response) sends Web Push messages to subscribed users holding the matching permission. A `DashboardStats` class counts records over a `ReportRange` resolved from the query string in the business timezone.

**Tech Stack:** Laravel 9, spatie/laravel-permission, minishlink/web-push, Bootstrap 5 (Velzon admin theme), plain JS service worker.

**Spec:** `docs/superpowers/specs/2026-12-19-dashboard-alerts-and-stats-design.md`

## Global Constraints
- Recipients: `manage-queries` → Query (`App\Models\Quote`); `manage-orders` → Order (`VariationQuote`) and Cart Order (`CartOrder`).
- Timezone for ranges: `config('app.business_timezone')` from `BUSINESS_TIMEZONE`, default `America/New_York`. DB timestamps stay UTC.
- A push failure must never throw out of a customer submission.
- Composer platform is PHP 8.2; the library must install under that.
- Tests must not use `RefreshDatabase` (the test DB is the local dev MySQL); use `DatabaseTransactions`.

## Review Focus
- Custom range with `from` after `to`, or garbage dates → fall back to Today, never 500. (Task 1 test)
- Expired subscription (push service returns 404/410) → row deleted, others still sent. (Task 3 test)
- User without the permission has a subscription → receives nothing. (Task 3 test)
- Cart order observer fires before items are written → use `afterCommit` so `items_count` is final. (Task 3: observer property)
- Browser blocks notifications / no support → bell shows the state, no JS error. (Task 4 manual check)

---

### Task 1: ReportRange + DashboardStats + dashboard cards

**Files:**
- Create: `app/Support/ReportRange.php`, `app/Support/DashboardStats.php`, `resources/views/backend/partials/submission-stats.blade.php`
- Modify: `config/app.php` (`business_timezone`), `app/Http/Controllers/Backend/HomeController.php::index`, `resources/views/backend/index.blade.php`
- Test: `tests/Unit/ReportRangeTest.php`, `tests/Feature/DashboardStatsTest.php`

**Interfaces:**
- Produces: `ReportRange::fromRequest(array $query, ?CarbonImmutable $now = null): ReportRange` with public readonly `string $key` (`today|yesterday|7d|custom`), `CarbonImmutable $start`, `CarbonImmutable $end` (business tz, end-of-day inclusive), `previous(): ReportRange`, `utcBounds(): array{0: Carbon, 1: Carbon}`, `label(): string`, `listQuery(): array` (`['from' => 'Y-m-d', 'to' => 'Y-m-d']`).
- Produces: `DashboardStats::for(User $user, ReportRange $range): array<int, array{key,label,count,previous,url,icon}>`, only for types the user may view.

- [ ] Tests: `today` at 2026-12-19 03:00 UTC resolves to 2026-12-18 (NY); `yesterday`; `7d` = 7 days ending today; `custom` from>to or invalid → `today`; `previous()` of 7d is the 7 days before.
- [ ] Feature test: create one Quote today and one yesterday inside a transaction; user with `manage-queries` gets count 1 for today, user without it gets no Queries card.
- [ ] Implement; render range buttons + date inputs (GET form) + cards on dashboard home.
- [ ] `php artisan test` passes; commit.

### Task 2: Date filter on the three lists

**Files:** Modify `app/DataTables/{Quote,VariationQuote,CartOrder}DataTable.php`, `app/DataTables/BaseDataTable.php` (`applyDateFilter($query, string $column = 'created_at')`), the three `index.blade.php` views (banner "Showing {label} · Clear").
- [ ] `applyDateFilter` reads `from`/`to` via `ReportRange::fromRequest(['range'=>'custom', ...])` only when both present.
- [ ] Manual check: card link opens list showing only that range (minifiedAjax reuses `url()->full()`, so the query string reaches the AJAX call). Commit.

### Task 3: Push subscriptions + sending

**Files:**
- Create: migration `push_subscriptions` (`user_id` FK cascade, `endpoint` text, `endpoint_hash` char(64) unique, `public_key`, `auth_token`, `content_encoding`, `user_agent` nullable, timestamps); `app/Models/PushSubscription.php`; `config/webpush.php`; `app/Console/Commands/GenerateVapidKeys.php` (`webpush:vapid`); `app/Support/AdminAlerts.php`; `app/Support/PushSender.php` (interface) + `app/Support/WebPushSender.php`; `app/Observers/AdminAlertObserver.php`; `app/Http/Controllers/Backend/PushSubscriptionController.php` (`store`, `destroy`, `test`).
- Modify: `app/Models/User.php` (`pushSubscriptions()`), `app/Providers/AppServiceProvider.php` (bind `PushSender`, register observer on the three models), `routes/web.php` (dashboard group: `POST push-subscriptions`, `POST push-subscriptions/delete`, `POST push-subscriptions/test`).
- Test: `tests/Feature/AdminAlertsTest.php`

**Interfaces:**
- `PushSender::send(array $subscriptions, array $payload): array` returns endpoints that are gone (404/410).
- `AdminAlerts::payloadFor(Model $record): ?array` → `['title','body','url','tag']`; `AdminAlerts::notify(Model $record): void` (sync send); observer calls `dispatch(fn () => app(AdminAlerts::class)->notify($record))->afterResponse()`.

- [ ] Tests (fake `PushSender` bound in container): permitted user's subscription receives the payload with the record URL; unpermitted user's doesn't; an endpoint reported gone is deleted; sender throwing is caught and logged.
- [ ] Implement; `composer require minishlink/web-push`; run migration locally; tests pass; commit.

### Task 4: Bell, service worker, opt-in

**Files:** Create `public/dashboard-sw.js`, `public/assets/js/dashboard-alerts.js`; modify `resources/views/backend/partials/topbar.blade.php` (bell button with `data-vapid-key`), `resources/views/backend/partials/scripts.blade.php`.
- [ ] SW: `push` → `showNotification(title, {body, tag, data:{url}, icon})`; `notificationclick` → focus an open dashboard tab and navigate, else `clients.openWindow(url)`.
- [ ] Bell states: unsupported (hidden), off ("Turn on alerts"), on (dropdown: "Send test alert", "Turn off on this browser"), blocked (explains how to unblock).
- [ ] Manual check in Chrome against the local site: subscribe, test alert arrives with the tab closed, click opens record. Commit.
