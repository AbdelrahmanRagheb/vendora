<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, $guard)
    {
        if ($guard === 'admin') {
            if (auth()->guard('admin')->check()) {
                return $next($request);
            }
            
            if (auth()->check() || auth()->guard('vendor')->check()) {
                auth()->logout();
                if (auth()->guard('vendor')->check()) {
                    auth()->guard('vendor')->logout();
                }
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
            
            return redirect()->route('admin.login')
                ->with('error', 'Admin access required.')
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate, private')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        if ($guard === 'vendor') {
            if (auth()->guard('vendor')->check()) {
                return $next($request);
            }
            
            if (auth()->check() || auth()->guard('admin')->check()) {
                auth()->logout();
                if (auth()->guard('admin')->check()) {
                    auth()->guard('admin')->logout();
                }
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
            
            return redirect()->route('vendor.login')
                ->with('error', 'Vendor access required.')
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate, private')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        return $next($request);
    }
}

