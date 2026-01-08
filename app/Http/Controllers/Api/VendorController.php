<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    /**
     * Display a listing of vendors.
     */
    public function index(Request $request)
    {
        $query = Vendor::where('status', 'active');

        // Search by name or shop name
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('shop_name', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by location
        if ($request->has('city')) {
            $query->where('city', $request->city);
        }

        $vendors = $query->with('products')->paginate(20);

        return response()->json($vendors);
    }

    /**
     * Display the specified vendor.
     */
    public function show($id)
    {
        $vendor = Vendor::with(['products' => function($query) {
            $query->where('status', true)->where('is_approved', true);
        }])->findOrFail($id);

        return response()->json($vendor);
    }

    /**
     * Get vendor analytics.
     */
    public function analytics($id)
    {
        $vendor = Vendor::findOrFail($id);
        
        $analytics = [
            'total_products' => $vendor->products()->count(),
            'total_sales' => $vendor->products()->sum('qty'),
            'total_revenue' => \App\Models\OrderItem::where('vendor_id', $id)->sum('total_price'),
            'average_rating' => $vendor->products()
                ->join('product_reviews', 'products.id', '=', 'product_reviews.product_id')
                ->avg('product_reviews.rating'),
        ];

        return response()->json($analytics);
    }
}
