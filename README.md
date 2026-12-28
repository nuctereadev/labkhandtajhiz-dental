# لبخندتجهیز (Labkhand Tajhiz) — فروشگاه اینترنتی تجهیزات و مواد دندانپزشکی

فروشگاه اینترنتی کامل و داینامیک (راست‌به‌چپ فارسی) برای تجهیزات و مواد دندانپزشکی، ساخته‌شده با **Laravel 13** و **SQLite**، همراه با سبد خرید، ثبت سفارش، پیگیری سفارش، مجله و پنل مدیریت اختصاصی. صفحه‌ی اصلی دقیقاً بر اساس قالب HTML اولیه طراحی شده اما تمام بخش‌های آن از دیتابیس خوانده می‌شوند.

## امکانات

### فروشگاه
- **صفحه اصلی داینامیک**: نوار تخفیف، دایره‌های دسته‌بندی، اسلایدر هیرو، پیشنهاد امروز با شمارش معکوس، خرید عمده‌ی پلکانی، دسته‌بندی‌ها، پیشنهاد شگفت‌انگیز، تازه‌رسیده‌ها با تب‌های امروز/هفته/ماه، بنرهای کالکشن، پرفروش‌های هر بخش با تب دسته‌ها، بنر ایمپلنت، برندها، بخش‌های تخصصی، وبلاگ با فیلتر دسته و باکس مشاوره
- **صفحات داخلی**: دسته‌بندی (`/category/{id}`)، برند (`/brand/{id}`)، جزئیات محصول (`/product/{id}`) با محصولات مرتبط، جست‌وجو (`/search`) و صفحه‌ی مطلب مجله (`/magazine/{id}`)
- **سبد خرید و ثبت سفارش**: سبد خرید مبتنی بر Session (`App\Support\Cart`)، تغییر تعداد، حذف، محاسبه‌ی ارسال و ارسال رایگان، ثبت سفارش در دیتابیس، صفحه‌ی موفقیت سفارش
- **پیگیری سفارش** (`/track`) با شماره سفارش و شماره تماس (پشتیبانی از ارقام فارسی)
- **افزودن به سبد بدون رفرش** با `fetch` و به‌روزرسانی لحظه‌ای شمارنده‌ی سبد، علاقه‌مندی‌ها، اسلایدر هیرو، تب‌ها و اسلایدرهای موبایل

### پنل مدیریت (`/admin/login`)
- داشبورد با آمار سفارش‌ها، فروش، محصولات و هشدار موجودی کم
- مدیریت کامل محتوا با CRUD برای: محصولات، دسته‌بندی‌ها، دایره‌های دسته‌بندی، بنرها، برندها، بخش‌های تخصصی، مطالب مجله و اسلایدهای هیرو
- مدیریت سفارش‌ها با فیلتر وضعیت، تغییر وضعیت و حذف
- تنظیمات سایت در گروه‌های اطلاعات فروشگاه، متن‌های صفحه اصلی، مشاوره و فروش/ارسال
- آپلود عکس برای محصولات، دسته‌بندی‌ها، بنرها، اسلایدها، دایره‌ها و مطالب (در Vercel به‌صورت موقت در `/tmp/uploads`)
- تبدیل خودکار ارقام فارسی/عربی در قیمت‌ها و شماره تماس‌ها (`en_num`)

## اجرای محلی

پیش‌نیاز: PHP 8.3+، Composer، SQLite (افزونه‌ی `pdo_sqlite`).

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed --force
php artisan serve --host=127.0.0.1 --port=8083
```

سپس `http://127.0.0.1:8083` را باز کنید.

### اطلاعات ورود پنل مدیریت (محلی)
- آدرس: `http://127.0.0.1:8083/admin/login`
- ایمیل: `admin@labkhandtajhiz.ir`
- رمز عبور: `Labkhand@1405Demo` (در فایل `.env` محلی به‌صورت `ADMIN_PASSWORD` ذخیره شده است)

> حساب ادمین فقط زمانی ساخته می‌شود که `ADMIN_PASSWORD` تنظیم شده و یک رمز قوی (حداقل ۱۲ کاراکتر و غیر از رمزهای رایج) باشد. در محیط واقعی حتماً رمز را عوض کنید.

## تست‌ها

```bash
php artisan test
```

تست‌ها شامل بارگذاری صفحه اصلی، صفحات داخلی، جست‌وجو، سبد خرید، ثبت سفارش، پیگیری سفارش، مجله، ورود و عملیات ادمین، رد کردن رمز ضعیف ادمین و ساخت دیتابیس موقت Vercel و آپلود موقت است.

## اجرای دمو روی Vercel (SQLite موقت روی `/tmp`)

پروژه برای اجرای دمو روی Vercel با ران‌تایم PHP آماده است:

- `vercel.json` با `"framework": null`، `buildCommand` و `installCommand` خالی و تابع `api/index.php` روی ران‌تایم `vercel-php@0.9.0`
- `api/index.php` و `App\Support\VercelRuntime`: سرو فایل‌های استاتیک `public/` با MIME درست، مسدود کردن فایل‌های PHP و مخفی، انتقال کش/ویوها/لاگ به `/tmp`، نشست `cookie` و کش `file`
- `App\Support\VercelDemoDatabase` و میدل‌ور `EnsureDemoDatabaseReady`: ساخت یک‌باره‌ی `/tmp/database.sqlite` با قفل `flock`، اجرای Migration و Seed به‌صورت idempotent (بدون تکرار در هر درخواست)
- آپلود تصاویر در Vercel فقط در حافظه‌ی موقت `/tmp/uploads` ذخیره می‌شود و دائمی نیست
- `bootstrap/app.php`: پروکسی‌های ورسل و ریدایرکت مهمان به `admin.login`؛ `AppServiceProvider`: اجبار `https` پشت پروکسی

### تنظیمات داشبورد Vercel
در **Project Settings → Build and Development Settings**:
- **Framework Preset:** `Other`
- **Root Directory:** `./`
- **Build Command:** Override روشن و خالی
- **Install Command:** Override روشن و خالی
- **Output Directory:** Override روشن و خالی
- **Node.js Version:** `22.x`

### Environment Variables موردنیاز
- `APP_NAME` = `لبخندتجهیز`
- `APP_ENV` = `production`
- `APP_DEBUG` = `false`
- `APP_LOCALE` = `fa`
- `APP_URL` = آدرس پروژه در Vercel (مثل `https://your-project.vercel.app`)
- `APP_KEY` = خروجی `php artisan key:generate --show`
- `ADMIN_EMAIL` = `admin@labkhandtajhiz.ir` (یا ایمیل دلخواه)
- `ADMIN_PASSWORD` = یک رمز قوی دلخواه (حداقل ۱۲ کاراکتر)

ورود به پنل مدیریت دمو: مسیر `/admin/login` با همان `ADMIN_EMAIL` و `ADMIN_PASSWORD` تنظیم‌شده در Vercel. داده‌های ذخیره‌شده در حالت دمو موقت هستند و با ری‌دیپلوی یا خاموش شدن کانتینر به حالت اولیه‌ی Seed برمی‌گردند.

## ساختار مهم پروژه

- `app/Models`: `Setting`, `HeroSlide`, `Story`, `Category`, `Brand`, `Product`, `Banner`, `Specialty`, `Article`, `Order`, `OrderItem`
- `app/Support`: `Cart` (سبد خرید و محاسبه‌ی ارسال)، `helpers.php` (`setting`, `en_num`, `fa_num`, `toman`), `VercelRuntime`, `VercelDemoDatabase`
- `app/Http/Controllers`: `ShopController`, `CartController`, `CheckoutController`, `TrackController` و کنترلرهای `Admin`
- `config/admin.php`: تعریف منابع مدیریت محتوا و گروه‌های تنظیمات
- `database/seeders/SiteContentSeeder.php`: ۲۹ محصول، ۷ دسته‌بندی، ۱۲ برند، ۱۱ دایره، ۴ اسلاید، ۳ بنر، ۳ بخش تخصصی، ۵ مطلب مجله و تنظیمات اولیه
- `resources/views`: `home.blade.php`، بخش‌های صفحه اصلی در `partials/sections`، صفحات داخلی در `pages` و پنل مدیریت در `admin`
- `public/css/site.css`: استایل اصلی قالب؛ `public/css/shop.css`: استایل صفحات داخلی؛ `public/js/site.js`: تعامل‌های سایت

---

## پیش‌نمایش تصاویر (Screenshots)

<p align="center">
  <img src="screenshots/00-labkhand-tajhiz-responsive-mockup.webp" alt="Responsive Mockup" width="900"><br>
  <sub>نمای کلی ریسپانسیو</sub>
</p>

### نسخه دسکتاپ (Desktop)

<table>
  <tr>
    <td align="center">
      <img src="screenshots/01-labkhandtajhiz-desktop-light-homepage-hero.webp" alt="Homepage Hero" width="420"><br>
      <sub>صفحه اصلی و هیرو</sub>
    </td>
    <td align="center">
      <img src="screenshots/02-labkhandtajhiz-desktop-light-categories-amazing-offers.webp" alt="Categories and Amazing Offers" width="420"><br>
      <sub>دسته‌بندی‌ها و پیشنهاد شگفت‌انگیز</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/03-labkhandtajhiz-desktop-light-best-sellers-brands.webp" alt="Best Sellers and Brands" width="420"><br>
      <sub>پرفروش‌ها و برندها</sub>
    </td>
    <td align="center">
      <img src="screenshots/04-labkhandtajhiz-desktop-light-specialty-dental-magazine.webp" alt="Specialty Sections and Magazine" width="420"><br>
      <sub>بخش‌های تخصصی و مجله</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/05-labkhandtajhiz-desktop-light-category-consumables-listing.webp" alt="Category Listing" width="420"><br>
      <sub>صفحه دسته‌بندی</sub>
    </td>
    <td align="center">
      <img src="screenshots/06-labkhandtajhiz-desktop-light-product-detail.webp" alt="Product Detail" width="420"><br>
      <sub>جزئیات محصول</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/07-labkhandtajhiz-desktop-light-magazine-article.webp" alt="Magazine Article" width="420"><br>
      <sub>مطلب مجله</sub>
    </td>
    <td align="center">
      <img src="screenshots/08-labkhandtajhiz-desktop-light-shopping-cart.webp" alt="Shopping Cart" width="420"><br>
      <sub>سبد خرید</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/09-labkhandtajhiz-desktop-light-checkout-form.webp" alt="Checkout Form" width="420"><br>
      <sub>فرم ثبت سفارش</sub>
    </td>
    <td align="center">
      <img src="screenshots/10-labkhandtajhiz-desktop-light-order-confirmation.webp" alt="Order Confirmation" width="420"><br>
      <sub>تایید نهایی سفارش</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/11-labkhandtajhiz-desktop-light-order-tracking.webp" alt="Order Tracking" width="420"><br>
      <sub>پیگیری سفارش</sub>
    </td>
    <td align="center">
      <img src="screenshots/12-labkhandtajhiz-desktop-light-admin-login.webp" alt="Admin Login" width="420"><br>
      <sub>ورود به پنل مدیریت</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/13-labkhandtajhiz-desktop-light-admin-dashboard.webp" alt="Admin Dashboard" width="420"><br>
      <sub>داشبورد مدیریت</sub>
    </td>
    <td align="center">
      <img src="screenshots/14-labkhandtajhiz-desktop-light-admin-orders-management.webp" alt="Admin Orders Management" width="420"><br>
      <sub>مدیریت سفارش‌ها</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/15-labkhandtajhiz-desktop-light-admin-order-detail.webp" alt="Admin Order Detail" width="420"><br>
      <sub>جزئیات سفارش در ادمین</sub>
    </td>
  </tr>
</table>

### نسخه موبایل (Mobile)

<table>
  <tr>
    <td align="center">
      <img src="screenshots/16-labkhandtajhiz-mobile-light-homepage-hero.webp" alt="Mobile Light Homepage Hero" width="240"><br>
      <sub>light homepage hero</sub>
    </td>
    <td align="center">
      <img src="screenshots/17-labkhandtajhiz-mobile-light-amazing-offers.webp" alt="Mobile Light Amazing Offers" width="240"><br>
      <sub>light amazing offers</sub>
    </td>
    <td align="center">
      <img src="screenshots/18-labkhandtajhiz-mobile-light-new-arrivals-collection.webp" alt="Mobile Light New Arrivals Collection" width="240"><br>
      <sub>light new arrivals collection</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/19-labkhandtajhiz-mobile-light-specialty-sections.webp" alt="Mobile Light Specialty Sections" width="240"><br>
      <sub>light specialty sections</sub>
    </td>
    <td align="center">
      <img src="screenshots/20-labkhandtajhiz-mobile-light-dental-magazine-consult.webp" alt="Mobile Light Dental Magazine Consult" width="240"><br>
      <sub>light dental magazine consult</sub>
    </td>
    <td align="center">
      <img src="screenshots/21-labkhandtajhiz-mobile-light-category-consumables-listing.webp" alt="Mobile Light Category Consumables Listing" width="240"><br>
      <sub>light category consumables listing</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/22-labkhandtajhiz-mobile-light-search-results.webp" alt="Mobile Light Search Results" width="240"><br>
      <sub>light search results</sub>
    </td>
    <td align="center">
      <img src="screenshots/23-labkhandtajhiz-mobile-light-product-detail.webp" alt="Mobile Light Product Detail" width="240"><br>
      <sub>light product detail</sub>
    </td>
    <td align="center">
      <img src="screenshots/24-labkhandtajhiz-mobile-light-magazine-article.webp" alt="Mobile Light Magazine Article" width="240"><br>
      <sub>light magazine article</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/25-labkhandtajhiz-mobile-light-shopping-cart.webp" alt="Mobile Light Shopping Cart" width="240"><br>
      <sub>light shopping cart</sub>
    </td>
    <td align="center">
      <img src="screenshots/26-labkhandtajhiz-mobile-light-checkout-form.webp" alt="Mobile Light Checkout Form" width="240"><br>
      <sub>light checkout form</sub>
    </td>
    <td align="center">
      <img src="screenshots/27-labkhandtajhiz-mobile-light-order-tracking.webp" alt="Mobile Light Order Tracking" width="240"><br>
      <sub>light order tracking</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/28-labkhandtajhiz-mobile-light-admin-dashboard.webp" alt="Mobile Light Admin Dashboard" width="240"><br>
      <sub>light admin dashboard</sub>
    </td>
    <td align="center">
      <img src="screenshots/29-labkhandtajhiz-mobile-light-admin-orders-management.webp" alt="Mobile Light Admin Orders Management" width="240"><br>
      <sub>light admin orders management</sub>
    </td>
    <td align="center">
      <img src="screenshots/30-labkhandtajhiz-mobile-light-admin-products-management.webp" alt="Mobile Light Admin Products Management" width="240"><br>
      <sub>light admin products management</sub>
    </td>
  </tr>
</table>
