<?php

namespace App\Models\FacilitaVida;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class TriageEpidemiologyWeekly extends Model
{
    use HasFactory;

    protected $table = 'triage_epidemiology_weekly';

    protected $fillable = [
        'week_start',
        'province',
        'symptom_key',
        'sessions_count',
        'high_risk_count',
        'abnormal_increase',
    ];

    protected $casts = [
        'week_start' => 'date',
        'abnormal_increase' => 'boolean',
    ];

    protected static function booted()
    {
        static::deleting(function () {
            throw new RuntimeException('Dados epidemiologicos nao devem ser removidos manualmente.');
        });
    }
}
