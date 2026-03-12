<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            abort(403);
        }

        // Bootstrap: if no admin exists yet, allow first setup access.
        $hasAdmin = User::where('is_admin', true)->exists();
        if (!$hasAdmin || $user->is_admin) {
            return $next($request);
        }

        abort(403, 'Acesso restrito ao administrador.');
    }
}
