<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTeleconsultationControlsToHospitals extends Migration
{
    public function up()
    {
        Schema::table('hospitals', function (Blueprint $table) {
            $table->boolean('teleconsulta_ativa')->default(true)->after('aceita_seguro');
            $table->decimal('teleconsulta_preco', 12, 2)->nullable()->after('teleconsulta_ativa');
            $table->unsignedSmallInteger('teleconsulta_duracao_minutos')->default(45)->after('teleconsulta_preco');
            $table->string('teleconsulta_video_provider', 80)->nullable()->after('teleconsulta_duracao_minutos');
        });
    }

    public function down()
    {
        Schema::table('hospitals', function (Blueprint $table) {
            $table->dropColumn([
                'teleconsulta_ativa',
                'teleconsulta_preco',
                'teleconsulta_duracao_minutos',
                'teleconsulta_video_provider',
            ]);
        });
    }
}

