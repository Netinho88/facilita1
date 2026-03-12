<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('account_type', 'pharmacy')
            ->update([
                'account_type' => 'company',
                'type' => 'company',
                'category' => DB::raw("COALESCE(category, 'Farmacia')"),
            ]);

        if (!Schema::hasTable('hospital_pharmacies')) {
            Schema::create('hospital_pharmacies', function (Blueprint $table) {
                $table->id();
                $table->foreignId('hospital_id')->constrained('hospitals')->cascadeOnDelete();
                $table->string('nome');
                $table->string('responsavel_nome');
                $table->string('telefone', 30);
                $table->boolean('ativo')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('hospital_medications')) {
            Schema::create('hospital_medications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('hospital_pharmacy_id')->constrained('hospital_pharmacies')->cascadeOnDelete();
                $table->string('nome_medicamento');
                $table->text('descricao')->nullable();
                $table->integer('quantidade_disponivel')->default(0);
                $table->decimal('preco', 12, 2)->nullable();
                $table->boolean('exige_receita')->default(true);
                $table->boolean('ativo')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('prescriptions') && !Schema::hasColumn('prescriptions', 'hospital_pharmacy_id')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->foreignId('hospital_pharmacy_id')
                    ->nullable()
                    ->after('hospital_id')
                    ->constrained('hospital_pharmacies')
                    ->nullOnDelete();
            });
        }

        if (!Schema::hasTable('prescription_validations')) {
            Schema::create('prescription_validations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('prescription_id')->constrained('prescriptions')->cascadeOnDelete();
                $table->foreignId('hospital_pharmacy_id')->constrained('hospital_pharmacies')->cascadeOnDelete();
                $table->foreignId('validado_por')->constrained('users')->cascadeOnDelete();
                $table->enum('status', ['validada', 'recusada'])->default('validada');
                $table->timestamp('data_validacao')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('prescription_logs')) {
            Schema::drop('prescription_logs');
        }

        if (Schema::hasTable('pharmacies')) {
            Schema::drop('pharmacies');
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('pharmacies')) {
            Schema::create('pharmacies', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('nome_oficial');
                $table->string('nif', 30)->unique();
                $table->string('documento_path')->nullable();
                $table->string('provincia', 120);
                $table->string('municipio', 120);
                $table->string('bairro', 120)->nullable();
                $table->string('endereco');
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->string('status', 20)->default('pendente');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('prescription_logs')) {
            Schema::create('prescription_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('prescription_id')->constrained('prescriptions')->cascadeOnDelete();
                $table->foreignId('pharmacy_id')->constrained('pharmacies')->cascadeOnDelete();
                $table->string('status', 20);
                $table->timestamp('data_utilizacao')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('prescription_validations')) {
            Schema::drop('prescription_validations');
        }

        if (Schema::hasTable('prescriptions') && Schema::hasColumn('prescriptions', 'hospital_pharmacy_id')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->dropConstrainedForeignId('hospital_pharmacy_id');
            });
        }

        if (Schema::hasTable('hospital_medications')) {
            Schema::drop('hospital_medications');
        }

        if (Schema::hasTable('hospital_pharmacies')) {
            Schema::drop('hospital_pharmacies');
        }

        DB::table('users')
            ->where('type', 'company')
            ->where('category', 'Farmacia')
            ->update([
                'type' => 'pharmacy',
                'account_type' => 'pharmacy',
            ]);
    }
};
