<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('vendor_id', auth()->guard('vendor')->id())
            ->with('category')
            ->latest()
            ->paginate(10);
        
        return view('vendor.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('status', true)->get();
        return view('vendor.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'short_description' => 'required|string|max:500',
            'long_description' => 'required|string',
            'thumb_image' => 'nullable|string',
        ]);

        $validated['vendor_id'] = auth()->guard('vendor')->id();
        $validated['slug'] = Str::slug($validated['name']);
        $validated['thumb_image'] = $validated['thumb_image'] ?? 'products/default.jpg';
        $validated['is_approved'] = false;
        $validated['status'] = true;

        Product::create($validated);

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product created successfully! Awaiting admin approval.');
    }

    public function edit($id)
    {
        $product = Product::where('vendor_id', auth()->guard('vendor')->id())
            ->findOrFail($id);
        $categories = Category::where('status', true)->get();
        
        return view('vendor.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::where('vendor_id', auth()->guard('vendor')->id())
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'short_description' => 'required|string|max:500',
            'long_description' => 'required|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $product->update($validated);

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::where('vendor_id', auth()->guard('vendor')->id())
            ->findOrFail($id);
        
        // Check if product has orders
        $hasOrders = \App\Models\OrderItem::where('product_id', $id)->exists();
        
        if ($hasOrders) {
            return redirect()->route('vendor.products.index')
                ->with('error', 'Cannot delete product with existing orders. You can deactivate it instead.');
        }
        
        $product->delete();

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
