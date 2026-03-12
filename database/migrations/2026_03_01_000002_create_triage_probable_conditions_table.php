<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTriageProbableConditionsTable extends Migration
{
    public function up()
    {
        Schema::create('triage_probable_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('triage_session_id')->constrained('triage_sessions')->restrictOnDelete();
            $table->string('condition_name', 140);
            $table->decimal('probability', 5, 2);
            $table->timestamps();

            $table->index(['triage_session_id', 'probability']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('triage_probable_conditions');
    }
}
