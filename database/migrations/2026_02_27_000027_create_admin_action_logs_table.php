<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminActionLogsTable extends Migration
{
    public function up()
    {
        Schema::create('admin_action_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->string('modulo', 80);
            $table->string('acao', 120);
            $table->string('entidade', 80)->nullable();
            $table->unsignedBigInteger('entidade_id')->nullable();
            $table->text('descricao')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['modulo', 'acao']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('admin_action_logs');
    }
}
