# Pizza Express — التقرير الشامل وتوثيق مشروع نظام طلب البيتزا (Laravel)

تطبيق ويب متكامل لنظام طلب البيتزا (**Pizza Ordering System**) مبني بإطار العمل **Laravel 12.78** وقاعدة بيانات **MySQL/MariaDB** و**Eloquent ORM** ومكونات **Blade Components** وتنسيق **Bootstrap 5 (LTR/RTL)** مع التحديث التلقائي عبر **AJAX Polling** كل 5 ثوانٍ، ويدعم اللغتين **العربية والإنجليزية (`ar` / `en`)** بالكامل.

---

## 1. ملخص تنفيذي للمشروع

يتيح التطبيق للزوار تصفح قائمة البيتزا في الصفحة الرئيسية، وإنشاء حساب عميل جديد (**Register**)، وتسجيل الدخول (**Login**)، أو استعادة كلمة المرور (**Forgot / Reset Password**).
بعد تسجيل الدخول، يستطيع العميل (**Customer**) تصفح قائمة تضم **5 أصناف بيتزا بصور حقيقية**، وإرسال طلب جديد يتم التحقق منه عبر **Form Request**، وإدارة ملفه الشخصي (**Profile**)، ومتابعة حالة طلباته التي تتحدث تلقائياً من `pending` إلى `approved` كل 5 ثوانٍ دون إعادة تحميل الصفحة (**No Page Reload**).
أما المسؤول (**Admin**)، فيتم توجيهه تلقائياً بعد تسجيل الدخول إلى لوحة تحكم محمية (**Admin Dashboard**) تعرض إحصائيات اليوم وجميع طلبات العملاء مع إمكانية الموافقة الفورية بضغطة زر (**Approve**).

---

## 2. التقنيات المستخدمة (Tech Stack)

| الطبقة (Layer) | التقنية المستخدمة | الدور في المشروع |
| :--- | :--- | :--- |
| **إطار العمل (Framework)** | Laravel `12.78.0` (PHP `8.2.12`) | معمارية **MVC**، التوجيه (**Routing**)، التحقق، المصادقة، والتهجيرات (**Migrations**) |
| **قاعدة البيانات (Database)** | MySQL / MariaDB `10.4.32` (`pizza_app`) | تخزين المستخدمين، البيتزا، الطلبات، الجلسات (**Sessions**)، ورموز استعادة كلمة المرور |
| **التعامل مع البيانات (ORM)** | Eloquent ORM | العلاقات (`User` -> `Order`، `Order` -> `Pizza`) والتحميل المسبق (**Eager Loading**) |
| **القوالب والواجهات (UI)** | Blade Components + Bootstrap `5.3.3` CDN (LTR & RTL) | تصميم متجاوب مع الهاتف والكمبيوتر ومكونات قابلة لإعادة الاستخدام |
| **التحديث الحي (Live Updates)** | Vanilla JavaScript (`fetch` + `setInterval` 5000ms) | استعلام دوري (**Polling**) كل 5 ثوانٍ في لوحتي العميل والمسؤول |
| **تعدد اللغات (Localization)** | ملفات ترجمة JSON وPHP (`ar` / `en`) | ترجمة كاملة للواجهات والرسائل مع دعم الاتجاهين **RTL / LTR** |
| **التحكم بالإصدارات (VCS)** | Git (فرع `main` مهيأ محلياً) | حفظ وتتبع التعديلات البرمجية |

---

## 3. المتطلبات الوظيفية المنفذة

### 3.1 المصادقة واستعادة كلمة المرور والملف الشخصي (`routes/auth.php` و`routes/web.php`)
- **تسجيل عميل جديد (`GET/POST /register`):** عبر `RegisteredUserController`، يتحقق من الاسم والبريد الإلكتروني الفريد وكلمة المرور المؤكدة، وينشئ حساباً بدور `customer`، ثم يسجل الدخول ويوجه العميل إلى `/menu`.
- **تسجيل الدخول والتوجيه حسب الدور (`GET/POST /login`):** عبر `AuthenticatedSessionController` و`LoginRequest` (مع **Rate Limiting** للحماية بعد 5 محاولات فاشلة):
  - إذا كان المستخدم `admin` يوجهه إلى `/admin/dashboard`.
  - إذا كان المستخدم `customer` يوجهه إلى `/dashboard`.
- **تسجيل الخروج (`POST /logout`):** يبطل الجلسة (**Session Invalidation**) ويجدد رمز **CSRF** مع الحفاظ على اللغة المختارة (`locale`) دون أن تعود للإنجليزية.
- **استعادة وإعادة تعيين كلمة المرور (`GET/POST /forgot-password` و`GET/POST /reset-password/{token}`):** عبر `PasswordResetLinkController` و`NewPasswordController` وجدول `password_reset_tokens`، وتُسجّل رسائل الاستعادة محلياً في `storage/logs/laravel.log` (`MAIL_MAILER=log`).
- **الملف الشخصي (`GET/PATCH /profile` و`PUT /profile/password`):** عبر `ProfileController` و`ProfileUpdateRequest` لتحديث الاسم والبريد الإلكتروني وتغيير كلمة المرور.

### 3.2 الحماية والصلاحيات (Security & Middleware — `bootstrap/app.php`)
- **`auth` Middleware:** يحمي مسارات `/menu` و`/orders` و`/dashboard` و`/dashboard/orders.json` و`/profile` وجميع مسارات `/admin/*`، ويحوّل الزوار غير المسجلين إلى `/login`.
- **`AdminMiddleware` (باسم `admin`):** يتحقق من `auth()->check() && auth()->user()->isAdmin()` (`role === 'admin'`)، ويمنع أي عميل من دخول لوحة المسؤول بإرجاع `403 Forbidden`.
- **حماية CSRF:** جميع نماذج **Blade** تحتوي على `@csrf`، وطلبات **AJAX `PATCH`** ترسل ترويسة `X-CSRF-TOKEN` من `<meta name="csrf-token">`.
- **عزل بيانات العملاء (Customer Data Isolation):** استعلامات `CustomerDashboardController` مقيدة بشرط `->where('user_id', auth()->id())` بحيث لا يمكن لأي عميل مشاهدة طلبات عميل آخر.

### 3.3 هيكل قاعدة البيانات والنماذج (Database Schema & Models)
1. **جدول `users` (`0001_01_01_000000_create_users_table.php` + `2026_12_27_000001_add_role_to_users_table.php`):**
   - الأعمدة: `id`, `name`, `email` (فريد), `role` (`string` افتراضياً `'customer'`), `email_verified_at`, `password` (مشفّر تلقائياً عبر `hashed` cast), `remember_token`, `timestamps`.
   - النموذج `App\Models\User`: دوال `orders()` (`hasMany`) و`isAdmin(): bool`.
2. **جدول `pizzas` (`2026_12_27_000002_create_pizzas_table.php` + `2026_12_27_000004_add_image_to_pizzas_table.php`):**
   - الأعمدة: `id`, `name`, `description`, `price` (`decimal(8,2)`), `image` (`string`, nullable), `timestamps`.
   - النموذج `App\Models\Pizza`: دالة `orders()` (`hasMany`).
3. **جدول `orders` (`2026_12_27_000003_create_orders_table.php`):**
   - الأعمدة: `id`, `user_id` (`foreignId` مرتبط بـ `users` مع `cascadeOnDelete`), `pizza_id` (`foreignId` مرتبط بـ `pizzas`), `quantity` (`unsignedInteger`), `status` (`string` افتراضياً `'pending'`), `timestamps`.
   - النموذج `App\Models\Order`: دوال `user()` (`belongsTo`) و`pizza()` (`belongsTo`) و`total(): float`.

### 3.4 قائمة البيتزا والبيانات التجريبية (`PizzaSeeder.php` و`DatabaseSeeder.php`)
- **الحسابات الجاهزة (Seeded Accounts):**
  - حساب المسؤول (**Admin**): `admin@pizza.com` / `admin123` (`role = 'admin'`)
  - حساب العميل التجريبي (**Customer**): `customer@pizza.com` / `password123` (`role = 'customer'`)
- **أصناف البيتزا المضافة (5 أصناف مع صورها داخل `public/images/pizzas/`):**

| # | الاسم بالإنجليزية | الاسم بالعربية | السعر (Rs.) | مسار الصورة |
| :---: | :--- | :--- | :---: | :--- |
| 1 | Margherita | مارجريتا | 1,200.00 | `public/images/pizzas/margherita.jpg` |
| 2 | Pepperoni | بيبروني | 1,500.00 | `public/images/pizzas/pepperoni.jpg` |
| 3 | Supreme Deluxe | سوبريم ديلوكس | 1,800.00 | `public/images/pizzas/supreme.jpg` |
| 4 | Pizza Time Special | بيتزا تايم الخاصة | 1,650.00 | `public/images/pizzas/pizza-time.jpg` |
| 5 | Family Pizza Trio | عرض العائلة الثلاثي | 3,200.00 | `public/images/pizzas/family-trio.jpg` |

### 3.5 تنفيذ الطلبات ولوحات التحكم
- **إرسال الطلب (`POST /orders`):** يستخدم `OrderController@store` فئة `StoreOrderRequest` للتحقق من `pizza_id` (`exists:pizzas,id`) والكمية `quantity` (`integer`, `min:1`, `max:10`)، ويحفظ الطلب بحالة `pending` ثم يعيد التوجيه إلى `/dashboard` مع رسالة نجاح (**Flash Message**).
- **لوحة العميل (`/dashboard` و`/dashboard/orders.json`):** تعرض طلبات العميل الحالي فقط، وتستعلم من نقطة **JSON** كل 5 ثوانٍ لتحديث الحالة من `pending` إلى `approved` تلقائياً مع حماية النصوص بـ `escapeHtml` ضد **XSS**.
- **لوحة المسؤول (`/admin/dashboard`، `/admin/dashboard/orders.json`، `PATCH /admin/orders/{order}/approve`):** تعرض 4 بطاقات إحصائيات (*Pending*، *Approved today*، *Total today*، *Revenue today*) وجدول كل الطلبات مع زر **Approve** للطلبات المعلقة.

### 3.6 دعم اللغتين العربية والإنجليزية (RTL / LTR)
- **مبدّل اللغة (`/lang/ar` و`/lang/en`):** يحفظ اللغة في الجلسة (`session('locale')`) وفي ملف تعريف ارتباط (**Cookie `locale`**) لمدة سنة بحيث تبقى اللغة ثابتة بعد تسجيل الدخول والخروج.
- **`SetLocale` Middleware:** مضاف إلى مجموعة `web` في `bootstrap/app.php` لقراءة اللغة من الجلسة أو الكوكي وتفعيلها تلقائياً.
- **الاتجاه والتنسيق (`app-layout.blade.php`):** يضبط `<html lang="..." dir="rtl|ltr">`، ويحمّل **Bootstrap `5.3.3` RTL** وخط **Cairo** عند اختيار العربية، و**Bootstrap `5.3.3` LTR** عند اختيار الإنجليزية.
- **شمولية الترجمة:** تشمل القوائم، الأزرار، حالات الطلبات، أسماء وأوصاف البيتزا (`lang/en.json`، `lang/ar.json`)، رسائل التحقق (`lang/ar/validation.php`)، وبيانات التحديث الحي (**JSON Feeds**).

---

## 4. خريطة ملفات المشروع (Project Structure)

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

## 5. خطوات التشغيل المحلي (في VS Code / Terminal)

1. شغّل خدمة **MySQL** من لوحة تحكم **XAMPP Control Panel** (`MySQL` -> `Start`).
2. افتح مجلد المشروع في **VS Code**: `C:\xampp\htdocs\pizza-app`.
3. لتشغيل التهجيرات والبيانات التجريبية (تم تنفيذها بالفعل، ويمكن إعادتها عند الحاجة):
   ```powershell
   php artisan migrate --seed
   ```
4. شغّل خادم التطوير المحلي (**Laravel Dev Server**):
   ```powershell
   php artisan serve
   ```
5. افتح الروابط التالية في المتصفح:
   - الصفحة الرئيسية (**Home**): `http://127.0.0.1:8000/`
   - تسجيل الدخول (**Login**): `http://127.0.0.1:8000/login`
   - إنشاء حساب (**Register**): `http://127.0.0.1:8000/register`
   - استعادة كلمة المرور (**Forgot Password**): `http://127.0.0.1:8000/forgot-password`
   - قائمة البيتزا (**Menu**): `http://127.0.0.1:8000/menu`
   - لوحة العميل (**Customer Dashboard**): `http://127.0.0.1:8000/dashboard`
   - لوحة المسؤول (**Admin Dashboard**): `http://127.0.0.1:8000/admin/dashboard`
   - الملف الشخصي (**Profile**): `http://127.0.0.1:8000/profile`

---

## 6. تقرير الاختبار والتحقق (Testing & Verification Report)

### 6.1 الاختبار الفعلي الشامل عبر HTTP أمام الخادم الحي
تم اختبار النظام بالكامل أمام خادم `php artisan serve` (`http://127.0.0.1:8000`) وقاعدة بيانات **MySQL (`pizza_app`)**، ونجحت جميع النقاط التالية:
- **حماية المسارات للزوار (Guest Guards):** تحويل أي زائر غير مسجل يحاول فتح `/menu` أو `/dashboard` أو `/admin/dashboard` أو `/profile` إلى `/login` (`302`).
- **التسجيل وإرسال الطلبات:** تسجيل **العميل A** (`POST /register`)، التوجيه إلى `/menu`، وإرسال طلب (`pending`) وظهوره في `/dashboard/orders.json`.
- **عزل بيانات العملاء (Customer Isolation):** تسجيل دخول **العميل B** والتحقق من `/dashboard/orders.json` والتأكد أنه **لا يستطيع رؤية طلب العميل A**.
- **صلاحيات المسؤول (Admin Guard):** منع **العميل B** من فتح `/admin/dashboard` بإرجاع `403 Forbidden`.
- **التحقق من المدخلات (Form Request Validation):** رفض الكميات غير الصالحة (`quantity=0` و`quantity=999`).
- **دورة استعادة كلمة المرور:** إرسال نموذج `POST /forgot-password`، استخراج رابط إعادة التعيين من `storage/logs/laravel.log`، تعيين كلمة مرور جديدة عبر `POST /reset-password`، ثم تسجيل الدخول بنجاح بالكلمة الجديدة.
- **موافقة المسؤول والتحديث التلقائي:** دخول المسؤول (`admin@pizza.com`)، التوجيه إلى `/admin/dashboard`، الموافقة على الطلب عبر `PATCH /admin/orders/{id}/approve`، وتحقق العميل من تحول الحالة إلى `approved` في `/dashboard/orders.json`.
- **ثبات اللغة العربية والإنجليزية:** التبديل إلى `/lang/ar` (`dir="rtl"` و`bootstrap.rtl.min.css`)، التحقق من ظهور جميع الأصناف الخمسة وحالات الطلبات بالعربية، وبقاء اللغة العربية ثابتة بعد `POST /logout` وإعادة تسجيل الدخول.
- **صور البيتزا:** التحقق من رجوع `HTTP 200` لجميع الصور الخمس من `/images/pizzas/*.jpg`.

### 6.2 ملفات الاختبارات الآلية (`tests/Feature/`)
تمت كتابة اختبارات **PHPUnit Feature Tests** داخل:
- `tests/Feature/PizzaOrderingTest.php`
- `tests/Feature/AuthAndPasswordResetTest.php`

لتشغيلها بعد تثبيت حزم التطوير (`composer install` عند توفر الإنترنت):
```powershell
php artisan test
```

---

## 7. ملاحظات البيئة والخطوات الاختيارية المتبقية

1. **إصدار Laravel `12.78` بدلاً من Laravel `13`:** الجهاز يعمل بإصدار **PHP `8.2.12`** بينما يتطلب Laravel 13 إصدار PHP `8.3+`، لذا تم تثبيت **Laravel `12.78`** المتوافق مع PHP 8.2 بنفس البنية الهيكلية.
2. **مسار المشروع:** تم إنشاء المشروع في `C:\xampp\htdocs\pizza-app` لأن قيود الحماية على مجلد `Documents` منعت أداتي `php` و`composer` من الكتابة داخله.
3. **قيود الاتصال أثناء تثبيت الحزم الإضافية:** بسبب عدم توفر اتصال خارجي مع **Packagist / npm** (`curl error 7`) أثناء خطوات التثبيت اللاحقة، تعذّر تنزيل `laravel/breeze --dev` و`phpunit/phpunit` وبناء `npm run build` (**Tailwind / Vite**)، ولذلك تم تنفيذ نفس بنية **Breeze** (المتحكمات، `LoginRequest`، استعادة كلمة المرور، والملف الشخصي) مع **Bootstrap 5 CDN (LTR/RTL)** مباشرةً وتم اختبارها فعلياً.
4. **الرفع على GitHub:** مستودع **Git** مهيأ محلياً على فرع `main`. للرفع إلى **GitHub** عند توفر الاتصال:
   ```powershell
   git remote add origin https://github.com/YOUR_USERNAME/pizza-laravel.git
   git push -u origin main
   ```
5. **تطويرات مستقبلية اختيارية (خارج النطاق الأساسي):** إدارة البيتزا (**CRUD**) من لوحة المسؤول، رفع صور البيتزا من الواجهة، سلة مشتريات (**Cart**)، إلغاء الطلبات، إشعارات البريد، البحث والترقيم (**Pagination**)، البث اللحظي عبر **Laravel Reverb**، التقارير البيانية، والدفع عبر **Stripe**.
