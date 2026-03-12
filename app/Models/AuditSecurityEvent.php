<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditSecurityEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo_evento',
        'log_id_afetado',
        'usuario_detectado',
        'acao_tomada',
        'meta',
        'data',
    ];

    protected $casts = [
        'meta' => 'array',
        'data' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'usuario_detectado');
    }
}
