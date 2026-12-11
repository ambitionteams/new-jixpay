# cPanel deployment

Requirements: PHP 8.2+ with pdo_mysql, mbstring, openssl, fileinfo, curl; MySQL; HTTPS (free AutoSSL in cPanel). Composer is only needed if you upload the source without `vendor/`.

## 1. Upload

**Option A: production zip (no Composer needed).** Upload `jixpay-production.zip` to your home folder (for example `/home/USER/`) and extract it. You get `/home/USER/jixpay/`.

**Option B: from source.** Upload or clone the project to `/home/USER/jixpay/`, then in cPanel → Terminal run `composer install --no-dev --optimize-autoloader`.

## 2. Point the domain at `public/`

- **Addon domain or subdomain:** cPanel → Domains → Manage → set *Document Root* to `jixpay/public`.
- **Main domain (`public_html` cannot be changed):** move everything inside `jixpay/public/` into `public_html/`, then edit `public_html/index.php` and replace `__DIR__.'/..'` with `__DIR__.'/../jixpay'` (three places: maintenance, autoload, bootstrap).

Only the `public` folder may be reachable from the web. Never put `.env` inside `public_html`.

## 3. Database and `.env`

1. cPanel → MySQL Databases: create a database and user, and give the user ALL PRIVILEGES.
2. Copy `.env.production.example` to `.env` and fill in `APP_URL` (https), `ADMIN_PATH`, and `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD`.
3. In Terminal, inside `jixpay/`:

```sh
php artisan key:generate
php artisan migrate --seed --force
php artisan jixpay:admin ambitionmanagements@gmail.com
php artisan optimize
```

`jixpay:admin` asks for the password (12+ characters). Make `storage/` and `bootstrap/cache/` writable (755; 775 if your host needs it).

> Keep `APP_KEY` unchanged forever. Gateway keys and the SMTP password are encrypted with it. If it changes, enter them again in Settings.

## 4. Admin console

Sign in at `https://your-domain.com/<ADMIN_PATH>/login` (default `/jxs-control/login`). The old `/admin` URL returns 404 and the path is not listed in `robots.txt`.

### Settings → Business details
Fill in the legal name, support email, phone, registered address, GSTIN and jurisdiction exactly as on your KYC documents. They appear in the footer, contact page, invoices and all eight policies.

### Settings → Email (SMTP)
Every email goes out through this mailbox: password resets, welcome, payment receipts, enquiry replies, and admin alerts for new payments and enquiries.

1. cPanel → Email Accounts → create `support@your-domain.com`.
2. Connect Devices shows the values. Usually: host `mail.your-domain.com`, port `465`, encryption SSL, and the username is the full address.
3. Save, then use **Send a test email** at the bottom of the page.

If the test fails, try port 587 with TLS. Add the SPF and DKIM records in cPanel → Email Deliverability so mail does not land in spam.

### Settings → Invoices, wallet and sign-up security
- **Invoice numbering:** set the prefix (e.g. `JXS-` or `INV/26-27/`) and the next number. Numbers already used are skipped, so nothing repeats.
- **Wallet:** switch on/off and set minimum/maximum recharge amounts for INR and USD.
- **Require email verification:** new customers must enter a 6-digit code emailed to them. Configure SMTP first, otherwise new customers cannot receive the code. Existing accounts and users created by an admin count as verified.

### Settings → Payment gateways
Each gateway has an on/off switch and a test/live mode. Customers see only the switched-on gateways at checkout.

| Gateway | Keys | Webhook URL | Events |
|---|---|---|---|
| Razorpay | Key ID (`rzp_test_…` / `rzp_live_…`) + Key secret | `https://your-domain.com/webhooks/razorpay` + a secret you choose | `payment.captured`, `order.paid` |
| Cashfree | App ID + Secret key | `https://your-domain.com/webhooks/cashfree` | Payment success |
| Stripe | Secret key + Webhook signing secret | `https://your-domain.com/webhooks/stripe` | `checkout.session.completed`, `checkout.session.async_payment_succeeded` |

Test first: put the gateway in test mode with test keys, buy a plan, and check that the order turns *Paid*, the invoice opens and the receipt email arrives. After the gateway approves your account, switch to live mode with the live keys, and register the webhook again in live mode.

## Updating

Back up the database first, and keep `.env` as it is.

```sh
composer install --no-dev --optimize-autoloader   # skip if you uploaded a production zip
php artisan migrate --force
php artisan optimize
```

Seeding is safe to repeat: it only adds missing categories, plans and policy pages and never overwrites your edits. To add the new Invoice Management plans to an existing site run `php artisan db:seed --class=CatalogSeeder --force` once. The wallet clauses are added to existing policy pages by `migrate`, unless you already rewrote those pages.

## Troubleshooting

- **500 error:** check `storage/logs/laravel-YYYY-MM-DD.log`, folder permissions, and that `php artisan optimize` ran after you edited `.env`.
- **Emails not arriving:** use Send a test email in Settings. The error message is shown there, and failed sends are also logged.
- **Payment taken but order still pending:** check that the webhook URL and secret in the gateway dashboard match Settings. The webhook marks the order paid even if the customer closed the browser.
