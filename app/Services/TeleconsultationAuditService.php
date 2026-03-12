<?php

namespace App\Services;

use App\Models\FacilitaVida\Teleconsultation;
use App\Models\User;
use App\Services\AuditCore\AuditLoggerService;
use Illuminate\Http\Request;

class TeleconsultationAuditService
{
    public function __construct(private AuditLoggerService $auditLoggerService)
    {
    }

    public function log(Request $request, string $action, Teleconsultation $teleconsultation, string $risk = 'alto', array $summary = []): void
    {
        $user = $request->user();
        $this->auditLoggerService->log([
            'modulo' => 'teleconsulta',
            'entidade_tipo' => 'teleconsultation',
            'entidade_id' => (string) $teleconsultation->id,
            'acao' => $action,
            'usuario_id' => $user?->id,
            'perfil_usuario' => $this->profile($user),
            'hospital_id' => $teleconsultation->hospital_id,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'payload_resumo' => array_merge([
                'workflow_status' => $teleconsultation->workflow_status,
                'payment_status' => $teleconsultation->payment_status,
                'provider' => $teleconsultation->video_provider,
            ], $summary),
            'payload_full' => $summary,
            'nivel_risco' => $risk,
        ]);
    }

    private function profile(?User $user): ?string
    {
        if (!$user) {
            return null;
        }
        if ($user->is_admin) {
            return 'admin';
        }
        if ($user->isHospital()) {
            return 'hospital';
        }
        return (string) ($user->account_type ?: $user->type ?: 'user');
    }
}

