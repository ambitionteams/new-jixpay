# cPanel installation
## Updating an existing installation

Open the cPanel Terminal in the Git checkout that contains `artisan`. Back up the database before applying migrations. Preserve the existing private `.env` and application key. Use the PHP CLI and Composer selected for this domain.

```sh
git pull --ff-only origin main &&
composer install --no-dev --prefer-dist --optimize-autoloader &&
php artisan optimize:clear &&
php artisan migrate --force &&
php artisan optimize
```

Check the deployed revision with `git rev-parse --short HEAD`. Open the domain's `/up`, catalog and cart. For a first installation, follow the steps below.

## First installation
Use PHP 8.2 or later with the Laravel extensions, PDO MySQL and Composer 2. Place the checkout outside public_html and set the domain document root to the checkout's public directory. Use HTTPS. Create a dedicated MySQL database and user in cPanel.

```sh
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```
Set APP_NAME=JixPay, APP_ENV=production, APP_DEBUG=false, APP_URL to the HTTPS origin, SESSION_SECURE_COOKIE=true and DB_CONNECTION=mysql. Enter DB_HOST, DB_DATABASE, DB_USERNAME and DB_PASSWORD privately. Preserve the application key across upgrades and backups.

```sh
php artisan migrate --force
php artisan jixpay:admin admin@your-domain.example
php artisan optimize
```
Use an unused email under your control. Grant PHP write access to storage and bootstrap/cache. Configure real packages, per-currency amounts in minor units, support details and approved policy text in /admin. Test a private account and unpaid checkout before sharing the site.

For Stripe, supply a sandbox secret key and the corresponding test endpoint signing secret in the admin panel. Subscribe the test endpoint at /hooks/test/stripe to checkout.session.completed and checkout.session.async_payment_succeeded. For Dodo, supply test-mode credentials and the Standard Webhooks signing secret for /hooks/test/dodo, subscribed to payment.succeeded. Set DODO_TEST_PRODUCT_USD, DODO_TEST_PRODUCT_INR and DODO_TEST_PRODUCT_EUR to the corresponding test pay-what-you-want product IDs. Rebuild the config cache after changing environment values. Exercise a provider-hosted checkout in each enabled currency before sharing sandbox access.

Service periods describe the term purchased. The hosted integrations collect a single test payment per order. The dashboard displays existing internal credits by currency. Public funding, transfers and withdrawals are unavailable. Issue printable invoices from Administration → Manage orders using the verified legal seller details and the approved tax-inclusive breakdown for that order.
