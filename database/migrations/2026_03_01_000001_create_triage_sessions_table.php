<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTriageSessionsTable extends Migration
{
    public function up()
    {
        Schema::create('triage_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('idade');
            $table->string('sexo', 20);
            $table->string('localizacao', 120)->nullable();
            $table->longText('sintomas_json');
            $table->decimal('risk_score', 5, 2);
            $table->enum('urgency_level', ['baixo', 'moderado', 'alto', 'emergencia']);
            $table->string('recommended_specialty', 120)->nullable();
            $table->decimal('confidence_score', 5, 2);
            $table->string('ai_provider', 80);
            $table->string('ai_model_version', 80)->nullable();
            $table->timestamp('consent_accepted_at');
            $table->timestamps();

            $table->index(['urgency_level', 'created_at']);
            $table->index(['localizacao', 'created_at']);
            $table->index('ai_provider');
        });
    }

    public function down()
    {
        Schema::dropIfExists('triage_sessions');
    }
}
