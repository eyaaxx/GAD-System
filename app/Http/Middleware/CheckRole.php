<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|array  $roles  Role name(s) to allow
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('guest.homepage');
        }

        $roles = is_array($roles) ? $roles : [$roles];

        if (!in_array($user->role->role_name, $roles)) {
            abort(403, 'Unauthorized: You do not have permission to access.');
        }

        return $next($request);
    }
}
