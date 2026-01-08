<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = session()->get('cart', []);
        return view('frontend.cart.index', compact('cartItems'));
    }

    public function add(Request $request, $productId)
    {
        $product = \App\Models\Product::findOrFail($productId);
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity']++;
            $message = 'Product quantity updated in cart!';
        } else {
            $cart[$productId] = [
                'name' => $product->name,
                'price' => $product->offer_price ?? $product->price,
                'quantity' => 1,
                'image' => $product->thumb_image,
                'vendor_id' => $product->vendor_id,
            ];
            $message = '✓ ' . $product->name . ' added to cart successfully!';
        }
        
        session()->put('cart', $cart);
        
        return redirect()->back()->with('success', $message);
    }

    public function update(Request $request, $productId)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }
        
        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    public function remove($productId)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }
        
        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }
}
