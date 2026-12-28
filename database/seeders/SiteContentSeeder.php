<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Specialty;
use App\Models\Story;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();

        if (Category::query()->exists() || Product::query()->exists()) {
            return;
        }

        $categories = [];
        foreach ($this->categories() as $i => $row) {
            $categories[$row['key']] = Category::create([
                'name' => $row['name'],
                'items_label' => $row['items_label'],
                'image' => $row['image'],
                'is_best' => $row['is_best'],
                'sort_order' => $i,
            ]);
        }

        $brands = [];
        foreach ($this->brands() as $i => $row) {
            $brands[$row['name']] = Brand::create([
                'name' => $row['name'],
                'products_label' => $row['products_label'],
                'is_featured' => $row['is_featured'],
                'sort_order' => $i,
            ]);
        }

        $products = [];
        foreach ($this->products() as $i => $row) {
            $products[$row['key']] = Product::create([
                'category_id' => $categories[$row['cat']]->id,
                'brand_id' => $brands[$row['brand']]->id,
                'name' => $row['name'],
                'image' => $row['image'],
                'price' => $row['price'],
                'old_price' => $row['old'] ?? null,
                'discount' => $row['off'] ?? null,
                'sold_percent' => $row['sold'],
                'avail_label' => $row['avail'],
                'chips' => $row['chips'],
                'period' => $row['period'],
                'is_new' => true,
                'is_amazing' => ! empty($row['amazing']),
                'is_deal' => ! empty($row['deal']),
                'rating' => $row['rating'] ?? '۴٫۸',
                'votes' => $row['votes'] ?? 0,
                'stock' => $row['stock'] ?? 50,
                'description' => $row['description'],
                'sort_order' => $i,
            ]);
        }

        foreach ($this->stories() as $i => $row) {
            $link = $row['cat'] ?? null;
            Story::create([
                'title' => $row['title'],
                'image' => $row['image'],
                'link' => $link && isset($categories[$link]) ? route('category', $categories[$link]->id, false) : $row['link'],
                'sort_order' => $i,
            ]);
        }

        $slides = [
            ['＋ تازه‌های لبخندتجهیز', 'قالب‌گیری دقیق،<br>با کاوکس اوتلاین', 'خمیر قالب‌گیری بایت‌سایز اوتلاین برای پروتز و ریلاین؛ اصل، با تاریخ انقضای بلند و ارسال همان روز.', '۸۹۰٬۰۰۰ تومان', 'paste', 'hero.jpg'],
            ['＋ پیشنهاد ویژه‌ی مطب', 'ست کامل کاوکس،<br>آماده‌ی قالب‌گیری', 'ست کاوکس اوتلاین کاتالیست + بیس با تاریخ انقضای بلند؛ اصل، با ارسال همان روز.', '۱٬۳۲۰٬۰۰۰ تومان', 'kit', 'circle-analog.jpg'],
            ['＋ ضدعفونی مطب', 'سطحی پاک،<br>با سورفوسپت', 'محلول ضدعفونی سطوح ۴ لیتری، آماده‌ی مصرف و مناسب همه‌ی سطوح مطب.', '۷۳۵٬۰۰۰ تومان', 'disinfect', 'circle-disinfect.jpg'],
            ['＋ ابزار معاینه', 'معاینه‌ی دقیق،<br>از اولین لحظه', 'ست معاینه‌ی استیل آینه، سوند و پنس؛ قابل اتوکلاو و بدون زنگ‌زدگی.', '۴۶۰٬۰۰۰ تومان', 'tray', 'p-tray.jpg'],
        ];

        foreach ($slides as $i => [$tag, $title, $text, $price, $productKey, $image]) {
            HeroSlide::create([
                'tag' => $tag,
                'title' => $title,
                'text' => $text,
                'price_from' => $price,
                'button_label' => 'مشاهده و خرید ←',
                'link' => route('product', $products[$productKey]->id, false),
                'image' => $image,
                'sort_order' => $i,
            ]);
        }

        Banner::create([
            'location' => 'top', 'theme' => 'green', 'tag' => 'ابزار معاینه',
            'title' => 'معاینه‌ی دقیق،<br>از اولین لحظه',
            'text' => 'آینه‌ی شفاف و سوند سبک، قابل اتوکلاو و بدون زنگ‌زدگی.',
            'button_label' => 'مشاهده‌ی ابزارها ←', 'button_style' => 'dark',
            'link' => route('category', $categories['tools']->id, false), 'image' => 'banner-exam.jpg', 'sort_order' => 0,
        ]);

        Banner::create([
            'location' => 'top', 'theme' => 'orange', 'tag' => 'ست ابزار دندانپزشکی',
            'title' => 'همه‌ی ابزارها،<br>در یک دست',
            'text' => 'ست ۸ تکه‌ی استیل با کیف مخصوص؛ آماده‌ی استفاده در مطب.',
            'button_label' => 'مشاهده‌ی ست ←', 'button_style' => 'brown',
            'link' => route('category', $categories['tools']->id, false), 'image' => 'banner-kit.jpg', 'sort_order' => 1,
        ]);

        Banner::create([
            'location' => 'implant', 'tag' => 'ایمپلنت',
            'title' => 'ایمپلنت‌های اورجینال',
            'text' => 'همه‌ی برندها اصل، با برچسب اصالت کالا',
            'price_label' => '۲٬۶۰۰٬۰۰۰ تومان',
            'chips' => 'کره‌ای,آلمانی,سوئیسی',
            'button_label' => 'مشاهده بیشتر ←', 'button_style' => 'white',
            'link' => '/#brands', 'image' => 'banner-implant.jpg', 'sort_order' => 0,
        ]);

        $specialties = [
            ['اندودنتیکس', '۳۲۸ کالا', 'paste', ['disinfect', 'cotton', 'gloves']],
            ['پروتز و قالب‌گیری', '۴۱۷ کالا', 'kit', ['paste', 'gloves', 'cotton']],
            ['پیشگیری و بهداشت', '۲۶۴ کالا', 'disinfect', ['gloves', 'cotton', 'tray']],
        ];

        foreach ($specialties as $i => [$title, $count, $featured, $minis]) {
            Specialty::create([
                'title' => $title,
                'items_label' => $count,
                'featured_product_id' => $products[$featured]->id,
                'mini1_id' => $products[$minis[0]]->id,
                'mini2_id' => $products[$minis[1]]->id,
                'mini3_id' => $products[$minis[2]]->id,
                'sort_order' => $i,
            ]);
        }

        $articles = [
            ['راهنمای انتخاب ماده‌ی قالب‌گیری برای پروتز', 'زینگ‌اکساید، آلژینات یا سیلیکون؟ مقایسه‌ی کاربردی سه ماده‌ی پرمصرف قالب‌گیری در مطب.', 'آموزش', 'circle-molding.jpg', 'دکتر مریم رضایی', '۲۸ آبان', '۶ دقیقه خواندن'],
            ['مقایسه‌ی ۵ فایل روتاری پرکاربرد در درمان ریشه', 'انعطاف، مقاومت و قیمت؛ کدام فایل برای کانال‌های خمیده انتخاب بهتری است؟', 'بررسی محصول', 'blog-rotary.jpg', 'دکتر آرش کیانی', '۲۱ آبان', '۸ دقیقه خواندن'],
            ['چک‌لیست استریل ابزار؛ از پذیرش تا اتوکلاو', 'مراحل استاندارد استریل در یک نگاه؛ از شست‌وشو و بسته‌بندی تا ثبت چرخه‌ی اتوکلاو.', 'مطب‌داری', 'banner-exam.jpg', 'دکتر سینا مرادی', '۱۴ آبان', '۵ دقیقه خواندن'],
            ['آموزش مراقبت از دندان مصنوعی به بیمار', 'نکته‌های ساده‌ای که بیمار با خودش می‌برد و تماس‌های بعدی مطب را کمتر می‌کند.', 'آموزش بیمار', 'circle-care.jpg', 'دکتر مریم رضایی', '۷ آبان', '۴ دقیقه خواندن'],
            ['قبل و بعد از بلیچینگ؛ چه انتظاری داشته باشیم؟', 'رنگ واقعی نتیجه، حساسیت موقت و مراقبت‌های هفته‌ی اول بعد از بلیچینگ.', 'زیبایی', 'circle-beforeafter.jpg', 'دکتر نگار احمدی', '۳۰ مهر', '۵ دقیقه خواندن'],
        ];

        foreach ($articles as $i => [$title, $excerpt, $category, $image, $author, $date, $read]) {
            Article::create([
                'title' => $title,
                'excerpt' => $excerpt,
                'body' => $excerpt."\n\nانتخاب درست ماده و ابزار، هم کیفیت درمان را بالا می‌برد و هم هزینه‌ی مطب را کم می‌کند. در این مطلب تجربه‌ی دندانپزشکان و نکته‌های کاربردی برای انتخاب بهتر را مرور می‌کنیم.\n\nپیش از خرید، جنس، تاریخ انقضا و سازگاری کالا با تجهیزات مطب را بررسی کنید. همه‌ی کالاهای لبخندتجهیز اصل هستند و با ضمانت اصالت و پشتیبانی تخصصی ارسال می‌شوند.\n\nاگر برای انتخاب مطمئن نیستید، با کارشناسان لبخندتجهیز تماس بگیرید تا بر اساس نیاز مطب، گزینه‌ی مناسب را پیشنهاد دهند.",
                'category' => $category,
                'image' => $image,
                'author' => $author,
                'date_label' => $date,
                'read_label' => $read,
                'sort_order' => $i,
            ]);
        }
    }

    private function categories(): array
    {
        return [
            ['key' => 'consumables', 'name' => 'مواد مصرفی', 'items_label' => '۱٬۴۰۰ کالا', 'image' => 'circle-daily.jpg', 'is_best' => true],
            ['key' => 'tools', 'name' => 'ابزار دندانپزشکی', 'items_label' => '۹۶۴ کالا', 'image' => 'cat-tools.jpg', 'is_best' => true],
            ['key' => 'endo', 'name' => 'اندودنتیکس', 'items_label' => '۳۲۸ کالا', 'image' => 'cat-endodontics.jpg', 'is_best' => true],
            ['key' => 'equipment', 'name' => 'یونیت و تجهیزات', 'items_label' => '۴۱۲ کالا', 'image' => 'circle-equipment.jpg', 'is_best' => false],
            ['key' => 'sterile', 'name' => 'استریل و ضدعفونی', 'items_label' => '۳۱۹ کالا', 'image' => 'cat-sterile.jpg', 'is_best' => true],
            ['key' => 'imaging', 'name' => 'تصویربرداری', 'items_label' => '۱۲۶ کالا', 'image' => 'cat-imaging.jpg', 'is_best' => true],
            ['key' => 'ortho', 'name' => 'ارتودنسی', 'items_label' => '۲۸۷ کالا', 'image' => 'circle-ortho.jpg', 'is_best' => false],
        ];
    }

    private function brands(): array
    {
        return [
            ['name' => 'VDW', 'products_label' => '۶۷ محصول', 'is_featured' => false],
            ['name' => 'parkell', 'products_label' => '۱۴۴ محصول', 'is_featured' => true],
            ['name' => 'DSDENT', 'products_label' => '۹۸ محصول', 'is_featured' => false],
            ['name' => 'CONFIDENT', 'products_label' => '۸۱ محصول', 'is_featured' => false],
            ['name' => 'DENDIA', 'products_label' => '۱۲۷ محصول', 'is_featured' => false],
            ['name' => 'CAVEX', 'products_label' => '۸۵ محصول', 'is_featured' => false],
            ['name' => 'NEOMAX', 'products_label' => '۵۴ محصول', 'is_featured' => false],
            ['name' => 'KAVEH', 'products_label' => '۴۲ محصول', 'is_featured' => false],
            ['name' => 'SURFOSEPT', 'products_label' => '۳۸ محصول', 'is_featured' => false],
            ['name' => 'DENTAURUM', 'products_label' => '۱۱۰ محصول', 'is_featured' => false],
            ['name' => 'IVOCLAR', 'products_label' => '۹۳ محصول', 'is_featured' => false],
            ['name' => '3M ESPE', 'products_label' => '۷۶ محصول', 'is_featured' => false],
        ];
    }

    private function products(): array
    {
        $d = 'کالای اصل با ضمانت اصالت؛ مناسب استفاده‌ی روزانه در مطب و کلینیک دندانپزشکی.';

        return [
            ['key' => 'gloves', 'name' => 'دستکش لاتکس نئومکس بدون پودر، سایز M', 'cat' => 'consumables', 'brand' => 'NEOMAX', 'image' => 'p-gloves.jpg', 'price' => 273000, 'old' => 420000, 'off' => 35, 'sold' => 72, 'avail' => 'موجود در انبار تهران', 'chips' => 'سایز M,۱۰۰ عددی', 'period' => 'week', 'amazing' => true, 'deal' => true, 'votes' => 128, 'stock' => 72, 'description' => 'دستکش لاتکس بدون پودر نئومکس با کشسانی مناسب و حساسیت پایین؛ بسته‌ی ۱۰۰ عددی برای معاینه‌ی روزانه.'],
            ['key' => 'paste', 'name' => 'خمیر قالب‌گیری کاوکس اوتلاین ۱۴۰ گرم', 'cat' => 'endo', 'brand' => 'CAVEX', 'image' => 'p-paste.jpg', 'price' => 890000, 'old' => 1150000, 'off' => 23, 'sold' => 54, 'avail' => 'موجود در انبار تهران', 'chips' => '۱۴۰ گرم,بایت‌سایز اوتلاین', 'period' => 'today', 'amazing' => true, 'votes' => 96, 'stock' => 54, 'description' => 'خمیر قالب‌گیری بایت‌سایز اوتلاین کاوکس برای پروتز و ریلاین؛ دقت بالا، تاریخ انقضای بلند و ارسال همان روز.'],
            ['key' => 'disinfect', 'name' => 'محلول ضدعفونی سطوح سورفوسپت ۴ لیتری', 'cat' => 'sterile', 'brand' => 'SURFOSEPT', 'image' => 'circle-disinfect.jpg', 'price' => 735000, 'old' => 980000, 'off' => 25, 'sold' => 63, 'avail' => 'موجود در انبار تهران', 'chips' => '۴ لیتری,آماده‌ی مصرف', 'period' => 'week', 'amazing' => true, 'votes' => 74, 'stock' => 63, 'description' => 'محلول ضدعفونی سطوح سورفوسپت ۴ لیتری؛ آماده‌ی مصرف، با اثر سریع روی سطوح و تجهیزات مطب.'],
            ['key' => 'cotton', 'name' => 'رول پنبه‌ی دندانپزشکی کاوه — ۵۰۰ عددی', 'cat' => 'consumables', 'brand' => 'KAVEH', 'image' => 'p-cotton.jpg', 'price' => 148000, 'old' => 185000, 'off' => 20, 'sold' => 81, 'avail' => 'موجود در انبار تهران', 'chips' => '۵۰۰ عددی,سایز ۲', 'period' => 'month', 'amazing' => true, 'votes' => 61, 'stock' => 81, 'description' => 'رول پنبه‌ی دندانپزشکی کاوه با الیاف نرم و جذب بالا؛ ۵۰۰ عدد، سایز ۲، مناسب مصرف روزانه‌ی مطب.'],
            ['key' => 'kit', 'name' => 'ست کاوکس اوتلاین کاتالیست + بیس', 'cat' => 'endo', 'brand' => 'CAVEX', 'image' => 'circle-analog.jpg', 'price' => 1320000, 'old' => 1650000, 'off' => 20, 'sold' => 47, 'avail' => 'تنها ۹ عدد باقی مانده', 'chips' => 'کاتالیست + بیس,تاریخ بلند', 'period' => 'today', 'amazing' => true, 'votes' => 53, 'stock' => 9, 'description' => 'ست کاوکس اوتلاین کاتالیست + بیس با تاریخ انقضای بلند؛ برای قالب‌گیری دقیق پروتز و ریلاین.'],
            ['key' => 'tray', 'name' => 'ست معاینه‌ی استیل آینه، سوند و پنس', 'cat' => 'tools', 'brand' => 'DENDIA', 'image' => 'p-tray.jpg', 'price' => 460000, 'old' => 590000, 'off' => 22, 'sold' => 58, 'avail' => 'موجود در انبار تهران', 'chips' => 'استیل ۳۰۴,قابل اتوکلاو', 'period' => 'month', 'votes' => 47, 'stock' => 58, 'description' => 'ست معاینه‌ی استیل ۳۰۴ شامل آینه، سوند و پنس؛ قابل اتوکلاو و مقاوم در برابر زنگ‌زدگی.'],
            ['key' => 'gloves_nitrile', 'name' => 'دستکش نیتریل نئومکس بسته ۱۰۰ عددی', 'cat' => 'consumables', 'brand' => 'NEOMAX', 'image' => 'p-gloves.jpg', 'price' => 395000, 'old' => 470000, 'off' => 16, 'sold' => 66, 'avail' => 'موجود در انبار تهران', 'chips' => 'سایز L,۱۰۰ عددی', 'period' => 'month', 'votes' => 39, 'stock' => 45, 'description' => $d],
            ['key' => 'bib', 'name' => 'پیشبند یکبار مصرف دندانپزشکی بسته ۵۰ عددی', 'cat' => 'consumables', 'brand' => 'DENDIA', 'image' => 'p-cotton.jpg', 'price' => 185000, 'old' => 220000, 'off' => 16, 'sold' => 45, 'avail' => 'موجود در انبار تهران', 'chips' => '۵۰ عددی,ضد آب', 'period' => 'month', 'votes' => 24, 'stock' => 40, 'description' => $d],
            ['key' => 'mask', 'name' => 'ماسک جراحی سه‌لایه نئومکس جعبه ۵۰ عددی', 'cat' => 'consumables', 'brand' => 'NEOMAX', 'image' => 'p-gloves.jpg', 'price' => 245000, 'old' => 290000, 'off' => 16, 'sold' => 52, 'avail' => 'موجود در انبار تهران', 'chips' => 'جعبه ۵۰ عددی,سه‌لایه', 'period' => 'month', 'votes' => 31, 'stock' => 38, 'description' => $d],
            ['key' => 'mirror', 'name' => 'آینه دندانپزشکی یکبار مصرف بسته ۱۰۰ عددی', 'cat' => 'tools', 'brand' => 'DENDIA', 'image' => 'p-tray.jpg', 'price' => 215000, 'old' => 260000, 'off' => 17, 'sold' => 44, 'avail' => 'موجود در انبار تهران', 'chips' => 'بسته ۱۰۰ عددی,استریل', 'period' => 'week', 'votes' => 28, 'stock' => 47, 'description' => $d],
            ['key' => 'extraction', 'name' => 'ست ابزار کشیدن دندان کیت ۶ تکه', 'cat' => 'tools', 'brand' => 'DENDIA', 'image' => 'circle-analog.jpg', 'price' => 980000, 'old' => 1180000, 'off' => 17, 'sold' => 39, 'avail' => 'موجود در انبار تهران', 'chips' => '۶ تکه,استیل', 'period' => 'week', 'votes' => 22, 'stock' => 32, 'description' => $d],
            ['key' => 'scaler', 'name' => 'ست آینه و سوند استیل قابل اتوکلاو', 'cat' => 'tools', 'brand' => 'DENDIA', 'image' => 'p-tray.jpg', 'price' => 325000, 'old' => 390000, 'off' => 16, 'sold' => 51, 'avail' => 'موجود در انبار تهران', 'chips' => 'استیل,قابل اتوکلاو', 'period' => 'month', 'votes' => 26, 'stock' => 42, 'description' => $d],
            ['key' => 'rotary', 'name' => 'فایل روتاری پروتیپر طلایی ۶ عددی', 'cat' => 'endo', 'brand' => 'VDW', 'image' => 'circle-analog.jpg', 'price' => 1780000, 'old' => 2050000, 'off' => 13, 'sold' => 33, 'avail' => 'موجود در انبار تهران', 'chips' => '۶ عددی,طلایی', 'period' => 'week', 'votes' => 35, 'stock' => 36, 'description' => $d],
            ['key' => 'gutta', 'name' => 'گوتاپرکا کاوکس سایز ۲۵ بسته ۶۰ عددی', 'cat' => 'endo', 'brand' => 'CAVEX', 'image' => 'p-paste.jpg', 'price' => 265000, 'old' => 320000, 'off' => 17, 'sold' => 61, 'avail' => 'موجود در انبار تهران', 'chips' => 'سایز ۲۵,۶۰ عددی', 'period' => 'month', 'votes' => 20, 'stock' => 49, 'description' => $d],
            ['key' => 'unit', 'name' => 'ست ابزار توربین و آنگل دندانپزشکی', 'cat' => 'equipment', 'brand' => 'DENDIA', 'image' => 'circle-analog.jpg', 'price' => 4250000, 'old' => 4900000, 'off' => 13, 'sold' => 28, 'avail' => 'موجود در انبار تهران', 'chips' => 'توربین + آنگل,گارانتی ۱۲ ماه', 'period' => 'week', 'votes' => 18, 'stock' => 14, 'description' => $d],
            ['key' => 'light', 'name' => 'دستگاه کیور لایت LED بی‌سیم', 'cat' => 'equipment', 'brand' => 'DSDENT', 'image' => 'p-tray.jpg', 'price' => 3650000, 'old' => 4200000, 'off' => 13, 'sold' => 36, 'avail' => 'موجود در انبار تهران', 'chips' => 'بی‌سیم,شدت قابل تنظیم', 'period' => 'month', 'votes' => 27, 'stock' => 12, 'description' => $d],
            ['key' => 'suction', 'name' => 'پمپ ساکشن مطب ظرفیت بالا', 'cat' => 'equipment', 'brand' => 'DENDIA', 'image' => 'circle-analog.jpg', 'price' => 8900000, 'old' => 9800000, 'off' => 9, 'sold' => 21, 'avail' => 'موجود در انبار تهران', 'chips' => 'ظرفیت بالا,کم‌صدا', 'period' => 'month', 'votes' => 12, 'stock' => 8, 'description' => $d],
            ['key' => 'compressor', 'name' => 'کمپرسور بدون روغن مطب', 'cat' => 'equipment', 'brand' => 'DENDIA', 'image' => 'circle-analog.jpg', 'price' => 12500000, 'sold' => 30, 'avail' => 'موجود در انبار تهران', 'chips' => 'بدون روغن,کم‌صدا', 'period' => 'month', 'votes' => 9, 'stock' => 5, 'description' => $d],
            ['key' => 'autoclave_bags', 'name' => 'رول پلاستیک اتوکلاو ۱۰ سانتی‌متر', 'cat' => 'sterile', 'brand' => 'DENDIA', 'image' => 'circle-disinfect.jpg', 'price' => 185000, 'old' => 220000, 'off' => 16, 'sold' => 57, 'avail' => 'موجود در انبار تهران', 'chips' => '۱۰ سانتی‌متر,رول ۲۰۰ متری', 'period' => 'week', 'votes' => 19, 'stock' => 51, 'description' => $d],
            ['key' => 'indicator', 'name' => 'کنترل‌کننده بیولوژیک اتوکلاو', 'cat' => 'sterile', 'brand' => '3M ESPE', 'image' => 'circle-disinfect.jpg', 'price' => 540000, 'old' => 620000, 'off' => 13, 'sold' => 42, 'avail' => 'موجود در انبار تهران', 'chips' => 'بسته ۱۰۰ عددی,ثبت سریع', 'period' => 'month', 'votes' => 15, 'stock' => 33, 'description' => $d],
            ['key' => 'detergent', 'name' => 'شوینده آنزیمی ابزار دندانپزشکی ۱ لیتری', 'cat' => 'sterile', 'brand' => 'SURFOSEPT', 'image' => 'circle-disinfect.jpg', 'price' => 320000, 'old' => 380000, 'off' => 16, 'sold' => 49, 'avail' => 'موجود در انبار تهران', 'chips' => '۱ لیتری,آنزیمی', 'period' => 'month', 'votes' => 17, 'stock' => 39, 'description' => $d],
            ['key' => 'xray_film', 'name' => 'فیلم رادیوگرافی پری‌اپیکال بسته ۱۰۰ عددی', 'cat' => 'imaging', 'brand' => 'DSDENT', 'image' => 'p-tray.jpg', 'price' => 1250000, 'old' => 1450000, 'off' => 14, 'sold' => 37, 'avail' => 'موجود در انبار تهران', 'chips' => '۱۰۰ عددی,سایز ۲', 'period' => 'week', 'votes' => 21, 'stock' => 30, 'description' => $d],
            ['key' => 'sensor', 'name' => 'سنسور دیجیتال رادیوگرافی RVG', 'cat' => 'imaging', 'brand' => 'DSDENT', 'image' => 'circle-analog.jpg', 'price' => 24500000, 'sold' => 22, 'avail' => 'موجود در انبار تهران', 'chips' => 'دیجیتال RVG,گارانتی ۲۴ ماه', 'period' => 'month', 'votes' => 8, 'stock' => 4, 'description' => $d],
            ['key' => 'holder', 'name' => 'نگهدارنده فیلم رادیوگرافی', 'cat' => 'imaging', 'brand' => 'DSDENT', 'image' => 'p-tray.jpg', 'price' => 420000, 'old' => 490000, 'off' => 14, 'sold' => 48, 'avail' => 'موجود در انبار تهران', 'chips' => 'قابل اتوکلاو,سازگار با فیلم', 'period' => 'month', 'votes' => 14, 'stock' => 36, 'description' => $d],
            ['key' => 'apron', 'name' => 'پیشبند سربی محافظ پرتو', 'cat' => 'imaging', 'brand' => 'DSDENT', 'image' => 'p-tray.jpg', 'price' => 1850000, 'old' => 2100000, 'off' => 12, 'sold' => 31, 'avail' => 'موجود در انبار تهران', 'chips' => 'سربی,محافظ پرتو', 'period' => 'month', 'votes' => 11, 'stock' => 18, 'description' => $d],
            ['key' => 'brackets', 'name' => 'ست براکت فلزی ارتودنسی', 'cat' => 'ortho', 'brand' => 'DENTAURUM', 'image' => 'p-paste.jpg', 'price' => 1650000, 'old' => 1950000, 'off' => 15, 'sold' => 35, 'avail' => 'موجود در انبار تهران', 'chips' => 'فلزی,۲۰ عددی', 'period' => 'week', 'votes' => 16, 'stock' => 24, 'description' => $d],
            ['key' => 'elastics', 'name' => 'الاستیک ارتودنسی بسته ۱۰۰۰ عددی', 'cat' => 'ortho', 'brand' => 'DENTAURUM', 'image' => 'p-cotton.jpg', 'price' => 240000, 'old' => 290000, 'off' => 17, 'sold' => 63, 'avail' => 'موجود در انبار تهران', 'chips' => '۱۰۰۰ عددی,سایز متوسط', 'period' => 'month', 'votes' => 23, 'stock' => 44, 'description' => $d],
            ['key' => 'wire', 'name' => 'سیم ارتودنسی نیکل تیتانیوم', 'cat' => 'ortho', 'brand' => 'DENTAURUM', 'image' => 'circle-analog.jpg', 'price' => 520000, 'old' => 600000, 'off' => 13, 'sold' => 45, 'avail' => 'موجود در انبار تهران', 'chips' => 'نیکل تیتانیوم,۱۴ اینچ', 'period' => 'month', 'votes' => 13, 'stock' => 31, 'description' => $d],
            ['key' => 'adhesive', 'name' => 'چسب براکت ارتودنسی نورگیر', 'cat' => 'ortho', 'brand' => '3M ESPE', 'image' => 'p-paste.jpg', 'price' => 380000, 'old' => 440000, 'off' => 14, 'sold' => 54, 'avail' => 'موجود در انبار تهران', 'chips' => 'سرنگ ۵ میلی‌لیتری,نورگیر', 'period' => 'month', 'votes' => 18, 'stock' => 37, 'description' => $d],
        ];
    }

    private function stories(): array
    {
        return [
            ['title' => 'تازه‌ها', 'image' => 'circle-new.jpg', 'link' => '/#new'],
            ['title' => 'آموزش قالب‌گیری', 'image' => 'circle-molding.jpg', 'cat' => 'endo'],
            ['title' => 'آنالوگینگ', 'image' => 'circle-analog.jpg', 'cat' => 'endo'],
            ['title' => 'ضدعفونی مطب', 'image' => 'circle-disinfect.jpg', 'cat' => 'sterile'],
            ['title' => 'تخفیف‌ها', 'image' => 'p-gloves.jpg', 'link' => '/#amazing'],
            ['title' => 'مصرفی روزانه', 'image' => 'circle-daily.jpg', 'cat' => 'consumables'],
            ['title' => 'ارتودنسی', 'image' => 'circle-ortho.jpg', 'cat' => 'ortho'],
            ['title' => 'ایمپلنت', 'image' => 'circle-implant.jpg', 'link' => '/#best'],
            ['title' => 'مراقبت بیمار', 'image' => 'circle-care.jpg', 'cat' => 'consumables'],
            ['title' => 'قبل و بعد', 'image' => 'circle-beforeafter.jpg', 'link' => '/#blog'],
            ['title' => 'تجهیز مطب', 'image' => 'circle-equipment.jpg', 'cat' => 'equipment'],
        ];
    }

    private function settings(): void
    {
        $settings = [
            'site_name' => 'لبخندتجهیز',
            'site_en' => 'LABKHAND | DENTAL SUPPLIES',
            'topbar_consult' => '＋ مشاوره تخصصی آنلاین',
            'topbar_offer' => 'تخفیف ویژه کامپوزیت و باندینگ تا ۲۵٪ —',
            'phone' => '02191005500',
            'phone_display' => '۰۲۱-۹۱۰۰۵۵۰۰',
            'email' => 'support@labkhandtajhiz.ir',
            'address' => 'تهران، خیابان ولیعصر، بالاتر از پارک ساعی، ساختمان لبخندتجهیز، طبقه‌ی دوم.',
            'copyright' => '© ۱۴۰۵ لبخندتجهیز — تمامی حقوق محفوظ است.',
            'instagram' => '#', 'telegram' => '#', 'whatsapp' => '#', 'linkedin' => '#',
            'trust_1' => 'اینماد', 'trust_2' => 'ساماندهی',
            'trust_text' => 'ضمانت اصالت کالا و بازگشت ۷ روزه‌ی کالای پلمب.',
            'cats_title' => 'هرچه <span class="hl">مطب</span> لازم دارد',
            'cats_sub' => '۶ دسته‌ی تخصصی، از تصویربرداری تا استریل — بیش از ۳٬۰۰۰ کالا با ضمانت اصالت و ارسال همان روز.',
            'tier_title' => 'مصرفی‌های روزانه‌ی مطب',
            'tier_desc' => 'خرید بیشتر، تخفیف پلکانی بیشتر؛ برای دستکش، پنبه و ضدعفونی‌کننده.',
            'tier1_discount' => '۵٪', 'tier1_min' => '۱۰۰+',
            'tier2_discount' => '۱۰٪', 'tier2_min' => '۵۰۰+',
            'tier3_discount' => '۱۵٪', 'tier3_min' => '۱۰۰۰+',
            'tier_cta' => 'خرید عمده ←',
            'amazing_kicker' => '◷ فقط تا پایان امروز',
            'amazing_title' => 'پیشنهاد<br><span class="hl">شگفت‌انگیز</span>',
            'amazing_text' => 'تخفیف‌های محدود روی پرفروش‌ترین کالاهای مطب؛ موجودی هر کالا همان لحظه به‌روز می‌شود.',
            'new_title' => '<span class="hl">تازه</span> به قفسه رسید',
            'new_sub' => 'موجودی‌های تازه از ۱۲ برند معتبر دندانپزشکی؛ هر هفته کالاهای جدید به قفسه اضافه می‌شود.',
            'new_count' => '۲۴',
            'new_count_label' => 'کالای جدید<br>در هفته‌ی گذشته',
            'new_all_label' => 'مشاهده‌ی همه‌ی ۲۴ کالای جدید ←',
            'best_title' => '<span class="hl">پرفروش</span>های هر بخش',
            'best_sub' => 'انتخاب دندانپزشکان در ۵ دسته‌ی پرمصرف مطب؛ بر اساس فروش ۳۰ روز گذشته.',
            'brands_title' => 'فقط برندهای <span class="hl">اصل</span>',
            'brands_sub' => 'تمام کالاها از نمایندگی رسمی، با برچسب اصالت و کد رهگیری؛ بدون واسطه و بدون کالای متفرقه.',
            'brands_count' => '۴۰+',
            'brands_count_label' => 'برند بین‌المللی<br>با نمایندگی رسمی',
            'brands_all_label' => 'همه‌ی برندها ←',
            'spec_title' => 'تخصصی بخرید، <span class="hl">دقیق</span> انتخاب کنید',
            'spec_sub' => 'در هر حوزه کالاهایی را جلو گذاشته‌ایم که دندانپزشکان بیشتر از بقیه انتخابشان کرده‌اند.',
            'spec_all_label' => 'همه‌ی تخصص‌ها ←',
            'blog_title' => 'تازه‌های <span class="hl">وبلاگ</span> لبخندتجهیز',
            'blog_sub' => 'نکته‌های کاربردی، بررسی محصول و تجربه‌ی مطب‌داری از زبان متخصص‌ها.',
            'blog_all_label' => 'همه‌ی مطالب ←',
            'consult_title' => '◉ مشاوره‌ی تخصصی خرید',
            'consult_text' => 'شنبه تا پنجشنبه، ۹ صبح تا ۶ عصر؛ برای انتخاب ماده، ابزار یا تجهیز مطب با کارشناس صحبت کنید.',
            'consult_online' => '● مشاوران الان آنلاین‌اند',
            'consult_whatsapp' => 'گفت‌وگوی واتس‌اپ',
            'consult_track' => '▣ پیگیری سفارش',
            'shipping_cost' => '95000',
            'free_shipping_from' => '2500000',
            'free_shipping_note' => 'ارسال رایگان برای خرید بالای ۲٬۵۰۰٬۰۰۰ تومان',
            'checkout_note' => 'پرداخت این نسخه در محل یا هماهنگی تلفنی است؛ درگاه بانکی بعداً وصل می‌شود.',
            'order_success_text' => 'همکاران لبخندتجهیز برای تأیید سفارش و هماهنگی ارسال با شما تماس می‌گیرند.',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
