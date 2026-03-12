<?php

namespace App\Models\FacilitaVida;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class TriageAuditLog extends Model
{
    use HasFactory;

    protected $table = 'triage_audit_logs';

    public $timestamps = false;

    protected $fillable = [
        'session_id',
        'request_payload_hash',
        'response_payload_hash',
        'ip',
        'execution_time_ms',
        'ai_provider',
        'created_at',
    ];

    protected static function booted()
    {
        static::updating(function () {
            throw new RuntimeException('TriageAuditLog e imutavel.');
        });

        static::deleting(function () {
            throw new RuntimeException('TriageAuditLog nao pode ser removido.');
        });
    }

    public function session()
    {
        return $this->belongsTo(TriageSession::class, 'session_id');
    }
}
