# Pizza Express — Detailed Project Report & Documentation

A full-stack **Pizza Ordering System** built with **Laravel 12.78**, **MySQL/MariaDB**, **Eloquent ORM**, **Blade Components**, **Bootstrap 5 (LTR/RTL)**, and **AJAX 5-Second Polling**, with full **Arabic & English (`ar` / `en`)** bilingual support.

---

## 1. Executive Summary

The application allows guests to browse the pizza menu, register, log in, or reset a forgotten password. Authenticated customers can browse 5 pizzas with real images, place orders (validated via a Laravel Form Request), manage their profile, and watch their order status update automatically from `pending` to `approved` every 5 seconds without reloading the page. Admins are automatically redirected to a protected admin dashboard where they see live statistics and all customer orders, and can approve pending orders with one click.

---

## 2. Tech Stack

| Layer | Technology Used | Purpose |
| :--- | :--- | :--- |
| **Framework** | Laravel `12.78.0` (PHP `8.2.12`) | MVC architecture, routing, validation, auth, migrations |
| **Database** | MySQL / MariaDB `10.4.32` (`pizza_app`) | Persistent storage for users, pizzas, orders, sessions, reset tokens |
| **ORM** | Eloquent ORM | Relationships (`User` -> `Order`, `Order` -> `Pizza`), eager loading |
| **Templates & UI** | Blade Components + Bootstrap `5.3.3` CDN (LTR & RTL) | Responsive mobile/desktop UI, reusable components |
| **Live Updates** | Vanilla JS (`fetch` + `setInterval` 5000ms) | Real-time polling on customer and admin dashboards |
| **Localization** | Laravel JSON & PHP Localization (`ar` / `en`) | Full Arabic/English translation + RTL/LTR layout switching |
| **Version Control** | Git (`main` branch initialized locally) | Local source history tracking |

---

## 3. Functional Requirements Implemented

### 3.1 Authentication, Password Reset & Profile (`routes/auth.php` & `routes/web.php`)
- **Customer Registration (`GET/POST /register`):** `RegisteredUserController` validates name, unique lowercase email, and confirmed password, creates a `customer` account, logs in, regenerates session, and redirects to `/menu`.
- **Login & Role-Based Redirect (`GET/POST /login`):** `AuthenticatedSessionController` uses `LoginRequest` (Form Request with 5-attempt rate limiting / throttling). After login:
  - `admin` redirects to `/admin/dashboard`.
  - `customer` redirects to `/dashboard`.
- **Logout (`POST /logout`):** Logs out, invalidates the session, regenerates the CSRF token, and preserves the active language (`locale`) across logout.
- **Forgot & Reset Password (`GET/POST /forgot-password`, `GET/POST /reset-password/{token}`):** `PasswordResetLinkController` and `NewPasswordController` generate reset tokens in `password_reset_tokens` and log reset emails to `storage/logs/laravel.log` (`MAIL_MAILER=log`), allowing full password recovery.
- **Profile Management (`GET/PATCH /profile`, `PUT /profile/password`):** `ProfileController` + `ProfileUpdateRequest` allow updating name, email, and password.

### 3.2 Role-Based Security & Middleware (`bootstrap/app.php`)
- **`auth` Middleware:** Protects `/menu`, `/orders`, `/dashboard`, `/dashboard/orders.json`, `/profile`, and all `/admin/*` routes. Unauthenticated requests redirect to `/login`.
- **`AdminMiddleware` (`admin` alias):** Checks `auth()->check() && auth()->user()->isAdmin()` (`role === 'admin'`). Non-admin users receive `403 Forbidden`.
- **CSRF Protection:** All HTML forms include `@csrf`, and AJAX `PATCH` requests send `X-CSRF-TOKEN` from `<meta name="csrf-token">`.
- **Customer Data Isolation:** `CustomerDashboardController` scopes queries strictly with `->where('user_id', auth()->id())`, ensuring customers can never view other customers' orders.

### 3.3 Database Schema & Models
1. **`users` (`0001_01_01_000000_create_users_table.php` + `2026_12_27_000001_add_role_to_users_table.php`):**
   - Columns: `id`, `name`, `email` (unique), `role` (`string`, default `'customer'`), `email_verified_at`, `password` (`hashed` cast), `remember_token`, `timestamps`.
   - Model `App\Models\User`: `orders()` (`hasMany`), `isAdmin(): bool`.
2. **`pizzas` (`2026_12_27_000002_create_pizzas_table.php` + `2026_12_27_000004_add_image_to_pizzas_table.php`):**
   - Columns: `id`, `name`, `description`, `price` (`decimal(8,2)`), `image` (`string`, nullable), `timestamps`.
   - Model `App\Models\Pizza`: `orders()` (`hasMany`).
3. **`orders` (`2026_12_27_000003_create_orders_table.php`):**
   - Columns: `id`, `user_id` (`foreignId` -> `users` with `cascadeOnDelete`), `pizza_id` (`foreignId` -> `pizzas`), `quantity` (`unsignedInteger`), `status` (`string`, default `'pending'`), `timestamps`.
   - Model `App\Models\Order`: `user()` (`belongsTo`), `pizza()` (`belongsTo`), `total(): float`.

### 3.4 Menu & Seeded Data (`database/seeders/PizzaSeeder.php` & `DatabaseSeeder.php`)
- **Seeded Users:**
  - Admin: `admin@pizza.com` / `admin123` (`role = 'admin'`)
  - Demo Customer: `customer@pizza.com` / `password123` (`role = 'customer'`)
- **Seeded Pizzas (5 items with real images in `public/images/pizzas/`):**

| # | English Name | Arabic Name | Price (Rs.) | Image File |
| :---: | :--- | :--- | :---: | :--- |
| 1 | Margherita | مارجريتا | 1,200.00 | `public/images/pizzas/margherita.jpg` |
| 2 | Pepperoni | بيبروني | 1,500.00 | `public/images/pizzas/pepperoni.jpg` |
| 3 | Supreme Deluxe | سوبريم ديلوكس | 1,800.00 | `public/images/pizzas/supreme.jpg` |
| 4 | Pizza Time Special | بيتزا تايم الخاصة | 1,650.00 | `public/images/pizzas/pizza-time.jpg` |
| 5 | Family Pizza Trio | عرض العائلة الثلاثي | 3,200.00 | `public/images/pizzas/family-trio.jpg` |

### 3.5 Ordering & Live Dashboards
- **Placing Orders (`POST /orders`):** `OrderController@store` uses `StoreOrderRequest` (`pizza_id` required/integer/`exists:pizzas,id`; `quantity` required/integer/`min:1`/`max:10`). Creates order with `status = 'pending'` and redirects to `/dashboard` with flash success message.
- **Customer Dashboard (`/dashboard` & `/dashboard/orders.json`):** Renders customer orders and polls `/dashboard/orders.json` every 5 seconds, updating badges (`pending` -> `approved`) without page reload and escaping HTML output in JS.
- **Admin Dashboard (`/admin/dashboard`, `/admin/dashboard/orders.json`, `PATCH /admin/orders/{order}/approve`):** Shows 4 live stat cards (*Pending*, *Approved today*, *Total today*, *Revenue today*) and all orders from all customers with an **Approve** button for pending orders.

### 3.6 Bilingual Arabic & English Support (RTL / LTR)
- **Language Switcher (`/lang/ar`, `/lang/en`):** Saves selection in both `session('locale')` and a 1-year `locale` cookie so language choice persists across login, logout, and new sessions.
- **`SetLocale` Middleware:** Registered globally on the `web` middleware group in `bootstrap/app.php`.
- **RTL & LTR UI:** `resources/views/components/app-layout.blade.php` switches `<html lang="..." dir="rtl|ltr">`, loads Bootstrap `5.3.3` RTL CSS + `Cairo` Google Font for Arabic, and standard Bootstrap `5.3.3` CSS for English.
- **Localized Content:** Covers navigation, headings, buttons, status labels, pizza names/descriptions (`lang/en.json`, `lang/ar.json`), Laravel validation rules (`lang/ar/validation.php`), and JSON feeds used by 5s polling.

---

## 4. Complete Project File Map

```text
C:\xampp\htdocs\pizza-app\
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/DashboardController.php
│   │   │   ├── Auth/
│   │   │   │   ├── AuthenticatedSessionController.php
│   │   │   │   ├── NewPasswordController.php
│   │   │   │   ├── PasswordResetLinkController.php
│   │   │   │   └── RegisteredUserController.php
│   │   │   ├── CustomerDashboardController.php
│   │   │   ├── MenuController.php
│   │   │   ├── OrderController.php
│   │   │   └── ProfileController.php
│   │   ├── Middleware/
│   │   │   ├── AdminMiddleware.php
│   │   │   └── SetLocale.php
│   │   └── Requests/
│   │       ├── Auth/LoginRequest.php
│   │       ├── ProfileUpdateRequest.php
│   │       └── StoreOrderRequest.php
│   └── Models/
│       ├── Order.php
│       ├── Pizza.php
│       └── User.php
├── bootstrap/app.php
├── database/
│   ├── factories/ (OrderFactory.php, PizzaFactory.php, UserFactory.php)
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_12_27_000001_add_role_to_users_table.php
│   │   ├── 2026_12_27_000002_create_pizzas_table.php
│   │   ├── 2026_12_27_000003_create_orders_table.php
│   │   └── 2026_12_27_000004_add_image_to_pizzas_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── PizzaSeeder.php
├── lang/
│   ├── ar/validation.php
│   ├── ar.json
│   └── en.json
├── public/images/pizzas/
│   ├── family-trio.jpg
│   ├── margherita.jpg
│   ├── pepperoni.jpg
│   ├── pizza-time.jpg
│   └── supreme.jpg
├── resources/views/
│   ├── admin/dashboard.blade.php
│   ├── auth/
│   │   ├── forgot-password.blade.php
│   │   ├── login.blade.php
│   │   ├── register.blade.php
│   │   └── reset-password.blade.php
│   ├── components/
│   │   ├── app-layout.blade.php
│   │   ├── pizza-card.blade.php
│   │   └── primary-button.blade.php
│   ├── dashboard/customer.blade.php
│   ├── menu/index.blade.php
│   ├── profile/edit.blade.php
│   └── welcome.blade.php
├── routes/
│   ├── auth.php
│   └── web.php
└── tests/Feature/
    ├── AuthAndPasswordResetTest.php
    ├── ExampleTest.php
    └── PizzaOrderingTest.php
```

---

## 5. Setup & Running Locally (VS Code / Terminal)

1. **Start MySQL** from the **XAMPP Control Panel** (`MySQL` -> `Start`).
2. **Open project in VS Code:** `C:\xampp\htdocs\pizza-app`.
3. **Database & Seeding** (already run locally; re-run anytime with):
   ```powershell
   php artisan migrate --seed
   ```
4. **Start Laravel Development Server:**
   ```powershell
   php artisan serve
   ```
5. **Open in Browser:**
   - Home: `http://127.0.0.1:8000/`
   - Login: `http://127.0.0.1:8000/login`
   - Register: `http://127.0.0.1:8000/register`
   - Menu: `http://127.0.0.1:8000/menu`
   - Customer Dashboard: `http://127.0.0.1:8000/dashboard`
   - Admin Dashboard: `http://127.0.0.1:8000/admin/dashboard`
   - Profile: `http://127.0.0.1:8000/profile`

---

## 6. Verification & Test Report

### 6.1 Live End-to-End HTTP Verification (All Passed)
Verified directly against the live `php artisan serve` (`http://127.0.0.1:8000`) and MySQL (`pizza_app`):
- **Guest Guards:** `/menu`, `/dashboard`, `/admin/dashboard`, and `/profile` redirect unauthenticated users (`302`) to `/login`.
- **Registration & Ordering:** Customer A registered (`POST /register`), redirected to `/menu`, placed order (`pending`), verified in `/dashboard/orders.json`.
- **Customer Isolation:** Customer B logged in and queried `/dashboard/orders.json`; verified Customer A's order ID is NOT exposed to Customer B.
- **Admin Authorization:** Customer B blocked (`403 Forbidden`) when requesting `/admin/dashboard`.
- **Form Request Validation:** Invalid order (`quantity=0` and `quantity=999`) rejected with validation errors.
- **Forgot & Reset Password:** `GET/POST /forgot-password` wrote reset link to `storage/logs/laravel.log`; `GET /reset-password/{token}` and `POST /reset-password` updated the password; login with the new password succeeded.
- **Admin Approval Flow:** Admin (`admin@pizza.com`) logged in, redirected to `/admin/dashboard`, approved order via `PATCH /admin/orders/{id}/approve`, and Customer A's `/dashboard/orders.json` immediately updated to `approved`.
- **Bilingual AR/EN & Persistence:** Switched to `/lang/ar` (`dir="rtl"`, `bootstrap.rtl.min.css`), verified Arabic menu/dashboards/JSON (`مارجريتا`, `بيبروني`, `سوبريم ديلوكس`, `بيتزا تايم الخاصة`, `عرض العائلة الثلاثي`, `تمت الموافقة`), and verified Arabic persists across `POST /logout` and re-login.
- **Static Image Delivery:** All 5 pizza images returned `HTTP 200` from `/images/pizzas/*.jpg`.

### 6.2 Feature Test Suite (`tests/Feature/`)
Automated PHPUnit feature tests are written in:
- `tests/Feature/PizzaOrderingTest.php`
- `tests/Feature/AuthAndPasswordResetTest.php`

Run them once dev dependencies are installed:
```powershell
composer install
php artisan test
```

---

## 7. Environment Notes & Remaining Optional Steps

1. **Laravel `12.78` vs Laravel `13`:** The machine runs **PHP `8.2.12`**, while Laravel 13 requires PHP `8.3+`, so Laravel `12.78` (compatible with PHP `8.2`) was installed using the exact same Laravel 12/13 structure.
2. **Project Location:** Created in `C:\xampp\htdocs\pizza-app` because folder protection on `Documents` blocked `php`/`composer` write operations.
3. **Offline Package Constraints:** Because external network access to Packagist/npm was unavailable during later setup steps (`curl error 7`), `laravel/breeze --dev`, `phpunit/phpunit`, and `npm run build` (Tailwind/Vite) could not be downloaded. All Breeze-equivalent auth controllers, `LoginRequest`, password reset views, profile management, and Bootstrap 5 CDN (LTR/RTL) styling were implemented directly and verified live.
4. **GitHub Push:** Local Git is initialized (`main` branch). To push to GitHub when online:
   ```powershell
   git remote add origin https://github.com/YOUR_USERNAME/pizza-laravel.git
   git push -u origin main
   ```
5. **Optional Future Enhancements (Outside Core Scope):** Admin Pizza CRUD, image upload UI, shopping cart, customer order cancellation, email notifications, pagination/search, Laravel Reverb WebSockets, revenue charts, and Stripe payments.
