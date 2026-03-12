<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFacilitaVidaSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('facilita_vida_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('limite_doacao_dias')->default(90);
            $table->unsignedInteger('limite_estoque_baixo')->default(10);
            $table->unsignedInteger('pontos_perfil_completo')->default(10);
            $table->unsignedInteger('pontos_grupo_visivel')->default(20);
            $table->unsignedInteger('pontos_responder_emergencia')->default(50);
            $table->unsignedInteger('pontos_doacao_confirmada')->default(100);
            $table->boolean('ativar_notificacoes')->default(true);
            $table->boolean('ativar_teleconsulta')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('facilita_vida_settings');
    }
}
