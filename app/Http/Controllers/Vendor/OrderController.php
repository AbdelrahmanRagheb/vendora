<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = OrderItem::where('vendor_id', auth()->guard('vendor')->id())
            ->with(['order.user', 'product'])
            ->latest()
            ->paginate(15);
        
        return view('vendor.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $orderItem = OrderItem::where('vendor_id', auth()->guard('vendor')->id())
            ->with(['order.user', 'product'])
            ->findOrFail($id);
        
        return view('vendor.orders.show', compact('orderItem'));
    }
}
