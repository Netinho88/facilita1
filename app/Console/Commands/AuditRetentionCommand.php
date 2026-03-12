<?php

namespace App\Console\Commands;

use App\Models\AuditCoreSetting;
use App\Services\AuditCore\AuditRetentionManager;
use Illuminate\Console\Command;

class AuditRetentionCommand extends Command
{
    protected $signature = 'audit:retention';
    protected $description = 'Aplica politicas de retencao da auditoria.';

    public function handle(AuditRetentionManager $retentionManager): int
    {
        $settings = AuditCoreSetting::query()->first();
        if (!$settings || !$settings->enabled) {
            $this->info('Auditoria desativada.');
            return self::SUCCESS;
        }

        $result = $retentionManager->enforce($settings);
        $this->info('Arquivados da ativa: '.$result['archived_from_active']);
        $this->info('Removidos do arquivo: '.$result['purged_archived']);

        return self::SUCCESS;
    }
}
