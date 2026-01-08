<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display user's orders.
     */
    public function index(Request $request)
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($orders);
    }

    /**
     * Store a new order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'payment_method' => 'required|string',
            'shipping_address' => 'required|string',
        ]);

        // Order creation logic here
        // Calculate totals, create order, create order items, etc.

        return response()->json(['message' => 'Order created successfully'], 201);
    }

    /**
     * Display the specified order.
     */
    public function show($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->with('items.product.vendor')
            ->findOrFail($id);

        return response()->json($order);
    }
}
