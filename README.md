# JixPay Software

Laravel 12 website and store for a software company selling **ready-made CRM, HRMS and invoicing software** plus **web development and SEO services**. Blue-and-white responsive design, published plans in INR and USD, customer accounts with invoices, a full admin panel, and **Razorpay**, **Cashfree** and **Stripe** checkout. It is built to meet payment-gateway website requirements.

## Features
- **Public site:** home, solutions, 5 category pages (CRM, HRMS, Invoice Management, Web Development, SEO), pricing with monthly/yearly toggle, about, contact form, legal centre. Each page has 6 or more sections.
- **Policies:** Privacy, Terms & Conditions, Refund, Cancellation, Shipping & Delivery, Pricing, Cookie, Disclaimer. They are editable in admin and filled automatically with the business details from Settings.
- **Cart & checkout:** add several plans to a cart without signing in; sign-in is asked only at checkout. Payment-first checkout page with optional billing details (blank fields fall back to the profile). Server-side prices and tax (GST), GSTIN validation, prepaid terms (no auto-debit), Razorpay Standard Checkout (signature + amount verified, auto-capture), Stripe Checkout and Cashfree PG (API 2023-08-01). Webhooks are signature-verified and amount-checked, and payment confirmation is idempotent.
- **Client portal (SaaS layout with sidebar):** dashboard, My services (validity, renew), orders, invoices (view / PDF), wallet, profile, Settings & security (password, 2-step sign-in), help & support. Responsive down to 360 px.
- **Wallet:** closed-loop prepaid balance in INR and USD. GST is charged on the recharge invoice; plans paid from the wallet carry no further GST. Admin can credit or debit any wallet with a note; every movement is in a ledger.
- **Invoices:** every payment (plans and wallet recharges) gets a sequential invoice number. Prefix and starting number are set in Admin → Settings.
- **Security:** 6-digit email code to verify new accounts before first sign-in (can be switched off in Settings), optional 2-step sign-in (email code at every login) for customers and admins, suspended accounts signed out immediately, security headers, HTTPS forced in production.
- **Admin (separate URL, default `/jxs-control/login`, set by `ADMIN_PATH` in `.env`):** dashboard with revenue, growth, 12-month chart, order-status mix, renewals due, top plans and customer wallets; plans and pricing (INR/USD, monthly/yearly/one-time), categories, orders (items, invoice number, manual status and payment reference), user management (create, edit any user's email, suspend, admin rights, email-verified and 2-step flags, wallet credit/debit), enquiries, CSV exports, policy editor, settings (business details, tax, SMTP email, encrypted gateway keys with test/live mode).
- **Accounts:** personal or business sign-up (business requires company name and accepts an optional GSTIN, validated and printed on invoices), plus forgot-password and reset by email.
- **Emails:** sent through the SMTP mailbox set in admin: welcome, password reset, payment receipt, enquiry acknowledgement, and admin alerts for new payments and enquiries.

## Local setup
```sh
composer install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan jixpay:admin you@your-domain.com
php artisan serve
```
Run the tests with `php artisan test`. No Node build is needed: CSS and JS are plain files in `public/`.

## Where to edit
| What | Where |
|---|---|
| Prices, plan features | Admin → Plans & Pricing |
| Business name, address, email, GSTIN, tax | Admin → Settings & Payments |
| Gateway keys and test/live mode (Razorpay / Cashfree / Stripe) | Admin → Settings & Payments |
| SMTP email (support@ mailbox), test email | Admin → Settings → Email (SMTP) |
| Policy text | Admin → Policies & Pages |
| Long-form category copy (features, FAQs) | `config/catalog.php` |
| Invoice prefix / starting number, wallet limits, email verification | Admin → Settings & Payments |
| Design | `public/css/site.css` (website, cart, checkout), `public/css/admin.css` (admin shell), `public/css/app.css` (client portal) |

## Before applying to Razorpay / Cashfree / Stripe
1. Fill in **every** business detail in Settings. The legal name and address must match your PAN/GST/incorporation documents. Use a support email on your own domain.
2. Make sure the products, features and prices on the site describe exactly what you deliver.
3. Have a professional review the policy texts for your jurisdiction.
4. Deploy on your own domain with HTTPS.
5. Test in sandbox mode first, then switch to live keys.

Webhook URLs: `/webhooks/cashfree` and `/webhooks/stripe` (events `checkout.session.completed`, `checkout.session.async_payment_succeeded`).

This site makes the review straightforward, but approval is decided by the provider. See [DEPLOY.md](DEPLOY.md) for cPanel deployment.
