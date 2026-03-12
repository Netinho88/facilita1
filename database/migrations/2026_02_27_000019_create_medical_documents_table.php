<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMedicalDocumentsTable extends Migration
{
    public function up()
    {
        Schema::create('medical_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('appointment_id')->constrained('appointments')->cascadeOnDelete();
            $table->enum('tipo', ['exame', 'receita', 'laudo']);
            $table->string('arquivo_path');
            $table->enum('enviado_por', ['user', 'hospital']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('medical_documents');
    }
}
