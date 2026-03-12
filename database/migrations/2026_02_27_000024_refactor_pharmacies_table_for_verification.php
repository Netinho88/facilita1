<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RefactorPharmaciesTableForVerification extends Migration
{
    public function up()
    {
        Schema::table('pharmacies', function (Blueprint $table) {
            if (Schema::hasColumn('pharmacies', 'hospital_id')) {
                $table->dropConstrainedForeignId('hospital_id');
            }

            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
            $table->string('nome_oficial')->nullable()->after('user_id');
            $table->string('nif', 30)->nullable()->after('nome_oficial');
            $table->string('provincia')->nullable()->after('nif');
            $table->string('municipio')->nullable()->after('provincia');
            $table->string('bairro')->nullable()->after('municipio');
            $table->string('endereco')->nullable()->after('bairro');
            $table->decimal('latitude', 10, 7)->nullable()->after('endereco');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->enum('status', ['pendente', 'aprovado'])->default('pendente')->after('longitude');

            $table->index('status');
            $table->unique('user_id');
            $table->unique('nif');
        });
    }

    public function down()
    {
        Schema::table('pharmacies', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
            $table->dropUnique(['nif']);
            $table->dropIndex(['status']);
            $table->dropColumn([
                'user_id',
                'nome_oficial',
                'nif',
                'provincia',
                'municipio',
                'bairro',
                'endereco',
                'latitude',
                'longitude',
                'status',
            ]);
            $table->foreignId('hospital_id')->nullable()->constrained('hospitals')->nullOnDelete();
        });
    }
}
