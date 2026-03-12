<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('triage_sessions', function (Blueprint $table) {
            $table->timestamp('dismissed_at')->nullable()->after('consent_accepted_at');
            $table->index(['user_id', 'dismissed_at', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('triage_sessions', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'dismissed_at', 'created_at']);
            $table->dropColumn('dismissed_at');
        });
    }
};
