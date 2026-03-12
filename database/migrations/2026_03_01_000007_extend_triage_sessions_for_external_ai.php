<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('triage_sessions', function (Blueprint $table) {
            $table->text('descricao_livre')->nullable()->after('sintomas_json');
            $table->string('ai_model', 120)->nullable()->after('ai_provider');
            $table->unsignedInteger('response_time_ms')->nullable()->after('ai_model');
            $table->decimal('ai_confidence_score', 5, 2)->nullable()->after('response_time_ms');
            $table->char('ai_payload_hash', 64)->nullable()->after('ai_confidence_score');
        });
    }

    public function down(): void
    {
        Schema::table('triage_sessions', function (Blueprint $table) {
            $table->dropColumn([
                'descricao_livre',
                'ai_model',
                'response_time_ms',
                'ai_confidence_score',
                'ai_payload_hash',
            ]);
        });
    }
};
