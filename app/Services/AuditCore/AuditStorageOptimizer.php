<?php

namespace App\Services\AuditCore;

use App\Models\ArchivedAuditLog;
use App\Models\SystemAuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AuditStorageOptimizer
{
    public function archiveOlderThanDays(int $days, int $limit = 500): int
    {
        $cutoff = now()->subDays(max(1, $days));
        $logs = SystemAuditLog::query()
            ->where('created_at', '<', $cutoff)
            ->where('nivel_risco', '!=', 'critico')
            ->orderBy('created_at')
            ->limit(max(1, $limit))
            ->get();

        if ($logs->isEmpty()) {
            return 0;
        }

        DB::transaction(function () use ($logs) {
            if (DB::getDriverName() === 'mysql') {
                DB::statement('SET @audit_maintenance = 1');
            }

            foreach ($logs as $log) {
                $partitionTable = $this->monthlyPartitionTableName($log->created_at);
                $compressedPayload = gzencode(json_encode([
                    'id' => $log->id,
                    'modulo' => $log->modulo,
                    'acao' => $log->acao,
                    'entidade_tipo' => $log->entidade_tipo,
                    'entidade_id' => $log->entidade_id,
                    'usuario_id' => $log->usuario_id,
                    'perfil_usuario' => $log->perfil_usuario,
                    'hospital_id' => $log->hospital_id,
                    'ip' => $log->ip,
                    'user_agent' => $log->user_agent,
                    'payload_resumo' => $log->payload_resumo,
                    'payload_hash' => $log->payload_hash,
                    'hash_anterior' => $log->hash_anterior,
                    'hash_atual' => $log->hash_atual,
                    'assinatura_integridade' => $log->assinatura_integridade,
                    'nivel_risco' => $log->nivel_risco,
                    'created_at' => (string) $log->created_at,
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 9);

                ArchivedAuditLog::create([
                    'id' => (string) Str::uuid(),
                    'source_log_id' => $log->id,
                    'partition_table' => $partitionTable,
                    'compressed_payload' => base64_encode($compressedPayload ?: ''),
                    'hash_atual' => $log->hash_atual,
                    'assinatura_integridade' => $log->assinatura_integridade,
                    'nivel_risco' => $log->nivel_risco,
                    'original_created_at' => $log->created_at,
                    'archived_at' => now(),
                ]);

                $this->insertIntoMonthlyPartition($partitionTable, $log->id, base64_encode($compressedPayload ?: ''), $log->nivel_risco, $log->created_at);
                DB::table('system_audit_logs')->where('id', $log->id)->delete();
            }

            if (DB::getDriverName() === 'mysql') {
                DB::statement('SET @audit_maintenance = 0');
            }
        });

        return $logs->count();
    }

    private function monthlyPartitionTableName($createdAt): string
    {
        return 'system_audit_logs_'.$createdAt->format('Y_m');
    }

    private function insertIntoMonthlyPartition(string $table, string $sourceLogId, string $compressedPayload, string $risk, $createdAt): void
    {
        if (!Schema::hasTable($table)) {
            Schema::create($table, function ($tableBlueprint) {
                $tableBlueprint->uuid('id')->primary();
                $tableBlueprint->uuid('source_log_id')->nullable();
                $tableBlueprint->longText('compressed_payload');
                $tableBlueprint->enum('nivel_risco', ['baixo', 'medio', 'alto', 'critico'])->default('medio');
                $tableBlueprint->timestamp('original_created_at');
                $tableBlueprint->timestamp('archived_at')->useCurrent();
            });
        }

        DB::table($table)->insert([
            'id' => (string) Str::uuid(),
            'source_log_id' => $sourceLogId,
            'compressed_payload' => $compressedPayload,
            'nivel_risco' => $risk,
            'original_created_at' => $createdAt,
            'archived_at' => now(),
        ]);
    }
}
