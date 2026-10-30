<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     * Usage: middleware('role:admin') or middleware('role:customer')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (! in_array($request->user()->role, $roles)) {
            if ($request->user()->isAdmin() && in_array('customer', $roles)) {
                return redirect()->route('admin.dashboard');
            }
            if ($request->user()->isCustomer() && in_array('admin', $roles)) {
                return redirect()->route('dashboard');
            }
            abort(403, 'Akses tidak diizinkan.');
        }

        return $next($request);
    }
}
