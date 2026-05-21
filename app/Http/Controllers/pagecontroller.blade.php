<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        // Replace with: $products = Product::where('is_featured', true)->take(8)->get();
        $products = collect([]);

        return view('frontend.home', compact('products'));
    }

    public function menu(Request $request)
    {
        $category = $request->query('category');

        // Replace with: $products = Product::when($category, fn($q) => $q->where('category', $category))->get();
        $products = collect([]);

        return view('frontend.menu', compact('products', 'category'));
    }

    public function product(string $slug)
    {
        // Replace with: $product = Product::where('slug', $slug)->firstOrFail();
        abort(404);
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function cart()
    {
        $cart = session('cart', []);
        return view('frontend.cart', compact('cart'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity'   => 'required|integer|min:1',
        ]);

        $cart = session('cart', []);
        $id   = $request->product_id;

        $cart[$id] = ($cart[$id] ?? 0) + $request->quantity;

        session(['cart' => $cart, 'cart_count' => array_sum($cart)]);

        return response()->json(['success' => true, 'cart_count' => array_sum($cart)]);
    }
}
