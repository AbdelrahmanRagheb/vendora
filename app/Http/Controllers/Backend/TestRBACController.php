<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestRBACController extends Controller
{
    public function testAdminAccess(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Admin RBAC endpoint reached - Admin access confirmed',
            'authentication_status' => [
                'admin_authenticated' => auth()->guard('admin')->check(),
                'vendor_authenticated' => auth()->guard('vendor')->check(),
                'web_authenticated' => auth()->check(),
            ],
            'authenticated_user' => [
                'admin' => auth()->guard('admin')->user()?->name ?? null,
                'vendor' => auth()->guard('vendor')->user()?->business_name ?? null,
                'web' => auth()->user()?->name ?? null,
            ],
            'session_info' => [
                'session_id' => $request->getSession()->getId(),
                'ip_address' => $request->ip(),
            ]
        ]);
    }

    public function testVendorAccess(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Vendor RBAC endpoint reached - Vendor access confirmed',
            'authentication_status' => [
                'admin_authenticated' => auth()->guard('admin')->check(),
                'vendor_authenticated' => auth()->guard('vendor')->check(),
                'web_authenticated' => auth()->check(),
            ],
            'authenticated_user' => [
                'admin' => auth()->guard('admin')->user()?->name ?? null,
                'vendor' => auth()->guard('vendor')->user()?->business_name ?? null,
                'web' => auth()->user()?->name ?? null,
            ],
            'session_info' => [
                'session_id' => $request->getSession()->getId(),
                'ip_address' => $request->ip(),
            ]
        ]);
    }
}
