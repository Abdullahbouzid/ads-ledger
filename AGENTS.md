# AGENTS.md

## Project
**Ads Ledger** — دفتر حسابات الإعلانات الممولة. Laravel app (Arabic RTL UI) that tracks
ad spend per brand (Facebook page), payments received, and the remaining balance in
USD and IQD. Seeded from two spreadsheet screenshots (2025 + 2026 sheets).

## Stack
- PHP 8.4, Laravel 13, SQLite (`database/database.sqlite`)
- Blade + hand-written CSS (`public/css/app.css`), no JS build required
- Locale `ar`, timezone `Asia/Baghdad`, exchange rate default `1320`

## Commands
```bash
php artisan migrate:fresh --seed   # rebuild demo data (5 brands, 106 entries, 2 payments)
php artisan serve --host=0.0.0.0 --port=12000
php artisan test                   # 40 tests, sqlite :memory:
```
Login: `admin@example.com` / `password` (created by `DatabaseSeeder`).

## Domain model
- `Brand` — صفحة/عميل: `name, slug, color, sort_order, is_active, notes`. Route key = `slug`.
- `AdEntry` — إعلان: `brand_id, title, url, budget (القيمة), spent (القيمة النهائية), period_from, period_to, note`.
- `Payment` — دفعة: `brand_id (nullable = الحساب العام), label, amount, currency (USD|IQD), paid_at, note`.
- `Setting` — key/value; `exchange_rate` drives USD↔IQD conversion.

Money rules live in `App\Services\Ledger` and `App\Support\Totals`:
`paid = paidUsd + paidIqd / rate`, `remaining = spent - paid`, `remainingIqd = remaining * rate`.
Positive remaining means the client still owes money; negative means overpaid.

## Conventions
- All user-facing text is Arabic; layouts use `dir="rtl"` and logical CSS properties
  (`inset-inline-start`, `margin-inline-start`).
- Format money through the global helpers `usd()`, `iqd()`, `num()` (`app/Support/helpers.php`).
- Assets use `asset('css/app.css').'?v='.filemtime(...)` so proxy/browser caches refresh.
- `bootstrap/app.php` trusts all proxies so asset URLs stay on `https` behind the dev proxy.
- Controllers redirect back to `brands.show` with the brand **model** (slug), never the id.

## Gotchas
- The dev host proxies TLS; without `trustProxies` the CSS link is emitted as `http://`
  and browsers block it as mixed content.
- `.env` is not committed; `.env.example` already carries the app defaults.
- Seed year assignment for Dec/Jan rows is inferred from row order, so a few December
  rows land in the previous year (e.g. TUNA 18/12 → 2024). Per-brand totals still match
  the source sheets.
