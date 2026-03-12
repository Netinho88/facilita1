<?php

namespace App\Models\FacilitaVida;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use RuntimeException;

class TriageSession extends Model
{
    use HasFactory;

    protected $table = 'triage_sessions';

    protected $fillable = [
        'user_id',
        'idade',
        'sexo',
        'localizacao',
        'sintomas_json',
        'descricao_livre',
        'risk_score',
        'urgency_level',
        'recommended_specialty',
        'explanation_text',
        'confidence_score',
        'ai_provider',
        'ai_model',
        'ai_model_version',
        'response_time_ms',
        'ai_confidence_score',
        'ai_payload_hash',
        'consent_accepted_at',
        'dismissed_at',
    ];

    protected $casts = [
        'risk_score' => 'float',
        'confidence_score' => 'float',
        'ai_confidence_score' => 'float',
        'consent_accepted_at' => 'datetime',
        'dismissed_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::deleting(function () {
            throw new RuntimeException('TriageSession nao pode ser removida por requisito de auditoria.');
        });
    }

    public function setSintomasJsonAttribute($value): void
    {
        $payload = is_string($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE);
        $this->attributes['sintomas_json'] = Crypt::encryptString($payload ?: '{}');
    }

    public function getSintomasJsonAttribute($value): array
    {
        if (!$value) {
            return [];
        }

        try {
            $decoded = json_decode(Crypt::decryptString($value), true);
            return is_array($decoded) ? $decoded : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function probableConditions()
    {
        return $this->hasMany(TriageProbableCondition::class, 'triage_session_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(TriageAuditLog::class, 'session_id');
    }
}
