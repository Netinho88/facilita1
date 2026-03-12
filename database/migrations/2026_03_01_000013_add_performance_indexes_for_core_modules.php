<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPerformanceIndexesForCoreModules extends Migration
{
    public function up()
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->index(['user_id', 'status', 'created_at'], 'idx_appointments_user_status_created');
            $table->index(['hospital_id', 'status', 'data', 'hora'], 'idx_appointments_hospital_status_slot');
        });

        Schema::table('teleconsultations', function (Blueprint $table) {
            $table->index(['user_id', 'workflow_status', 'created_at'], 'idx_teleconsult_user_workflow_created');
            $table->index(['hospital_id', 'workflow_status', 'data'], 'idx_teleconsult_hospital_workflow_data');
            $table->index(['payment_status', 'created_at'], 'idx_teleconsult_payment_created');
        });

        Schema::table('triage_sessions', function (Blueprint $table) {
            $table->index(['user_id', 'created_at'], 'idx_triage_user_created');
            $table->index(['urgency_level', 'created_at'], 'idx_triage_urgency_created');
        });

        Schema::table('system_audit_logs', function (Blueprint $table) {
            $table->index(['usuario_id', 'created_at'], 'idx_audit_user_created');
            $table->index(['modulo', 'nivel_risco', 'created_at'], 'idx_audit_module_risk_created');
        });
    }

    public function down()
    {
        Schema::table('system_audit_logs', function (Blueprint $table) {
            $table->dropIndex('idx_audit_user_created');
            $table->dropIndex('idx_audit_module_risk_created');
        });

        Schema::table('triage_sessions', function (Blueprint $table) {
            $table->dropIndex('idx_triage_user_created');
            $table->dropIndex('idx_triage_urgency_created');
        });

        Schema::table('teleconsultations', function (Blueprint $table) {
            $table->dropIndex('idx_teleconsult_user_workflow_created');
            $table->dropIndex('idx_teleconsult_hospital_workflow_data');
            $table->dropIndex('idx_teleconsult_payment_created');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex('idx_appointments_user_status_created');
            $table->dropIndex('idx_appointments_hospital_status_slot');
        });
    }
}

