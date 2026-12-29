# MM Store — Laravel learning app

A small e-commerce app that demonstrates the production-development topics in the study list. It uses Laravel 12, PHP 8.2+, SQLite by default, Blade, and Laravel Sanctum. KBZPay and WavePay are demonstration payment choices only; this project does not contact a payment gateway or charge money.

The web storefront supports guest and signed-in shopping carts, checkout with delivery details, and customer order history. Guest carts are merged into the customer's saved cart after login or registration. Checkout requires a customer account. Admins can manage products, categories, inventory, and order fulfillment from the admin navigation.

## Run locally

From this directory:

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open `http://127.0.0.1:8000`. Configure a real database and mail provider in `.env` before production use.

To enable the seeded administrator, set `ADMIN_EMAIL` and a strong `ADMIN_PASSWORD` in `.env` before running `php artisan migrate --seed`. A normal account can register through the site. Alternatively, promote an existing user through Tinker:

```powershell
php artisan tinker
```

```php
App\Models\User::where('email', 'you@example.com')->firstOrFail()->forceFill(['role' => 'admin'])->save();
```

Password reset links use Laravel's password broker. In local development, set `MAIL_MAILER=log`; the reset link is written to `storage/logs/laravel.log`.

## API examples

All API routes are under `/api/v1`.

```text
GET  /api/v1/products
GET  /api/v1/products/{id}
POST /api/v1/login                 { "email": "...", "password": "..." }
GET  /api/v1/user                  Authorization: Bearer <token>
POST /api/v1/orders                Authorization: Bearer <token>
```

Create orders with `items` entries containing `product_id` and `quantity`, plus a `payment_method` of `kbzpay`, `wavepay`, or `cash_on_delivery`. Login issues a Sanctum token with the `orders:create` ability. Pass the token in an `Authorization: Bearer ...` header. Tokens expire after `SANCTUM_TOKEN_EXPIRATION` minutes (60 by default).

## Where the concepts live

- Route groups, named/resource routes, and the invokable health controller: `routes/web.php`, `routes/api.php`, `app/Http/Controllers/HealthCheckController.php`
- Resource controllers, Form Requests, and validation: `app/Http/Controllers`, `app/Http/Requests`
- Guest/account carts, checkout, and cart merging: `app/Services/CartService.php`, `app/Http/Controllers/CartController.php`, `app/Http/Controllers/CheckoutController.php`
- Admin dashboard, order fulfillment, category management, and inventory: `app/Http/Controllers/Admin`
- Custom admin middleware, session authentication, and password reset: `app/Http/Middleware`, `app/Http/Controllers/Auth`
- Eloquent CRUD, relationships, and scopes: `app/Models`, `database/migrations`
- Factories and demo data: `database/factories`, `database/seeders`
- Gates and policies: `app/Providers/AppServiceProvider.php`, `app/Policies`
- REST resources and Sanctum: `app/Http/Resources`, `app/Http/Controllers/Api`
- Validated image uploads: `app/Http/Requests/StoreProductRequest.php`, `app/Http/Controllers/ProductController.php`
- Transactions, stock locking, and service/repository pattern: `app/Services`, `app/Contracts`, `app/Repositories`
- Custom stock-conflict response and error pages: `bootstrap/app.php`, `resources/views/errors`

## Security notes

Web forms include CSRF tokens, Blade's escaped `{{ }}` output is used for user content, validation is performed with Form Requests, Eloquent bindings are used instead of interpolated SQL, and model `$fillable` lists limit mass assignment. Roles are not accepted from public registration. Keep `APP_DEBUG=false`, use HTTPS, configure rate limits and mail, and review access policies before deploying.

## Production release checklist

This project is not ready to accept real payments yet. Before a customer-facing launch:

- Set `APP_ENV=production`, `APP_DEBUG=false`, a public HTTPS `APP_URL`, and a securely managed `APP_KEY`. Do not commit `.env` or provider credentials.
- Use a managed production database and durable shared cache/queue services; configure real email delivery and persistent object storage for product images.
- Use KBZPay's official merchant documentation and test credentials to implement and verify payment initiation, signed callbacks, duplicate callback handling, payment reconciliation, and failure/cancellation behavior. The current KBZPay/WavePay options are labels only and do not process payments.
- Configure real delivery fees and delivery coverage. Checkout currently collects recipient, phone, address, city/township, and an optional note, but does not calculate shipping.
- Define cancellation/refund rules and how stock is reserved or released when online payment fails. Admin cancellation currently restores ordered quantities to inventory.
- Build frontend assets with `npm run build`, apply reviewed migrations with `php artisan migrate --force`, and configure web-server document root to `public/`.
- Configure backups and test a restore; monitor application errors and payment/order failures. Keep sample product generation limited to local and test environments.

## Tests

```powershell
php artisan test
```
