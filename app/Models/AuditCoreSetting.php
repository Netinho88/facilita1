<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditCoreSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'enabled',
        'min_risk_level',
        'active_retention_days',
        'archive_after_days',
        'auto_integrity_verification',
        'alert_chain_break',
        'encrypted_export_enabled',
        'retention_low_days',
        'retention_medium_days',
        'retention_high_days',
        'retention_critical_permanent',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'auto_integrity_verification' => 'boolean',
        'alert_chain_break' => 'boolean',
        'encrypted_export_enabled' => 'boolean',
        'retention_critical_permanent' => 'boolean',
    ];
}
