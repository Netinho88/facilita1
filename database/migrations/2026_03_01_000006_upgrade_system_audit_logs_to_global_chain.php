<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('system_audit_logs') && !Schema::hasTable('system_audit_logs_legacy')) {
            Schema::rename('system_audit_logs', 'system_audit_logs_legacy');
        }

        Schema::create('system_audit_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('modulo', 60);
            $table->string('entidade_tipo', 80)->nullable();
            $table->string('entidade_id', 64)->nullable();
            $table->string('acao', 120);
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('perfil_usuario', 40)->nullable();
            $table->foreignId('hospital_id')->nullable()->constrained('hospitals')->nullOnDelete();
            $table->ipAddress('ip')->nullable();
            $table->text('user_agent')->nullable();
            $table->json('payload_resumo')->nullable();
            $table->char('payload_hash', 64)->nullable();
            $table->char('hash_anterior', 64)->nullable();
            $table->char('hash_atual', 64);
            $table->char('assinatura_integridade', 64);
            $table->enum('nivel_risco', ['baixo', 'medio', 'alto', 'critico'])->default('medio');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['modulo', 'acao']);
            $table->index(['nivel_risco', 'created_at']);
            $table->index('usuario_id');
            $table->index('hospital_id');
        });

        Schema::create('archived_audit_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('source_log_id')->nullable();
            $table->string('partition_table', 80)->nullable();
            $table->longText('compressed_payload');
            $table->char('hash_atual', 64);
            $table->char('assinatura_integridade', 64);
            $table->enum('nivel_risco', ['baixo', 'medio', 'alto', 'critico'])->default('medio');
            $table->timestamp('original_created_at');
            $table->timestamp('archived_at')->useCurrent();

            $table->index(['nivel_risco', 'original_created_at']);
        });

        Schema::create('audit_security_events', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_evento', 120);
            $table->uuid('log_id_afetado')->nullable();
            $table->foreignId('usuario_detectado')->nullable()->constrained('users')->nullOnDelete();
            $table->text('acao_tomada')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('data')->useCurrent();
            $table->timestamps();

            $table->index(['tipo_evento', 'data']);
        });

        Schema::create('audit_core_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('enabled')->default(true);
            $table->enum('min_risk_level', ['baixo', 'medio', 'alto', 'critico'])->default('baixo');
            $table->unsignedInteger('active_retention_days')->default(90);
            $table->unsignedInteger('archive_after_days')->default(365);
            $table->boolean('auto_integrity_verification')->default(true);
            $table->boolean('alert_chain_break')->default(true);
            $table->boolean('encrypted_export_enabled')->default(true);
            $table->unsignedInteger('retention_low_days')->default(365);
            $table->unsignedInteger('retention_medium_days')->default(730);
            $table->unsignedInteger('retention_high_days')->default(1825);
            $table->boolean('retention_critical_permanent')->default(true);
            $table->timestamps();
        });

        DB::table('audit_core_settings')->insert([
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
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (DB::getDriverName() === 'mysql') {
            DB::unprepared('
                CREATE TRIGGER trg_system_audit_logs_no_update
                BEFORE UPDATE ON system_audit_logs
                FOR EACH ROW
                BEGIN
                    IF IFNULL(@audit_maintenance, 0) = 0 THEN
                        SIGNAL SQLSTATE "45000" SET MESSAGE_TEXT = "UPDATE not allowed on system_audit_logs";
                    END IF;
                END
            ');
            DB::unprepared('
                CREATE TRIGGER trg_system_audit_logs_no_delete
                BEFORE DELETE ON system_audit_logs
                FOR EACH ROW
                BEGIN
                    IF IFNULL(@audit_maintenance, 0) = 0 THEN
                        SIGNAL SQLSTATE "45000" SET MESSAGE_TEXT = "DELETE not allowed on system_audit_logs";
                    END IF;
                END
            ');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_system_audit_logs_no_update');
            DB::unprepared('DROP TRIGGER IF EXISTS trg_system_audit_logs_no_delete');
        }

        Schema::dropIfExists('audit_core_settings');
        Schema::dropIfExists('audit_security_events');
        Schema::dropIfExists('archived_audit_logs');
        Schema::dropIfExists('system_audit_logs');

        if (Schema::hasTable('system_audit_logs_legacy')) {
            Schema::rename('system_audit_logs_legacy', 'system_audit_logs');
        }
    }
};
