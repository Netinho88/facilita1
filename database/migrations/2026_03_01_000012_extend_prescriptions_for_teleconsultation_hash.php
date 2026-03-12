<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ExtendPrescriptionsForTeleconsultationHash extends Migration
{
    public function up()
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->foreignId('teleconsultation_id')->nullable()->after('appointment_id')->constrained('teleconsultations')->nullOnDelete();
            $table->string('hash_integridade', 64)->nullable()->after('qr_payload');
        });
    }

    public function down()
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('teleconsultation_id');
            $table->dropColumn('hash_integridade');
        });
    }
}

