<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('usuario_afetado_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('valor', 12, 2)->nullable();
            $table->ipAddress('ip')->nullable();
            $table->string('status', 20);
            $table->string('motivo', 255)->nullable();
            $table->string('acao', 80)->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_audit_logs');
    }
};

