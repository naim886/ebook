<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Simple admin check: password in session
        if (!session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }
        return $next($request);
    }
}
