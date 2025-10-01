<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $roles  // Rôles acceptés, séparés par "|"
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $roles = explode('|', $roles);

        if (!in_array(Auth::user()->role, $roles)) {
            abort(403, "Accès interdit : vous n'avez pas le rôle requis.");
        }

        return $next($request);
    }
}

