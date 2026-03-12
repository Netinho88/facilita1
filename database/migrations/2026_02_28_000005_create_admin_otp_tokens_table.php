<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_otp_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->string('purpose', 60);
            $table->string('token', 80)->unique();
            $table->string('code_hash');
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->ipAddress('ip')->nullable();
            $table->timestamps();
            $table->index(['admin_id', 'purpose']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_otp_tokens');
    }
};

