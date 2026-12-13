# AGENTS.md

## Project
**Ads Ledger** — دفتر حسابات الإعلانات الممولة. Laravel app (Arabic RTL UI + English + dark mode)
that tracks ad spend per brand (Facebook page), payments received, and the remaining balance in
USD and **LYD (د.ل)**. Seeded from two spreadsheet screenshots (2025 + 2026 sheets).

## Stack
- PHP 8.4, Laravel 13, SQLite (`database/database.sqlite`)
- Blade + hand-written CSS (`public/css/app.css`), no JS build required
- Locale `ar` (default) / `en`, timezone `Asia/Baghdad`, default exchange rate `4.85` LYD per USD

## Commands
```bash
php artisan migrate:fresh --seed   # rebuild demo data (5 brands, 106 entries, 2 payments, 2 treasuries)
php artisan serve --host=0.0.0.0 --port=12000
php artisan test                   # 54 tests, sqlite :memory:
./.dev/setup-php.sh                # reinstall PHP when the container rootfs is reset
```
Login: `admin@example.com` / `password` (created by `DatabaseSeeder`).

> Tests must run with a clean `APP_ENV`: `env -u APP_ENV php artisan test`. If the shell exports
> `APP_ENV=local`, PHPUnit keeps that value and CSRF protection stays enabled, so POST tests fail with 419.

## Domain model
- `Brand` — صفحة/عميل: `name, slug, color, sort_order, is_active, notes`. Route key = `slug`.
- `AdEntry` — إعلان: `brand_id, title, url, budget, spent, exchange_rate, period_from, period_to, note, status`.
  `status` ∈ active|completed|paused|cancelled; `rate()` falls back to `Setting::exchangeRate()`,
  `spentLyd() = spent × rate`.
- `Payment` — دفعة: `brand_id (nullable = الحساب العام), treasury_id, label, amount, currency (USD|LYD), exchange_rate, paid_at, note`.
  `lydAmount()`/`usdAmount()` convert with the payment's own rate.
- `Treasury` — خزينة (وسيلة دفع): `name, slug, type (bank|cash), opening_balance, is_active, sort_order, notes`.
- `Setting` — key/value; `exchange_rate` is the default rate for new records.

Money rules live in `App\Services\Ledger` and `App\Support\Totals`:

- budget = "القيمة المخصصة", spent = "القيمة النهائية" (the actual spend). `budgetLeft = budget − spent`.
- per record LYD = `ROUND(amount * rate, 2)`; aggregates use `SUM(ROUND(..., 2))` so a total always
  equals the sum of the values shown in its column (never `ROUND(SUM(...))`).
- rate = the record's own `exchange_rate`, falling back to `Setting::exchangeRate()` when null/0.
- payments: USD → `amount`, LYD → `amount / rate` for the USD side; the LYD side is
  `amount` (LYD) or `amount * rate` (USD).
- `remaining = spent − paid` (the budget is not subtracted); negative means the client overpaid.
- company totals include payments with `brand_id = NULL` (الحساب العام); per-brand totals do not.

## Conventions
- UI text is written in Arabic and wrapped in `__()`; `lang/en.json` maps the Arabic keys to English
  (JSON keys, so no key naming needed). Month names translate through `Format::month()`.
- Layout direction/locale come from `App\Http\Middleware\SetLocale` (session key `locale`);
  switch via `GET /locale/{ar|en}`.
- Theme: `[data-theme="dark"]` on `<html>`, toggled by `window.adsLedgerToggleTheme()` and stored in
  localStorage. All colors must go through the CSS variables in `:root` / `[data-theme="dark"]`.
- Use logical CSS properties (`inset-inline-*`, `margin-inline-*`, `text-align: start`) so both
  directions work.
- Money helpers: `usd()`, `lyd()`, `num()`, `rate_label()`, `signed_usd()`.
- Tests use real SQLite (`RefreshDatabase`) and real HTTP requests; no mocks.
- Printing: rate columns carry `.col-rate` and are hidden by `@media print` in `public/css/app.css`;
  interactive chrome (filters, buttons, nav) carries `.no-print`. `reports/index` adds a `.print-head`
  (company, scope, period, print date) that only shows on paper. Keep these classes when adding tables.
