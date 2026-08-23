# 🛍️ Shoppino — Modular E-Commerce Platform

[English](#english) | [فارسی](#فارسی)

A large-scale, feature-rich e-commerce platform, built with Laravel 10. It combines a **modular architecture** (`nwidart/laravel-modules`), full-text search via **Meilisearch/Algolia**, real payment gateway integration, dynamic per-category product filtering, and a nested category system — the most extensive and production-oriented codebase in this set.

یک پلتفرم فروشگاهی بزرگ‌مقیاس و پرقابلیت، ساخته‌شده با لاراول ۱۰. این پروژه یک **معماری ماژولار** (`nwidart/laravel-modules`)، جستجوی متنی کامل با **Meilisearch/Algolia**، اتصال واقعی به درگاه پرداخت، فیلترینگ پویای محصولات بر اساس هر دسته‌بندی، و یک سیستم دسته‌بندی تودرتو را در خود جای داده — بالغ‌ترین و پروداکشن‌محورترین کدبیس در این مجموعه.

---

## English

### Overview
This is a full-blown multi-category marketplace: products with colors, attributes, brands, reviews, Q&A, and inventory tracking; a cart, checkout, and multiple payment gateways; admin product/user management; and a modular Cart/Discount subsystem that's decoupled from the core app.

### ✨ Key Strengths

#### 🧩 True Modular Architecture
- The **Cart** and **Discount** domains are built as fully self-contained Laravel modules (via `nwidart/laravel-modules`), each with its own routes, controllers, views, service provider, migrations, and even its own `composer.json`/`package.json` — genuinely pluggable units rather than folders bolted onto the main app.
- The `Cart` module exposes its functionality through a **custom Facade** (`Modules\Cart\Facade\Cart`) backed by a `CartService`, so the rest of the app interacts with the cart through a clean static-style API (`Cart::all()`, `Cart::totalAmount()`) without knowing its internal storage mechanism.

#### 🔍 Real Full-Text Search with Faceted Filtering
- Products are indexed via **Laravel Scout** with a **Meilisearch** backend (Algolia is also wired in as an available driver), searching across title, brand, and full category hierarchy (`toSearchableArray()` flattens `category->allParents()`).
- Search results are combined with **dynamic, database-driven filtering**: brand, color, price range, availability, and — most notably — filtering by *arbitrary category-specific attributes* (`attr-*` request keys mapped to `attributeValues` relations), which is exactly how a real marketplace lets you filter laptops by RAM and shoes by size using the same underlying engine.
- A dedicated Artisan command (`meilisearch:update-filterable`) manages which attributes Meilisearch treats as filterable, directly from the CLI.

#### 🌲 Recursive Category Tree
- `Category::allChildren()` and `Category::allParents()` recursively walk the self-referencing category tree (via `parent`), giving both "every descendant category" (for showing all products under Electronics, including Phones → Smartphones) and "the full breadcrumb path" — implemented cleanly with recursion rather than a fixed-depth join.

#### 💳 Multi-Gateway Payment with Real Cleanup Logic
- Integrates the **Shetabit Multipay** package to abstract over multiple Iranian payment gateways (Saman is wired up; Zarrinpal has a dedicated code path awaiting activation), plus a **cash-on-delivery** flow — all funneled through the same `PaymentController`.
- Payment failure is handled correctly, not just happily: on a failed/invalid payment, inventory is restored, the discount usage counter is decremented, and the cart is preserved — undoing exactly the side effects that a successful payment would have committed.
- A scheduled command (`orders:cancel-unpaid`) automatically cancels orders left unpaid for over an hour, reversing inventory and discount usage — preventing stock from being silently locked up by abandoned checkouts.

#### 🔐 Practical Auth & Middleware Touches
- **Google OAuth** login via Socialite sits alongside standard Breeze authentication.
- Purpose-built middleware for real e-commerce flow control: `RedirectIfAddressNotChoose` (can't reach checkout without a shipping address) and `RedirectIfEmptyCart` (can't reach checkout with nothing to buy) — encoding checkout-flow business rules as middleware instead of scattering guard clauses across controllers.

#### 🌐 Genuine Localization, Not Just Translated Strings
- Custom helpers (`engToPersian`, `persianToEng`) convert digits between Latin and Persian numerals — a detail that matters for a Persian-market storefront and is easy to overlook.
- Prices are abbreviated into Persian units (هزار / میلیون) rather than just formatted with commas, and dates run through the **Jalali (Persian) calendar** via `morilog/jalali`.

### 🛠️ Tech Stack
- **Backend:** PHP 8.1, Laravel 10, `nwidart/laravel-modules`
- **Search:** Laravel Scout, Meilisearch, Algolia
- **Payments:** Shetabit Multipay (Saman gateway wired, Zarrinpal scaffolded), cash on delivery
- **Auth:** Laravel Breeze, Socialite (Google)
- **Media:** `intervention/image`, `alexusmai/laravel-file-manager`
- **Localization:** `morilog/jalali` (Jalali calendar), custom Persian-digit helpers
- **Frontend:** Vite, Blade, SweetAlert

### 🚀 Getting Started
```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

php artisan migrate --seed
php artisan module:migrate

npm run dev
php artisan serve
```

Make sure a **Meilisearch** (or Algolia) instance is configured in `.env`, then index existing products:
```bash
php artisan scout:import "App\Models\Product"
```

---

## فارسی

### معرفی
این پروژه یک بازارچه‌ی فروشگاهی چنددسته‌ای کامل است: محصولاتی با رنگ، ویژگی (Attribute)، برند، نظرات، پرسش‌وپاسخ و مدیریت موجودی؛ سبد خرید، تسویه‌حساب و چند درگاه پرداخت؛ مدیریت محصول/کاربر در پنل ادمین؛ و یک زیرسیستم ماژولار سبدخرید/تخفیف که کاملاً از هسته‌ی اصلی برنامه جدا شده.

### ✨ نقاط قوت اصلی

#### 🧩 معماری ماژولار واقعی
- دامنه‌های **Cart** و **Discount** به‌صورت ماژول‌های کاملاً مستقل لاراول (با `nwidart/laravel-modules`) ساخته شده‌اند، هرکدام با روت، کنترلر، ویو، Service Provider، مایگریشن، و حتی `composer.json`/`package.json` اختصاصی خودشون — واحدهایی واقعاً قابل‌جداسازی و نه فقط پوشه‌هایی چسبیده به برنامه‌ی اصلی.
- ماژول `Cart` قابلیت‌های خودش را از طریق یک **Facade اختصاصی** (`Modules\Cart\Facade\Cart`) که پشتش یک `CartService` قرار دارد در معرض دید می‌گذارد، بنابراین بقیه‌ی برنامه با سبد خرید از طریق یک API تمیز و استاتیک (`Cart::all()`, `Cart::totalAmount()`) تعامل می‌کند بدون اینکه از مکانیزم ذخیره‌سازی داخلی آن باخبر باشد.

#### 🔍 جستجوی متنی کامل واقعی با فیلترینگ چندوجهی
- محصولات با **Laravel Scout** و بک‌اند **Meilisearch** ایندکس می‌شوند (Algolia هم به‌عنوان یک درایور در دسترس، تعبیه شده)، و جستجو در عنوان، برند و کل سلسله‌مراتب دسته‌بندی انجام می‌شود (`toSearchableArray()` خروجی `category->allParents()` را مسطح می‌کند).
- نتایج جستجو با **فیلترینگ پویا و مبتنی بر دیتابیس** ترکیب می‌شوند: برند، رنگ، بازه‌ی قیمت، موجودی، و مهم‌تر از همه — فیلتر بر اساس *ویژگی‌های اختصاصی هر دسته‌بندی* (کلیدهای درخواست با پیشوند `attr-` که به رابطه‌ی `attributeValues` نگاشت می‌شوند) — دقیقاً همان روشی که یک فروشگاه واقعی مثل دیجی‌کالا به شما اجازه می‌دهد لپ‌تاپ‌ها را بر اساس رم و کفش‌ها را بر اساس سایز، با یک موتور یکسان فیلتر کنید.
- یک دستور اختصاصی Artisan (`meilisearch:update-filterable`) مدیریت می‌کند که Meilisearch کدام ویژگی‌ها را قابل‌فیلتر بداند، مستقیماً از خط فرمان.

#### 🌲 درخت دسته‌بندی بازگشتی
- `Category::allChildren()` و `Category::allParents()` به‌صورت بازگشتی درخت خودارجاع دسته‌بندی (از طریق `parent`) را پیمایش می‌کنند و هم «تمام زیردسته‌ها» را می‌دهند (برای نمایش تمام محصولات زیر «الکترونیک» شامل موبایل ← اسمارت‌فون) و هم «مسیر کامل breadcrumb» را — با پیاده‌سازی تمیز و بازگشتی، نه یک join با عمق ثابت.

#### 💳 پرداخت چنددرگاهی با منطق پاک‌سازی واقعی
- بسته‌ی **Shetabit Multipay** برای انتزاع چند درگاه پرداخت ایرانی یکپارچه شده (سامان فعال است؛ زرین‌پال یک مسیر کد اختصاصی و آماده برای فعال‌سازی دارد)، به‌علاوه یک جریان **پرداخت در محل (نقدی)** — همه از طریق یک `PaymentController` مشترک مدیریت می‌شوند.
- شکست پرداخت به‌درستی مدیریت می‌شود، نه فقط مسیر موفق: در صورت پرداخت ناموفق/نامعتبر، موجودی بازگردانده می‌شود، شمارنده‌ی استفاده از تخفیف کاهش می‌یابد، و سبد خرید حفظ می‌شود — یعنی دقیقاً همان اثرات جانبی که یک پرداخت موفق ثبت می‌کرد، برگردانده می‌شوند.
- یک دستور زمان‌بندی‌شده (`orders:cancel-unpaid`) سفارش‌هایی که بیش از یک ساعت پرداخت‌نشده مانده‌اند را به‌طور خودکار لغو می‌کند و موجودی و استفاده از تخفیف را برمی‌گرداند — و از قفل‌شدن خاموش موجودی به‌خاطر سفارش‌های رهاشده جلوگیری می‌کند.

#### 🔐 نکات کاربردی احراز هویت و Middleware
- ورود با **گوگل (OAuth)** از طریق Socialite در کنار احراز هویت استاندارد Breeze قرار گرفته.
- Middlewareهای هدفمند برای کنترل جریان واقعی فروشگاهی: `RedirectIfAddressNotChoose` (بدون انتخاب آدرس نمی‌توان به تسویه‌حساب رسید) و `RedirectIfEmptyCart` (بدون هیچ‌چیزی در سبد خرید نمی‌توان به تسویه‌حساب رسید) — کدنویسی قوانین کسب‌وکار جریان تسویه‌حساب به‌شکل Middleware، به‌جای پخش‌شدن شرط‌های محافظتی در چند کنترلر.

#### 🌐 بومی‌سازی واقعی، نه فقط ترجمه‌ی رشته‌ها
- هلپرهای اختصاصی (`engToPersian`, `persianToEng`) ارقام را بین لاتین و فارسی تبدیل می‌کنند — جزئیاتی که برای یک فروشگاه در بازار ایران مهم است و به‌راحتی نادیده گرفته می‌شود.
- قیمت‌ها به واحدهای فارسی (هزار / میلیون) خلاصه می‌شوند، نه فقط با کاما فرمت‌بندی، و تاریخ‌ها از طریق **تقویم جلالی** با `morilog/jalali` مدیریت می‌شوند.

### 🛠️ تکنولوژی‌های استفاده‌شده
- **بک‌اند:** PHP 8.1، Laravel 10، `nwidart/laravel-modules`
- **جستجو:** Laravel Scout، Meilisearch، Algolia
- **پرداخت:** Shetabit Multipay (درگاه سامان فعال، زرین‌پال آماده‌سازی‌شده)، پرداخت در محل
- **احراز هویت:** Laravel Breeze، Socialite (گوگل)
- **رسانه:** `intervention/image`، `alexusmai/laravel-file-manager`
- **بومی‌سازی:** `morilog/jalali` (تقویم جلالی)، هلپرهای اختصاصی ارقام فارسی
- **فرانت‌اند:** Vite، Blade، SweetAlert

### 🚀 راه‌اندازی پروژه
```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

php artisan migrate --seed
php artisan module:migrate

npm run dev
php artisan serve
```

مطمئن شوید یک نمونه از **Meilisearch** (یا Algolia) در فایل `.env` پیکربندی شده، سپس محصولات موجود را ایندکس کنید:
```bash
php artisan scout:import "App\Models\Product"
```

---

## 📄 License
This project is open-sourced software.
این پروژه به‌صورت متن‌باز منتشر شده است.
