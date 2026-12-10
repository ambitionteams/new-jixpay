# JixPay

Laravel application for digital services, customer accounts, unpaid orders, and sandbox payment checkout. See [cPanel deployment](DEPLOY.md). Run `php artisan test` for the local suite. Local and testing environments can load illustrative catalog data with `php artisan db:seed`. Production packages and seller policies are entered by the administrator.

## Target stack
Laravel 12, PHP 8.2+, MySQL, Blade, responsive Midnight/Cobalt UI, cPanel deployment with document root set to public/.

## Acceptance criteria
- Public service catalog, genuine service descriptions, pricing, contact and policies; technical SEO.
- Client registration/login, personal/business billing profiles, Indian business GSTIN required by platform policy.
- USD default; manual INR/USD/EUR selection; explicit admin-managed prices for monthly, annual and one-time plans. Cart and invoice use the selected currency; server validates price and currency.
- Admin authorization, service and plan management, customer orders and invoices, configurable support email (initial requested value support@thebridge.com).
- Stripe and Dodo configuration with encrypted credentials, verified webhooks, idempotency, test mode; live payments disabled until eligibility and configuration are verified.
- Closed-loop service credits, separate currency ledgers, no transfers or withdrawals; funding disabled until permitted.
- GST invoice configuration based on verified seller registration and applicable tax treatment.
- Automated tests, secure admin creation, deployment instructions and no committed secrets.

Payment provider approval is not guaranteed. Do not publish invented business details, testimonials or portfolio claims. Verify legal entity, tax registration and provider eligibility before launch.
