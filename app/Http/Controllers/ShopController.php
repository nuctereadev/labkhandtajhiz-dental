<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\Specialty;
use App\Models\Story;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        $slides = HeroSlide::active()->get();
        view()->share('heroSlides', $slides->map(fn ($s) => [
            'tag' => $s->tag,
            'title' => $s->title,
            'text' => $s->text,
            'price' => $s->price_from,
            'button' => $s->button_label ?: 'مشاهده و خرید ←',
            'link' => $this->link($s->link, '#amazing'),
            'image' => asset('images/'.($s->image ?: 'hero.jpg')),
        ])->all());

        $amazing = Product::active()->where('is_amazing', true)->take(6)->get();
        $deal = Product::active()->where('is_deal', true)->first() ?? $amazing->first();

        $bestCategories = Category::active()->where('is_best', true)->get();
        $bestGroups = $bestCategories->mapWithKeys(fn ($c) => [
            $c->id => Product::active()->where('category_id', $c->id)->take(4)->get(),
        ]);

        return view('home', [
            'slides' => $slides,
            'stories' => Story::active()->get(),
            'deal' => $deal,
            'categories' => Category::active()->get(),
            'amazing' => $amazing,
            'newProducts' => Product::active()->where('is_new', true)->take(12)->get(),
            'banners' => Banner::active()->where('location', 'top')->get(),
            'implant' => Banner::active()->where('location', 'implant')->first(),
            'bestCategories' => $bestCategories,
            'bestGroups' => $bestGroups,
            'brands' => Brand::active()->get(),
            'specialties' => Specialty::active()->with(['featured', 'mini1', 'mini2', 'mini3'])->get(),
            'articles' => Article::active()->get(),
        ]);
    }

    public function category(Category $category)
    {
        abort_unless($category->is_active, 404);

        $products = Product::active()->where('category_id', $category->id)->get();

        return view('pages.listing', [
            'title' => $category->name,
            'subtitle' => ($category->items_label ?: fa_num($products->count()).' کالا').' — انتخاب دندانپزشکان، با ضمانت اصالت و ارسال همان روز.',
            'products' => $products,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'دسته‌بندی‌ها', 'url' => route('home').'#cats'], ['label' => $category->name]],
        ]);
    }

    public function brand(Brand $brand)
    {
        abort_unless($brand->is_active, 404);

        $products = Product::active()->where('brand_id', $brand->id)->get();

        return view('pages.listing', [
            'title' => 'محصولات برند '.$brand->name,
            'subtitle' => ($brand->products_label ?: fa_num($products->count()).' محصول').' اصل با ضمانت اصالت کالا.',
            'products' => $products,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'برندها', 'url' => route('home').'#brands'], ['label' => $brand->name]],
        ]);
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->query('q'));

        $products = Product::active()
            ->with(['brand', 'category'])
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($inner) use ($query) {
                    $inner->where('name', 'like', '%'.$query.'%')
                        ->orWhere('chips', 'like', '%'.$query.'%')
                        ->orWhere('description', 'like', '%'.$query.'%')
                        ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', '%'.$query.'%'))
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', '%'.$query.'%'));
                });
            })
            ->get();

        return view('pages.listing', [
            'title' => $query === '' ? 'همه‌ی محصولات' : 'جست‌وجو برای «'.$query.'»',
            'subtitle' => fa_num($products->count()).' محصول پیدا شد',
            'products' => $products,
            'query' => $query,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'جست‌وجو']],
        ]);
    }

    public function product(Product $product)
    {
        abort_unless($product->is_active, 404);

        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->where(fn ($q) => $q->where('category_id', $product->category_id)->orWhere('brand_id', $product->brand_id))
            ->take(4)
            ->get();

        return view('pages.product', [
            'product' => $product->load(['brand', 'category']),
            'related' => $related,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => $product->category?->name ?? 'محصولات', 'url' => $product->category ? route('category', $product->category) : route('home')], ['label' => $product->name]],
        ]);
    }

    public function article(Article $article)
    {
        abort_unless($article->is_active, 404);

        $more = Article::active()->where('id', '!=', $article->id)->take(3)->get();

        return view('pages.article', [
            'article' => $article,
            'more' => $more,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'وبلاگ', 'url' => route('home').'#blog'], ['label' => $article->title]],
        ]);
    }

    private function link(?string $link, string $fallback): string
    {
        $link = trim((string) $link);

        if ($link === '') {
            return $fallback;
        }

        if (str_starts_with($link, 'http') || str_starts_with($link, '/') || str_starts_with($link, '#')) {
            return $link;
        }

        return url($link);
    }
}
