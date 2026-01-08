<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (auth()->guard($guard)->check() && $guard === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            
            if (auth()->guard($guard)->check() && $guard === 'vendor') {
                return redirect()->route('vendor.dashboard');
            }
            
            if (auth()->guard($guard)->check() && $guard === null) {
                return redirect()->route('shop.index');
            }
        }

        return $next($request);
    }
}
