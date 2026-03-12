<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddAdminControlsToHospitalsAndPharmacies extends Migration
{
    public function up()
    {
        Schema::table('hospitals', function (Blueprint $table) {
            $table->timestamp('suspenso_ate')->nullable()->after('status');
            $table->text('motivo_suspensao')->nullable()->after('suspenso_ate');
            $table->boolean('bloqueado_permanente')->default(false)->after('motivo_suspensao');
            $table->string('plano_ativo', 40)->nullable()->after('bloqueado_permanente');
            $table->timestamp('plano_expira_em')->nullable()->after('plano_ativo');
        });

        if (Schema::hasTable('pharmacies')) {
            DB::statement("ALTER TABLE pharmacies MODIFY status ENUM('pendente','aprovado','rejeitado','suspenso') NOT NULL DEFAULT 'pendente'");
        }

        Schema::table('pharmacies', function (Blueprint $table) {
            $table->string('documento_path')->nullable()->after('nif');
            $table->timestamp('suspenso_ate')->nullable()->after('status');
            $table->text('motivo_suspensao')->nullable()->after('suspenso_ate');
            $table->boolean('bloqueado_permanente')->default(false)->after('motivo_suspensao');
            $table->string('plano_ativo', 40)->nullable()->after('bloqueado_permanente');
            $table->timestamp('plano_expira_em')->nullable()->after('plano_ativo');
        });
    }

    public function down()
    {
        Schema::table('hospitals', function (Blueprint $table) {
            $table->dropColumn([
                'suspenso_ate',
                'motivo_suspensao',
                'bloqueado_permanente',
                'plano_ativo',
                'plano_expira_em',
            ]);
        });

        Schema::table('pharmacies', function (Blueprint $table) {
            $table->dropColumn([
                'documento_path',
                'suspenso_ate',
                'motivo_suspensao',
                'bloqueado_permanente',
                'plano_ativo',
                'plano_expira_em',
            ]);
        });

        if (Schema::hasTable('pharmacies')) {
            DB::statement("ALTER TABLE pharmacies MODIFY status ENUM('pendente','aprovado') NOT NULL DEFAULT 'pendente'");
        }
    }
}
