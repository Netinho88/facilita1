<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArchivedAuditLog extends Model
{
    use HasFactory;

    protected $table = 'archived_audit_logs';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'source_log_id',
        'partition_table',
        'compressed_payload',
        'hash_atual',
        'assinatura_integridade',
        'nivel_risco',
        'original_created_at',
        'archived_at',
    ];

    protected $casts = [
        'original_created_at' => 'datetime',
        'archived_at' => 'datetime',
    ];
}
