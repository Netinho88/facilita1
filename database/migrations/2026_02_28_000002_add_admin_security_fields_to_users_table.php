<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('admin_key_hash')->nullable()->after('admin_level');
            $table->string('admin_2fa_method', 20)->nullable()->after('admin_key_hash');
            $table->string('admin_2fa_secret')->nullable()->after('admin_2fa_method');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'admin_key_hash',
                'admin_2fa_method',
                'admin_2fa_secret',
            ]);
        });
    }
};

