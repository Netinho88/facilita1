<?php

namespace App\Http\Middleware;

use App\Models\FacilitaVida\Teleconsultation;
use Closure;
use Illuminate\Http\Request;

class CheckTeleconsultationAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $teleconsultation = $request->route('teleconsultation');

        if (!$teleconsultation instanceof Teleconsultation || !$user) {
            abort(403, 'Acesso negado a teleconsulta.');
        }

        if ($teleconsultation->user_id === $user->id) {
            return $next($request);
        }

        if ($user->isHospitalApproved() && $user->hospital && $user->hospital->id === $teleconsultation->hospital_id) {
            return $next($request);
        }

        if ($user->isHospitalApproved() && $user->hospital) {
            $specialistId = optional($teleconsultation->appointment)->specialist_id ?? $teleconsultation->specialist_id;
            if ($specialistId) {
                $isFromHospital = $user->hospital->specialists()->where('id', $specialistId)->exists();
                if ($isFromHospital) {
                    return $next($request);
                }
            }
        }

        abort(403, 'Acesso negado a teleconsulta.');
    }
}
