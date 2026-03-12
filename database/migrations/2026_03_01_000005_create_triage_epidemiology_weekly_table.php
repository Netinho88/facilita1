<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTriageEpidemiologyWeeklyTable extends Migration
{
    public function up()
    {
        Schema::create('triage_epidemiology_weekly', function (Blueprint $table) {
            $table->id();
            $table->date('week_start');
            $table->string('province', 120);
            $table->string('symptom_key', 80);
            $table->unsignedInteger('sessions_count')->default(0);
            $table->unsignedInteger('high_risk_count')->default(0);
            $table->boolean('abnormal_increase')->default(false);
            $table->timestamps();

            $table->unique(['week_start', 'province', 'symptom_key'], 'triage_epi_week_province_symptom_unique');
            $table->index(['province', 'week_start']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('triage_epidemiology_weekly');
    }
}
