<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\VercelDemoDatabase;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
    }

    public function test_the_shop_home_page_loads_dynamic_content(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('لبخندتجهیز');
        $response->assertSee('قالب‌گیری دقیق');
        $response->assertSee('پرفروش');
        $response->assertSee('دستکش لاتکس نئومکس');
        $response->assertSee('ایمپلنت‌های اورجینال');
    }

    public function test_listing_search_product_article_cart_checkout_and_tracking(): void
    {
        $category = Category::first();
        $brand = Brand::first();
        $product = Product::where('is_deal', true)->first();
        $article = Article::first();

        $this->get(route('category', $category))->assertOk()->assertSee($category->name);
        $this->get(route('brand', $brand))->assertOk()->assertSee($brand->name);
        $this->get(route('product', $product))->assertOk()->assertSee($product->name);
        $this->get(route('search', ['q' => 'کاوکس']))->assertOk()->assertSee('کاوکس');
        $this->get(route('article', $article))->assertOk()->assertSee($article->title);
        $this->get(route('order.track'))->assertOk()->assertSee('پیگیری سفارش');

        config(['session.driver' => 'cookie']);

        $this->postJson(route('cart.add', $product), ['qty' => 2])
            ->assertOk()
            ->assertJson(['count' => 2]);

        $this->get(route('cart.index'))->assertOk()->assertSee($product->name);

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'مریم رضایی',
            'phone' => '۰۹۱۲۱۲۳۴۵۶۷',
            'city' => 'تهران',
            'address' => 'خیابان ولیعصر، کوچه بهار، پلاک ۱۲',
        ]);

        $order = Order::latest('id')->first();
        $this->assertNotNull($order);
        $this->assertStringStartsWith('LB-', $order->number);
        $this->assertSame('09121234567', $order->phone);
        $response->assertRedirect(route('order.success', $order));
        $this->get(route('order.success', $order))->assertOk()->assertSee($order->number);

        $this->get(route('order.track', ['number' => $order->number, 'phone' => '۰۹۱۲۱۲۳۴۵۶۷']))
            ->assertOk()
            ->assertSee($order->number)
            ->assertSee('در انتظار تأیید');
    }

    public function test_admin_seeder_rejects_weak_passwords_and_admin_works_with_cookie_session(): void
    {
        $this->setEnvVar('ADMIN_EMAIL', 'admin@labkhandtajhiz.ir');
        $this->setEnvVar('ADMIN_PASSWORD', 'labkhand1405');
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(0, User::count());

        $this->setEnvVar('ADMIN_PASSWORD', '');
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(0, User::count());

        $strongPass = 'Lb#VercelDemo!2026';
        $this->setEnvVar('ADMIN_PASSWORD', $strongPass);
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(1, User::count());

        config(['session.driver' => 'cookie']);

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.attempt'), [
            'email' => 'admin@labkhandtajhiz.ir',
            'password' => $strongPass,
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('داشبورد');
        $this->get(route('admin.orders.index'))->assertOk();
        $this->get(route('admin.resources.index', 'products'))->assertOk();
        $this->get(route('admin.resources.create', 'products'))->assertOk();
        $this->get(route('admin.resources.index', 'specialties'))->assertOk();

        $category = Category::first();
        $this->post(route('admin.resources.store', 'products'), [
            'name' => 'محصول تست ادمین',
            'category_id' => $category->id,
            'price' => '۳۵۰٬۰۰۰',
            'old_price' => '۴۰۰٬۰۰۰',
            'discount' => 15,
            'chips' => 'تست,ادمین',
            'period' => 'week',
            'is_active' => 1,
        ])->assertRedirect(route('admin.resources.index', 'products'));

        $created = Product::where('name', 'محصول تست ادمین')->first();
        $this->assertNotNull($created);
        $this->assertSame(350000, $created->price);
        $this->assertSame(400000, $created->old_price);
        $this->assertSame(['تست', 'ادمین'], $created->chips_array);

        $this->post(route('admin.settings.update'), [
            'site_name' => 'لبخندتجهیز دمو',
        ])->assertRedirect();

        $this->get('/')->assertOk()->assertSee('لبخندتجهیز دمو');

        $this->post(route('admin.logout'))->assertRedirect(route('home'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_vercel_demo_database_and_ephemeral_uploads_work_without_duplication(): void
    {
        $tmpDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lb_vercel_test_'.uniqid();
        mkdir($tmpDir, 0777, true);
        $dbPath = $tmpDir.DIRECTORY_SEPARATOR.'database.sqlite';

        $origConnection = config('database.default');
        $origPath = config('database.connections.sqlite.database');
        $origVercel = getenv('VERCEL');
        $origTmp = getenv('VERCEL_TMP_DIR');

        try {
            $this->setEnvVar('VERCEL', '1');
            $this->setEnvVar('VERCEL_TMP_DIR', $tmpDir);
            $this->setEnvVar('ADMIN_EMAIL', 'admin@labkhandtajhiz.ir');
            $this->setEnvVar('ADMIN_PASSWORD', 'Lb#VercelDemo!2026');

            config([
                'database.default' => 'sqlite',
                'database.connections.sqlite.database' => $dbPath,
            ]);
            DB::purge('sqlite');

            VercelDemoDatabase::ensureReady();

            $this->assertFileExists($dbPath);
            $this->assertFileExists($dbPath.'.ready');
            $productCount = Product::count();
            $this->assertGreaterThan(20, $productCount);
            $this->assertSame(1, User::count());

            VercelDemoDatabase::ensureReady();
            Artisan::call('db:seed', ['--class' => SiteContentSeeder::class, '--force' => true]);
            $this->assertSame($productCount, Product::count());

            $admin = User::first();
            $fakePng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
            $tmpUpload = $tmpDir.DIRECTORY_SEPARATOR.'tiny.png';
            file_put_contents($tmpUpload, $fakePng);
            $file = new UploadedFile($tmpUpload, 'tiny.png', 'image/png', null, true);

            $this->actingAs($admin)->post(route('admin.resources.store', 'products'), [
                'name' => 'محصول دمو ورسل',
                'category_id' => Category::first()->id,
                'price' => '۳۵۰۰۰۰',
                'stock' => 5,
                'is_active' => 1,
                'image' => $file,
            ])->assertRedirect(route('admin.resources.index', 'products'));

            $created = Product::where('name', 'محصول دمو ورسل')->first();
            $this->assertNotNull($created);
            $this->assertFileExists($tmpDir.DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.$created->image);
            $this->assertFileDoesNotExist(public_path('images/'.$created->image));
        } finally {
            DB::disconnect('sqlite');
            config([
                'database.default' => $origConnection,
                'database.connections.sqlite.database' => $origPath,
            ]);
            DB::purge('sqlite');

            $this->setEnvVar('VERCEL', $origVercel === false ? '' : $origVercel);
            $this->setEnvVar('VERCEL_TMP_DIR', $origTmp === false ? '' : $origTmp);

            $this->deleteDirectory($tmpDir);
        }
    }

    private function setEnvVar(string $key, string $value): void
    {
        if ($value === '') {
            putenv($key);
            unset($_ENV[$key], $_SERVER[$key]);

            return;
        }

        putenv($key.'='.$value);
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }

    private function deleteDirectory(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }

        foreach (scandir($dir) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $path = $dir.DIRECTORY_SEPARATOR.$entry;
            is_dir($path) ? $this->deleteDirectory($path) : @unlink($path);
        }

        @rmdir($dir);
    }
}
