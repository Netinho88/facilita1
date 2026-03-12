<?php

namespace App\Console\Commands;

use App\Models\AuditCoreSetting;
use App\Services\AuditCore\AuditIntegrityValidator;
use Illuminate\Console\Command;

class AuditValidateIntegrityCommand extends Command
{
    protected $signature = 'audit:validate-chain';
    protected $description = 'Valida integridade criptografica da cadeia de auditoria.';

    public function handle(AuditIntegrityValidator $validator): int
    {
        $settings = AuditCoreSetting::query()->first();
        if (!$settings || !$settings->enabled || !$settings->auto_integrity_verification) {
            $this->info('Verificacao automatica desativada.');
            return self::SUCCESS;
        }

        $result = $validator->validateAuditChain();
        $this->info('Logs verificados: '.$result['checked']);

        if (!$result['ok']) {
            $this->error('Falhas encontradas: '.count($result['errors']));
            return self::FAILURE;
        }

        $this->info('Integridade validada com sucesso.');
        return self::SUCCESS;
    }
}
