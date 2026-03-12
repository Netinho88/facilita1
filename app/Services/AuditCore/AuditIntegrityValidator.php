<?php

namespace App\Services\AuditCore;

use App\Models\AuditCoreSetting;
use App\Models\AuditSecurityEvent;
use App\Models\SystemAuditLog;
use App\Models\User;
use App\Services\NotificationService;

class AuditIntegrityValidator
{
    public function __construct(
        private AuditHashChainService $hashChainService,
        private NotificationService $notificationService
    ) {
    }

    public function validateAuditChain(?int $detectedUserId = null): array
    {
        $logs = SystemAuditLog::query()->orderBy('created_at')->orderBy('id')->get();
        $previousHash = AuditHashChainService::GENESIS_HASH;
        $errors = [];

        foreach ($logs as $log) {
            $expectedCurrent = $this->hashChainService->computeCurrentHash([
                'id' => $log->id,
                'modulo' => $log->modulo,
                'entidade_tipo' => $log->entidade_tipo,
                'entidade_id' => $log->entidade_id,
                'acao' => $log->acao,
                'usuario_id' => $log->usuario_id,
                'hospital_id' => $log->hospital_id,
                'payload_hash' => $log->payload_hash,
                'nivel_risco' => $log->nivel_risco,
                'created_at' => (string) $log->created_at,
            ], $previousHash);

            $chainOk = hash_equals((string) $log->hash_anterior, $previousHash)
                && hash_equals((string) $log->hash_atual, $expectedCurrent);
            $signatureOk = $this->hashChainService->signatureMatches((string) $log->hash_atual, (string) $log->assinatura_integridade);

            if (!$chainOk || !$signatureOk) {
                $errors[] = [
                    'log_id' => $log->id,
                    'chain_ok' => $chainOk,
                    'signature_ok' => $signatureOk,
                ];

                $this->registerSecurityEvent($log->id, $detectedUserId, $chainOk, $signatureOk);
            }

            $previousHash = (string) $log->hash_atual;
        }

        return [
            'ok' => empty($errors),
            'checked' => $logs->count(),
            'errors' => $errors,
        ];
    }

    private function registerSecurityEvent(string $logId, ?int $detectedUserId, bool $chainOk, bool $signatureOk): void
    {
        $settings = AuditCoreSetting::query()->first();
        if (!$settings || !$settings->alert_chain_break) {
            return;
        }

        AuditSecurityEvent::create([
            'tipo_evento' => 'audit_chain_violation',
            'log_id_afetado' => $logId,
            'usuario_detectado' => $detectedUserId,
            'acao_tomada' => 'Notificacao de integridade emitida para super admin.',
            'meta' => [
                'chain_ok' => $chainOk,
                'signature_ok' => $signatureOk,
            ],
            'data' => now(),
        ]);

        $superAdmins = User::query()
            ->where('is_admin', true)
            ->where('admin_level', 'super')
            ->get();

        foreach ($superAdmins as $admin) {
            $this->notificationService->notifyInternal(
                $admin,
                'Alerta critico de auditoria',
                'Falha de integridade detectada na cadeia de auditoria.',
                ['log_id' => $logId]
            );
        }
    }
}
