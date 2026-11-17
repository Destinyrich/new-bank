# Online Bank (Laravel)

A complete online-banking application: a customer portal and an admin back office. This is a ground-up Laravel 13
rebuild of the Django `online_bank` project, with a new design and **every screen working**.

- **Customers:** deposit, withdraw, transfer (within the bank, to other banks, wire), mobile top-up, fixed deposits (FDR),
  pension savings (DPS), loans, statements, referrals, support tickets, profile and security (PIN, password, two-factor).
- **Admin:** dashboard, customer management, approval queues for deposits / withdrawals / transfers / top-ups / loans,
  plan and payment-method management, support desk, content (FAQs, branches, policy pages, testimonials), settings, staff.
- **Public site:** home, about, branches (with maps), contact, FAQ, policy pages, newsletter.
- English, Español, বাংলা, हिन्दी (see *Languages*).

## Quick start

Requirements: **PHP 8.3+**, Composer, and the usual Laravel extensions (`mbstring`, `openssl`, `pdo_sqlite` or `pdo_mysql`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `curl`).
There is **no Node / npm build step**: all CSS, fonts, icons and JS are vendored in `public/assets`.

```bash
composer install
composer setup          # copies .env, generates the key, creates the SQLite DB, migrates + seeds, links storage
php artisan serve       # http://localhost:8000
```

| Area | URL | Sign in |
|---|---|---|
| Customer portal | `/user/login` | `demo` / `password` (transaction PIN `123456`). Created only when `APP_ENV=local`. |
| Admin panel | `/admin/login` | `admin` / `password`. **Change this immediately** (Admin → Profile). |

Prefer MySQL/PostgreSQL? Set `DB_CONNECTION` and the `DB_*` values in `.env`, then `php artisan migrate --seed`.

## The scheduler (important)

FDR profit, DPS installments and loan installments are processed by `php artisan bank:process`, scheduled hourly.
Add **one** cron entry on the server:

```
* * * * * cd /path/to/online_bank && php artisan schedule:run >> /dev/null 2>&1
```

Admins can also press **Run now** (Settings → Charges & referrals). The dashboard warns if it has not run for 3 hours.
The command is idempotent: running it twice does not pay anything twice.

## How it works

**Money.** Every balance change goes through `App\Services\Ledger`, which row-locks the account, refuses to overdraw, and writes a
`transactions` record (amount, charge, balance after, remark). Business rules live in `app/Services`
(`FundsService`, `TransferService`, `SchemeService`, `TopupService`, `ReferralService`). Controllers stay thin.

**Authorizing payments.** Transfers, opening an FDR/DPS and mobile top-ups ask for a second confirmation: the customer's
6-digit **transaction PIN**, or a one-time code by email or SMS. Nothing moves until it is confirmed.

**Approval flows.** Deposits (manual payment + receipt), withdrawals, other-bank and wire transfers, top-ups and loans are reviewed by staff.
Rejecting a withdrawal, transfer or top-up automatically refunds the customer, including the charge. Approving twice does nothing.

**Schemes.**
- *FDR*: principal locked for the plan's lock-in days; profit = amount × rate% every N days; principal returned on close.
- *DPS*: first installment charged on opening, the rest on their due dates; at maturity the customer gets total × (1 + interest%).
  Withdrawing early returns what was deposited, without interest.
- *Loans*: installment = loan × plan %; staff approve, the amount is credited, installments are collected automatically.
- Late installments after the grace period add the late-fee % (Settings → Charges).

**Referrals.** Three levels, percentages set in Settings; paid when a referred customer's deposit is approved.

## Configuration

- **Settings** (Admin → Settings, super admins only): site name and currency, sign-up and email/mobile verification toggles,
  own-bank and wire limits and charges, statement fee, late fees, referral levels.
- **Configure** menu: deposit and withdraw methods, other banks, FDR/DPS/loan plans, top-up countries and operators.
- **Content** menu: FAQs, testimonials, branches (with Google Maps embed URLs), policy pages.
- **Staff**: create staff accounts; only super administrators can open Settings and Staff.

### Email and SMS
Mail defaults to the `log` driver (messages are written to `storage/logs/laravel.log`). Set `MAIL_*` in `.env` for real delivery.
SMS: no gateway is bundled. `App\Services\OtpService::send()` writes SMS codes to the log; call your provider there.

### Social sign-in
Install is already in `composer.json` (Laravel Socialite). Fill in the `GOOGLE_*`, `FACEBOOK_*`, `LINKEDIN_*` values in `.env`
and the buttons appear automatically. Callback URLs are listed in `.env.example`.

### Languages
The language switcher and locale handling are in place. `lang/es.json`, `bn.json` and `hi.json` translate the navigation, authentication,
dashboard, money screens, statuses and table headers (roughly the 200 most visible strings). Long explanatory sentences and the admin panel fall back to English.
To translate more, add the English string as a key in the JSON file.

## Going live checklist

1. `APP_ENV=production`, `APP_DEBUG=false`, set `APP_URL`, run `php artisan key:generate` once.
2. **`BANK_DEMO_OTP` must be off.** (It is automatically off outside `APP_ENV=local`.) In demo mode one-time codes are shown on screen.
3. Change the seeded admin password; delete or never seed the demo customer.
4. Configure real mail (`MAIL_*`), HTTPS, and the cron entry above.
5. Replace the sample content: deposit/withdraw methods, banks, branches, testimonials and the four policy pages
   (the seeded policy text is a **placeholder and not legal advice**: have it reviewed).
6. `php artisan storage:link` (done by `composer setup`), then `php artisan config:cache route:cache view:cache`.
7. Back up the database. This app handles money.

## Tests

```bash
composer test           # PHPUnit: ledger, transfers, deposits, withdrawals, FDR, DPS, loans, auth, TOTP (RFC 6238 vector)
```

## What changed from the Django project

The Django version only implemented registration, login and the profile. All other screens were static markup with no logic and the
database had no tables created, so there was no data to migrate. In this version every one of those screens is functional.

Decisions worth knowing:

- **Sign-in** uses email, username *or* account number plus a **password**. The 6-digit PIN is now the *transaction PIN*
  that authorizes payments, rather than the only login credential (a 6-digit number alone is too weak to guard a bank account).
- The original template's images and copy belong to its vendor and were not reused. The new design is original.
- Payment gateways are **manual** (customer pays, uploads a receipt, staff confirm). Card/automatic gateways are not included.
- Statements download as **CSV** (and print from the browser). PDF export is not included.
- Seeded plans are the ones from the original (6 FDR, 5 DPS, 3 loan plans). Branches, testimonials and methods are samples.
