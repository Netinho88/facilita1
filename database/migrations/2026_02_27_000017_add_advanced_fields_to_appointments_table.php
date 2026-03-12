<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdvancedFieldsToAppointmentsTable extends Migration
{
    public function up()
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->enum('tipo_consulta', ['presencial', 'teleconsulta'])->default('presencial')->after('specialist_id');
            $table->decimal('preco', 12, 2)->nullable()->after('tipo_consulta');
            $table->string('comprovante_pagamento')->nullable()->after('preco');
            $table->text('observacoes')->nullable()->after('motivo');
            $table->json('anexos')->nullable()->after('observacoes');
        });
    }

    public function down()
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_consulta',
                'preco',
                'comprovante_pagamento',
                'observacoes',
                'anexos',
            ]);
        });
    }
}
