<?php

namespace App\Console\Commands;

use App\Models\AuditCoreSetting;
use App\Services\AuditCore\AuditStorageOptimizer;
use Illuminate\Console\Command;

class AuditOptimizeCommand extends Command
{
    protected $signature = 'audit:optimize';
    protected $description = 'Compacta e arquiva logs antigos de auditoria.';

    public function handle(AuditStorageOptimizer $optimizer): int
    {
        $settings = AuditCoreSetting::query()->first();
        if (!$settings || !$settings->enabled) {
            $this->info('Auditoria desativada.');
            return self::SUCCESS;
        }

        $archived = $optimizer->archiveOlderThanDays((int) $settings->active_retention_days);
        $this->info("Logs arquivados: {$archived}");

        return self::SUCCESS;
    }
}
