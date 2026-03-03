<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
    private function getProducts()
    {
        return collect([
            ['id' => 1, 'name' => 'Classic Leather Tote', 'price' => 89.99, 'original_price' => 119.99, 'image' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=400&h=400&fit=crop', 'badge' => 'Sale', 'rating' => 4.5, 'reviews' => 128],
            ['id' => 2, 'name' => 'Minimalist Watch', 'price' => 199.99, 'original_price' => null, 'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=400&fit=crop', 'badge' => 'New', 'rating' => 5, 'reviews' => 64],
            ['id' => 3, 'name' => 'Wireless Earbuds Pro', 'price' => 129.99, 'original_price' => 159.99, 'image' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=400&h=400&fit=crop', 'badge' => 'Sale', 'rating' => 4, 'reviews' => 256],
            ['id' => 4, 'name' => 'Linen Casual Shirt', 'price' => 49.99, 'original_price' => null, 'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400&h=400&fit=crop', 'badge' => null, 'rating' => 4.5, 'reviews' => 89],
            ['id' => 5, 'name' => 'Ceramic Coffee Mug', 'price' => 24.99, 'original_price' => null, 'image' => 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=400&h=400&fit=crop', 'badge' => 'Popular', 'rating' => 5, 'reviews' => 312],
            ['id' => 6, 'name' => 'Scented Candle Set', 'price' => 39.99, 'original_price' => 54.99, 'image' => 'https://images.unsplash.com/photo-1602028915047-37269d1a73f7?w=400&h=400&fit=crop', 'badge' => 'Sale', 'rating' => 4, 'reviews' => 74],
            ['id' => 7, 'name' => 'Bamboo Sunglasses', 'price' => 59.99, 'original_price' => null, 'image' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=400&h=400&fit=crop', 'badge' => 'New', 'rating' => 4.5, 'reviews' => 43],
            ['id' => 8, 'name' => 'Canvas Sneakers', 'price' => 79.99, 'original_price' => 99.99, 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop', 'badge' => 'Sale', 'rating' => 4, 'reviews' => 198],
        ]);
    }

    public function index()
    {
        $products = $this->getProducts();
        $featured = $products->take(4);
        return view('home', compact('products', 'featured'));
    }

    public function shop()
    {
        $products = $this->getProducts();
        return view('shop', compact('products'));
    }

    public function cart()
    {
        $cartItems = session('cart', []);
        $total = collect($cartItems)->sum(fn($item) => $item['price'] * $item['qty']);
        return view('cart', compact('cartItems', 'total'));
    }

    public function addToCart(Request $request, $id)
    {
        $products = $this->getProducts();
        $product = $products->firstWhere('id', (int)$id);

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'name'  => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'qty'   => 1,
            ];
        }

        session(['cart' => $cart]);
        return redirect()->back()->with('success', $product['name'] . ' added to cart!');
    }
}