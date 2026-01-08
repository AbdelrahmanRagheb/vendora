<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductManagementController extends Controller
{
    public function index()
    {
        $products = Product::with(['vendor', 'category'])
            ->latest()
            ->paginate(20);
        
        return view('admin.products.index', compact('products'));
    }

    public function approve($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_approved' => true]);
        
        return redirect()->back()->with('success', 'Product approved successfully!');
    }

    public function reject($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_approved' => false]);
        
        return redirect()->back()->with('success', 'Product rejected!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        
        return redirect()->back()->with('success', 'Product deleted successfully!');
    }
}
