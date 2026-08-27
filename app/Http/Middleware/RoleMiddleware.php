<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Check if the user is logged in
        if (!auth()->check()) {
            return redirect('/login');
        }

        // Get the logged-in user's role
        $userRole = auth()->user()->role;

        // Check whether the user's role is allowed
        if (!in_array($userRole, $roles)) {
            abort(403);
        }

        // User is allowed to continue
        return $next($request);
    }
}