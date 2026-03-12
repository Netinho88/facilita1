<?php

namespace App\Services\AuditCore;

use App\Models\AuditCoreSetting;
use App\Models\SystemAuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AuditLoggerService
{
    public function __construct(private AuditHashChainService $hashChainService)
    {
    }

    public function log(array $data): ?SystemAuditLog
    {
        $settings = $this->settings();
        if (!$settings->enabled) {
            return null;
        }

        $risk = (string) ($data['nivel_risco'] ?? 'medio');
        if (!$this->passesRiskThreshold($risk, (string) $settings->min_risk_level)) {
            return null;
        }

        $logPayload = [
            'id' => (string) Str::uuid(),
            'modulo' => (string) ($data['modulo'] ?? 'sistema'),
            'entidade_tipo' => $this->nullableString($data['entidade_tipo'] ?? null),
            'entidade_id' => $this->nullableString($data['entidade_id'] ?? null),
            'acao' => (string) ($data['acao'] ?? 'acao_desconhecida'),
            'usuario_id' => $data['usuario_id'] ?? null,
            'perfil_usuario' => $this->nullableString($data['perfil_usuario'] ?? null),
            'hospital_id' => $data['hospital_id'] ?? null,
            'ip' => $this->nullableString($data['ip'] ?? null),
            'user_agent' => $this->nullableString($data['user_agent'] ?? null),
            'payload_resumo' => $this->compactSummary((array) ($data['payload_resumo'] ?? [])),
            'payload_hash' => $this->payloadHash((array) ($data['payload_full'] ?? [])),
            'nivel_risco' => in_array($risk, ['baixo', 'medio', 'alto', 'critico'], true) ? $risk : 'medio',
            'created_at' => now(),
        ];

        return $this->hashChainService->withLockedPreviousHash(function (string $previousHash) use ($logPayload) {
            $hashBase = [
                'id' => $logPayload['id'],
                'modulo' => $logPayload['modulo'],
                'entidade_tipo' => $logPayload['entidade_tipo'],
                'entidade_id' => $logPayload['entidade_id'],
                'acao' => $logPayload['acao'],
                'usuario_id' => $logPayload['usuario_id'],
                'hospital_id' => $logPayload['hospital_id'],
                'payload_hash' => $logPayload['payload_hash'],
                'nivel_risco' => $logPayload['nivel_risco'],
                'created_at' => (string) $logPayload['created_at'],
            ];

            $currentHash = $this->hashChainService->computeCurrentHash($hashBase, $previousHash);
            $signature = $this->hashChainService->signHash($currentHash);

            return SystemAuditLog::create(array_merge($logPayload, [
                'hash_anterior' => $previousHash,
                'hash_atual' => $currentHash,
                'assinatura_integridade' => $signature,
            ]));
        });
    }

    public function logFromRequest(
        Request $request,
        string $modulo,
        string $acao,
        string $nivelRisco = 'medio',
        ?string $entidadeTipo = null,
        $entidadeId = null,
        array $beforeAfter = []
    ): ?SystemAuditLog {
        $user = $request->user();

        return $this->log([
            'modulo' => $modulo,
            'entidade_tipo' => $entidadeTipo,
            'entidade_id' => $entidadeId !== null ? (string) $entidadeId : null,
            'acao' => $acao,
            'usuario_id' => $user?->id,
            'perfil_usuario' => $this->profileFromUser($user),
            'hospital_id' => $user && method_exists($user, 'isHospital') && $user->isHospital() ? optional($user->hospital)->id : null,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'payload_resumo' => [
                'route' => optional($request->route())->getName(),
                'method' => $request->method(),
                'path' => $request->path(),
                'inputs' => $this->sanitizedInputs($request->all()),
                'diff' => $beforeAfter,
            ],
            'payload_full' => $request->all(),
            'nivel_risco' => $nivelRisco,
        ]);
    }

    private function settings(): AuditCoreSetting
    {
        return AuditCoreSetting::query()->firstOrCreate([], [
            'enabled' => true,
            'min_risk_level' => 'baixo',
            'active_retention_days' => 90,
            'archive_after_days' => 365,
            'auto_integrity_verification' => true,
            'alert_chain_break' => true,
            'encrypted_export_enabled' => true,
            'retention_low_days' => 365,
            'retention_medium_days' => 730,
            'retention_high_days' => 1825,
            'retention_critical_permanent' => true,
        ]);
    }

    private function passesRiskThreshold(string $risk, string $threshold): bool
    {
        $levels = ['baixo' => 1, 'medio' => 2, 'alto' => 3, 'critico' => 4];
        return ($levels[$risk] ?? 2) >= ($levels[$threshold] ?? 1);
    }

    private function profileFromUser(?User $user): ?string
    {
        if (!$user) {
            return null;
        }
        if ($user->is_admin) {
            return 'admin';
        }
        if (method_exists($user, 'isHospital') && $user->isHospital()) {
            return 'hospital';
        }
        return (string) ($user->account_type ?: $user->type ?: 'user');
    }

    private function sanitizedInputs(array $inputs): array
    {
        $redactedKeys = ['password', 'password_confirmation', 'admin_password', 'admin_key', 'two_factor_code', 'otp_code'];
        foreach ($redactedKeys as $key) {
            if (array_key_exists($key, $inputs)) {
                $inputs[$key] = '[redacted]';
            }
        }
        return $inputs;
    }

    private function compactSummary(array $summary): array
    {
        unset($summary['files'], $summary['headers']);
        return $summary;
    }

    private function payloadHash(array $fullPayload): string
    {
        $encoded = json_encode($this->normalizeForHash($fullPayload), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return hash('sha256', $encoded ?: '{}');
    }

    private function nullableString($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim((string) $value);
        return $trimmed === '' ? null : $trimmed;
    }

    private function normalizeForHash($value)
    {
        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $value[$key] = $this->normalizeForHash($item);
            }
            return $value;
        }

        if (is_object($value)) {
            if (method_exists($value, '__toString')) {
                return (string) $value;
            }
            return ['object' => get_class($value)];
        }

        return $value;
    }
}
