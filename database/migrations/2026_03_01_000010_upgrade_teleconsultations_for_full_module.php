<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpgradeTeleconsultationsForFullModule extends Migration
{
    public function up()
    {
        Schema::table('teleconsultations', function (Blueprint $table) {
            $table->enum('workflow_status', ['agendada', 'confirmada', 'em_andamento', 'concluida', 'cancelada'])
                ->default('agendada')
                ->after('status');
            $table->string('video_provider', 80)->nullable()->after('workflow_status');
            $table->string('provider_room_id', 120)->nullable()->after('video_provider');
            $table->text('video_session_url')->nullable()->after('provider_room_id');
            $table->string('room_token', 128)->nullable()->after('video_session_url');
            $table->timestamp('room_token_expires_at')->nullable()->after('room_token');
            $table->timestamp('room_expires_at')->nullable()->after('room_token_expires_at');
            $table->timestamp('access_last_at')->nullable()->after('room_expires_at');
            $table->boolean('payment_required')->default(false)->after('access_last_at');
            $table->enum('payment_status', ['nao_aplicavel', 'pendente', 'confirmado', 'falhado', 'reembolsado'])
                ->default('nao_aplicavel')
                ->after('payment_required');
            $table->decimal('payment_amount', 12, 2)->nullable()->after('payment_status');
            $table->text('medical_summary')->nullable()->after('payment_amount');
            $table->string('prescription_hash', 64)->nullable()->after('medical_summary');
        });

        Schema::create('teleconsultation_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teleconsultation_id')->constrained('teleconsultations')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('message');
            $table->timestamps();
        });

        Schema::create('teleconsultation_access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teleconsultation_id')->constrained('teleconsultations')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event', 80);
            $table->ipAddress('ip')->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('teleconsultation_access_logs');
        Schema::dropIfExists('teleconsultation_messages');

        Schema::table('teleconsultations', function (Blueprint $table) {
            $table->dropColumn([
                'workflow_status',
                'video_provider',
                'provider_room_id',
                'video_session_url',
                'room_token',
                'room_token_expires_at',
                'room_expires_at',
                'access_last_at',
                'payment_required',
                'payment_status',
                'payment_amount',
                'medical_summary',
                'prescription_hash',
            ]);
        });
    }
}

