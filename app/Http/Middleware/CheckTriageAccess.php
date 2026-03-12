<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckTriageAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user) {
            abort(403);
        }

        $accountType = (string) ($user->account_type ?? '');
        $legacyType = (string) ($user->type ?? '');

        if (
            in_array($accountType, ['hospital', 'company'], true)
            || in_array($legacyType, ['hospital', 'company'], true)
        ) {
            return redirect()->route('facilita-vida.index')
                ->with('status', 'Triagem inteligente disponivel apenas para perfis de paciente/usuario.');
        }

        return $next($request);
    }
}
