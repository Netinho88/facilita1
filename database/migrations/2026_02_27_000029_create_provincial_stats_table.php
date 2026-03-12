<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProvincialStatsTable extends Migration
{
    public function up()
    {
        Schema::create('provincial_stats', function (Blueprint $table) {
            $table->id();
            $table->string('provincia');
            $table->unsignedInteger('doadores_ativos')->default(0);
            $table->unsignedInteger('emergencias_ativas')->default(0);
            $table->decimal('estoque_medio', 10, 2)->default(0);
            $table->decimal('taxa_resposta_emergencia', 8, 2)->default(0);
            $table->decimal('tempo_medio_confirmacao_min', 10, 2)->default(0);
            $table->timestamp('coletado_em')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('provincial_stats');
    }
}
