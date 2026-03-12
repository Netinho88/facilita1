<?php

namespace App\Models\FacilitaVida;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class TriageProbableCondition extends Model
{
    use HasFactory;

    protected $table = 'triage_probable_conditions';

    protected $fillable = [
        'triage_session_id',
        'condition_name',
        'probability',
    ];

    protected $casts = [
        'probability' => 'float',
    ];

    protected static function booted()
    {
        static::deleting(function () {
            throw new RuntimeException('TriageProbableCondition nao pode ser removida por requisito legal.');
        });
    }

    public function session()
    {
        return $this->belongsTo(TriageSession::class, 'triage_session_id');
    }
}
