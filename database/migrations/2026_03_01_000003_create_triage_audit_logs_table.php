<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTriageAuditLogsTable extends Migration
{
    public function up()
    {
        Schema::create('triage_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('triage_sessions')->restrictOnDelete();
            $table->char('request_payload_hash', 64);
            $table->char('response_payload_hash', 64);
            $table->ipAddress('ip')->nullable();
            $table->unsignedInteger('execution_time_ms');
            $table->string('ai_provider', 80);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['session_id', 'created_at']);
            $table->index('ai_provider');
        });
    }

    public function down()
    {
        Schema::dropIfExists('triage_audit_logs');
    }
}
