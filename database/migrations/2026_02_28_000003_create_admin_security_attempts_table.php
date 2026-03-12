<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_security_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->string('tentativa_tipo', 40);
            $table->unsignedInteger('tentativas')->default(0);
            $table->timestamp('ultimo_erro_at')->nullable();
            $table->timestamps();
            $table->unique(['admin_id', 'tentativa_tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_security_attempts');
    }
};

