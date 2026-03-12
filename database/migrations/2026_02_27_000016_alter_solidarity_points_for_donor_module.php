<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterSolidarityPointsForDonorModule extends Migration
{
    public function up()
    {
        Schema::table('solidarity_points', function (Blueprint $table) {
            if (!Schema::hasColumn('solidarity_points', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('solidarity_points', 'pontos')) {
                $table->integer('pontos')->default(0)->after('user_id');
            }
            if (!Schema::hasColumn('solidarity_points', 'motivo')) {
                $table->string('motivo', 180)->nullable()->after('pontos');
            }
            if (!Schema::hasColumn('solidarity_points', 'referencia_id')) {
                $table->unsignedBigInteger('referencia_id')->nullable()->after('motivo');
            }
        });
    }

    public function down()
    {
        Schema::table('solidarity_points', function (Blueprint $table) {
            if (Schema::hasColumn('solidarity_points', 'referencia_id')) {
                $table->dropColumn('referencia_id');
            }
            if (Schema::hasColumn('solidarity_points', 'motivo')) {
                $table->dropColumn('motivo');
            }
            if (Schema::hasColumn('solidarity_points', 'pontos')) {
                $table->dropColumn('pontos');
            }
            if (Schema::hasColumn('solidarity_points', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
}
