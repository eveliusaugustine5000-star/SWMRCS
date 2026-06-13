<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckMustChangePassword
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        
        // Check if user needs to change password
        if ($user && $user->must_change_password == true && $user->role == 'customer') {
            // Allow access only to change password page
            $allowedRoutes = ['password.change', 'password.update'];
            
            if (!in_array($request->route()->getName(), $allowedRoutes)) {
                return redirect()->route('password.change')
                    ->with('warning', 'You must change your password before continuing.');
            }
        }
        
        return $next($request);
    }
}