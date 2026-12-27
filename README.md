# Pizza Express — Pizza Ordering System (Laravel)

A full-stack pizza ordering web application built with **Laravel 12.78**, **MySQL**, **Eloquent ORM**, **Blade Components**, **Bootstrap 5 (LTR/RTL)**, and **AJAX Polling**, supporting **Arabic & English** (`ar` / `en`).

---

## Features

- **Authentication & Security**
  - Customer registration, login, and logout (`RegisteredUserController`, `AuthenticatedSessionController`, `LoginRequest` with rate limiting).
  - Forgot Password & Reset Password flow (`PasswordResetLinkController`, `NewPasswordController`, `password_reset_tokens` table, local mail logging to `storage/logs/laravel.log`).
  - Profile management (`ProfileController`: update name, email, and password).
  - CSRF protection on all forms and AJAX `PATCH` requests.
- **Role-Based Access Control**
  - `role` column on `users` (`customer` / `admin`).
  - Custom `AdminMiddleware` (`admin` alias in `bootstrap/app.php`) blocking non-admin users with `403 Forbidden`.
  - Role-based redirect after login (Customer -> `/dashboard`, Admin -> `/admin/dashboard`).
- **Menu & Ordering**
  - Seeded pizzas (`Margherita` and `Pepperoni`) via `PizzaSeeder`.
  - `StoreOrderRequest` Form Request validating `pizza_id` (`exists:pizzas,id`) and `quantity` (`1..10`).
  - New orders start with status `pending` and belong strictly to the authenticated user (`$order->user_id`).
- **Live Dashboards (5s AJAX Polling)**
  - **Customer Dashboard (`/dashboard`):** Displays only the logged-in customer's orders (`Order::where('user_id', auth()->id())`) and polls `/dashboard/orders.json` every 5 seconds.
  - **Admin Dashboard (`/admin/dashboard`):** Displays summary cards (Pending, Approved today, Total today, Revenue today) and all customer orders, polls `/admin/dashboard/orders.json` every 5 seconds, and approves orders with one click (`PATCH /admin/orders/{order}/approve`).
- **Bilingual Support (Arabic & English)**
  - Language switcher (`/lang/ar`, `/lang/en`) stored in both session and persistent cookie (`SetLocale` middleware), preserved across login and logout.
  - Automatic `dir="rtl"` + Bootstrap 5 RTL for Arabic and `dir="ltr"` + Bootstrap 5 for English.

---

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12.78, Eloquent ORM, Form Requests, Middleware
- **Database:** MySQL / MariaDB (`pizza_app`)
- **Frontend:** Blade Components (`app-layout`, `pizza-card`, `primary-button`), Bootstrap 5.3 (LTR & RTL CDN), Vanilla JS (`fetch` + `setInterval`)
- **Testing:** Feature tests in `tests/Feature/` (`PizzaOrderingTest.php`, `AuthAndPasswordResetTest.php`)

---

## Project Structure

```text
pizza-app/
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
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── PizzaSeeder.php
├── lang/
│   ├── ar/validation.php
│   ├── ar.json
│   └── en.json
├── resources/views/
│   ├── admin/dashboard.blade.php
│   ├── auth/ (login, register, forgot-password, reset-password)
│   ├── components/ (app-layout, pizza-card, primary-button)
│   ├── dashboard/customer.blade.php
│   ├── menu/index.blade.php
│   ├── profile/edit.blade.php
│   └── welcome.blade.php
├── routes/
│   ├── auth.php
│   └── web.php
└── tests/Feature/
    ├── AuthAndPasswordResetTest.php
    └── PizzaOrderingTest.php
```

---

## Setup & Running Locally

1. **Start MySQL** (e.g., via XAMPP Control Panel) and create the database:
   ```sql
   CREATE DATABASE pizza_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. **Install dependencies** (if cloning fresh):
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
3. **Configure `.env`** for MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pizza_app
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Run migrations & seeders:**
   ```bash
   php artisan migrate --seed
   ```
5. **Start the development server:**
   ```bash
   php artisan serve
   ```
6. Open **http://127.0.0.1:8000** in your browser.

---

## Demo Credentials

- **Admin:** `admin@pizza.com` / `admin123`
- **Customer:** `customer@pizza.com` / `password123` *(or register a new account at `/register`)*

---

## Key URLs

| Page | URL |
| :--- | :--- |
| Home | `http://127.0.0.1:8000/` |
| Register | `http://127.0.0.1:8000/register` |
| Login | `http://127.0.0.1:8000/login` |
| Forgot Password | `http://127.0.0.1:8000/forgot-password` |
| Profile | `http://127.0.0.1:8000/profile` |
| Menu | `http://127.0.0.1:8000/menu` |
| Customer Dashboard | `http://127.0.0.1:8000/dashboard` |
| Admin Dashboard | `http://127.0.0.1:8000/admin/dashboard` |

---

## Running Tests

When dev dependencies (`phpunit`) are installed (`composer install`):
```bash
php artisan test
```

## Pushing to GitHub

```bash
git remote add origin https://github.com/YOUR_USERNAME/pizza-laravel.git
git push -u origin main
```
