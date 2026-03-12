<?php

namespace App\Services\AuditCore;

use App\Models\ArchivedAuditLog;
use App\Models\AuditCoreSetting;
use Illuminate\Support\Facades\DB;

class AuditRetentionManager
{
    public function enforce(AuditCoreSetting $settings): array
    {
        $result = [
            'archived_from_active' => 0,
            'purged_archived' => 0,
        ];

        $optimizer = app(AuditStorageOptimizer::class);
        $result['archived_from_active'] = $optimizer->archiveOlderThanDays((int) $settings->active_retention_days);

        $result['purged_archived'] = $this->purgeArchivedByRisk($settings);

        return $result;
    }

    private function purgeArchivedByRisk(AuditCoreSetting $settings): int
    {
        $purged = 0;
        $map = [
            'baixo' => (int) $settings->retention_low_days,
            'medio' => (int) $settings->retention_medium_days,
            'alto' => (int) $settings->retention_high_days,
        ];

        foreach ($map as $risk => $days) {
            $cutoff = now()->subDays(max(1, $days));
            $count = ArchivedAuditLog::query()
                ->where('nivel_risco', $risk)
                ->where('original_created_at', '<', $cutoff)
                ->count();

            if ($count > 0) {
                DB::table('archived_audit_logs')
                    ->where('nivel_risco', $risk)
                    ->where('original_created_at', '<', $cutoff)
                    ->delete();
                $purged += $count;
            }
        }

        if (!$settings->retention_critical_permanent) {
            $cutoffCritical = now()->subDays((int) $settings->retention_high_days);
            $count = ArchivedAuditLog::query()
                ->where('nivel_risco', 'critico')
                ->where('original_created_at', '<', $cutoffCritical)
                ->count();

            if ($count > 0) {
                DB::table('archived_audit_logs')
                    ->where('nivel_risco', 'critico')
                    ->where('original_created_at', '<', $cutoffCritical)
                    ->delete();
                $purged += $count;
            }
        }

        return $purged;
    }
}
