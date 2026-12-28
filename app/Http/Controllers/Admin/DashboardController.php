<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'orders' => Order::latest()->take(8)->get(),
            'ordersCount' => Order::count(),
            'pendingCount' => Order::where('status', 'pending')->count(),
            'productsCount' => Product::count(),
            'categoriesCount' => Category::count(),
            'brandsCount' => Brand::count(),
            'articlesCount' => Article::count(),
            'sales' => (int) Order::whereNotIn('status', ['canceled'])->sum('total'),
            'lowStock' => Product::where('is_active', true)->orderBy('stock')->take(5)->get(),
        ]);
    }
}
