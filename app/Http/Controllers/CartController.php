<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $summary = Cart::summary();

        return view('pages.cart', [
            'lines' => $summary['lines'],
            'subtotal' => $summary['subtotal'],
            'shipping' => $summary['shipping'],
            'total' => $summary['total'],
        ]);
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        $qty = max(1, (int) en_num((string) $request->input('qty', 1)));
        Cart::add($product->id, min(20, $qty));
        $summary = Cart::summary();

        return response()->json([
            'count' => Cart::count(),
            'total' => toman($summary['total']),
            'message' => '«'.$product->name.'» به سبد خرید اضافه شد.',
        ]);
    }

    public function update(Request $request, Product $product)
    {
        Cart::update($product->id, (int) en_num((string) $request->input('qty', 1)));

        return redirect()->route('cart.index');
    }

    public function remove(Product $product)
    {
        Cart::remove($product->id);

        return redirect()->route('cart.index')->with('status', 'محصول از سبد خرید حذف شد.');
    }
}
