<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorManagementController extends Controller
{
    public function index()
    {
        $vendors = Vendor::withCount('products')
            ->latest()
            ->paginate(15);
        
        return view('admin.vendors.index', compact('vendors'));
    }

    public function show($id)
    {
        $vendor = Vendor::with(['products' => function($query) {
            $query->latest()->limit(10);
        }])->findOrFail($id);
        
        return view('admin.vendors.show', compact('vendor'));
    }

    public function approve($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->update(['status' => true]);
        
        return redirect()->back()->with('success', 'Vendor approved successfully!');
    }

    public function reject($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->update(['status' => false]);
        
        return redirect()->back()->with('success', 'Vendor rejected!');
    }
}
