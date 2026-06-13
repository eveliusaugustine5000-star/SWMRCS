<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
public function handle($request, Closure $next, ...$roles)
{
    if (!auth()->check()) {
        return redirect('/login');
    }

    $user = auth()->user();

    if (in_array($user->role, $roles)) {
        return $next($request);
    }

    // IMPORTANT: usi-redirect login (huleta loop)
    return redirect('/dashboard');
}
}