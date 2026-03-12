<?php

namespace App\Services;

use App\Models\AdminSecurityAttempt;
use App\Services\AuditCore\AuditLoggerService;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminKeyService
{
    public function __construct(private AuditLoggerService $auditLoggerService)
    {
    }

    public function validateFormat(string $plainKey): bool
    {
        if (strlen($plainKey) !== 10) {
            return false;
        }

        if (preg_match('/\s/', $plainKey)) {
            return false;
        }

        $hasUpper = preg_match('/[A-Z]/', $plainKey);
        $hasLower = preg_match('/[a-z]/', $plainKey);
        $hasNumber = preg_match('/[0-9]/', $plainKey);

        return (bool) ($hasUpper && $hasLower && $hasNumber);
    }

    public function setKey(User $admin, string $plainKey): void
    {
        $admin->update([
            'admin_key_hash' => Hash::make($plainKey),
        ]);
    }

    public function verify(User $admin, string $plainKey): bool
    {
        if (empty($admin->admin_key_hash)) {
            return false;
        }

        return Hash::check($plainKey, $admin->admin_key_hash);
    }

    public function registerFailure(User $admin, string $type, ?string $ip = null, ?array $meta = null): int
    {
        $attempt = AdminSecurityAttempt::query()->firstOrCreate(
            ['admin_id' => $admin->id, 'tentativa_tipo' => $type],
            ['tentativas' => 0]
        );

        $attempt->tentativas = (int) $attempt->tentativas + 1;
        $attempt->ultimo_erro_at = now();
        $attempt->save();

        $this->auditLoggerService->log([
            'modulo' => 'seguranca',
            'entidade_tipo' => 'admin_security_attempt',
            'entidade_id' => (string) $attempt->id,
            'acao' => 'admin_security_failure',
            'usuario_id' => $admin->id,
            'perfil_usuario' => 'admin',
            'ip' => $ip,
            'payload_resumo' => [
                'tipo' => $type,
                'meta' => $meta,
                'motivo' => 'Falha de validacao de seguranca',
            ],
            'payload_full' => $meta ?? [],
            'nivel_risco' => 'critico',
        ]);

        return (int) $attempt->tentativas;
    }

    public function clearFailures(User $admin, string $type): void
    {
        AdminSecurityAttempt::query()
            ->where('admin_id', $admin->id)
            ->where('tentativa_tipo', $type)
            ->update([
                'tentativas' => 0,
                'ultimo_erro_at' => null,
            ]);
    }
}
