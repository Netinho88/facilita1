<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RefactorTeleconsultationsForAdvancedFlow extends Migration
{
    public function up()
    {
        Schema::table('teleconsultations', function (Blueprint $table) {
            $table->foreignId('appointment_id')->nullable()->after('id')->constrained('appointments')->nullOnDelete();
            $table->string('token_acesso', 120)->nullable()->after('link_sessao');
            $table->timestamp('sala_iniciada_em')->nullable()->after('token_acesso');
            $table->timestamp('sala_finalizada_em')->nullable()->after('sala_iniciada_em');
            $table->index('token_acesso');
        });
    }

    public function down()
    {
        Schema::table('teleconsultations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('appointment_id');
            $table->dropIndex(['token_acesso']);
            $table->dropColumn([
                'token_acesso',
                'sala_iniciada_em',
                'sala_finalizada_em',
            ]);
        });
    }
}
