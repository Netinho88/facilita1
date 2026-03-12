<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class SystemAuditLog extends Model
{
    use HasFactory;

    protected $table = 'system_audit_logs';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'modulo',
        'entidade_tipo',
        'entidade_id',
        'acao',
        'usuario_id',
        'perfil_usuario',
        'hospital_id',
        'ip',
        'user_agent',
        'payload_resumo',
        'payload_hash',
        'hash_anterior',
        'hash_atual',
        'assinatura_integridade',
        'nivel_risco',
        'created_at',
    ];

    protected $casts = [
        'payload_resumo' => 'array',
        'created_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::updating(function () {
            throw new RuntimeException('SystemAuditLog e imutavel: UPDATE nao permitido.');
        });

        static::deleting(function () {
            throw new RuntimeException('SystemAuditLog e imutavel: DELETE nao permitido.');
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
