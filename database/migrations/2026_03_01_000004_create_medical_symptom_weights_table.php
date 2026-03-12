<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMedicalSymptomWeightsTable extends Migration
{
    public function up()
    {
        Schema::create('medical_symptom_weights', function (Blueprint $table) {
            $table->id();
            $table->string('symptom_key', 80)->unique();
            $table->string('label', 120);
            $table->enum('category', ['sintoma_principal', 'red_flag', 'fator_risco', 'tempo_evolucao', 'intensidade']);
            $table->decimal('weight', 6, 2)->default(0);
            $table->json('meta')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index(['category', 'active']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('medical_symptom_weights');
    }
}
