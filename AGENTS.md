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
- `Payment` — دفعة: `brand_id (required in the form), treasury_id (بطاقة الدفع), settlement_treasury_id (خزينة الدينار),
  label, amount (USD), currency (always USD), exchange_rate, paid_at, note`.
  `lydAmount() = amount × rate`. `PaymentRequest::prepareForValidation()` forces USD and fills the rate from
  `Setting::exchangeRate()` when empty; the controller persists the first USD/LYD treasury when the selects are empty.
  `Payment::booted()` keeps the money in sync: `saved` → `App\Services\TreasuryEffects::sync()` (drops the old rows and
  recreates them), `deleted` → `clear()`.
- `Treasury` — خزينة (وسيلة دفع): `name, slug, type (bank|cash), currency (USD|LYD), opening_balance, is_active, sort_order, notes`.
  `currency` defaults to LYD for cash and USD for bank (set in `booted()`).
  `balance($currency) = opening + deposits − withdrawals`, all expressed in the requested currency
  (`balanceUsd()`, `balanceLyd()`); `money()` formats in the treasury's own currency.
  Payments are **not** added on top of the balance — they already exist as transactions.
  `status` = inactive|negative|active, with `status_label` / `status_tone` for badges.
- `TreasuryTransaction` — حركة خزينة: `treasury_id, payment_id (nullable), type (deposit=شحن|withdraw=خصم),
  source (manual|payment), amount, currency, exchange_rate, occurred_at, note`.
  `usdAmount()`/`lydAmount()` mirror `Payment`; `is_from_payment` blocks manual deletion (`TreasuryController::destroyTransaction`).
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
- treasury balance = `opening + deposits − withdrawals` in the treasury currency; payment-driven
  movements (خصم USD على البطاقة + شحن LYD إلى الكاش) are rows of `treasury_transactions`.

## Reporting & exports
- `App\Services\ReportBuilder` builds the monthly report data once for both the screen
  (`ReportController`) and the Excel export (`ExportController::report`).
- Print/PDF hides `.col-rate` (سعر الصرف) and `.col-lyd` (القيمة بالدينار) plus `.stat-hint` (LYD hints) via `@media print`.
- Exports never include the rate or dinar columns: `/export/entries` and `/export/payments` are CSV,
  `/export/report` is an HTML-table `.xls` (no PhpSpreadsheet needed).

## UI notes
- `.vault-card` (public/css/app.css) renders treasuries as payment cards: `--bank` (MasterCard) and `--cash`.
  Used on both the dashboard and `/treasuries`; statuses are shown as badges.
- `/treasuries` also hosts the charge/deduct form (`#tx-form`) and the movement table.
- `layouts/app.blade.php` exposes `@stack('scripts')` for page-level scripts.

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
