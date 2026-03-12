<?php

namespace App\Models\FacilitaVida;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teleconsultation extends Model
{
    use HasFactory;

    protected $table = 'teleconsultations';

    protected $fillable = [
        'appointment_id',
        'user_id',
        'hospital_id',
        'specialist_id',
        'data',
        'hora',
        'link_sessao',
        'token_acesso',
        'sala_iniciada_em',
        'sala_finalizada_em',
        'status',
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
    ];

    protected $casts = [
        'data' => 'date',
        'sala_iniciada_em' => 'datetime',
        'sala_finalizada_em' => 'datetime',
        'room_token_expires_at' => 'datetime',
        'room_expires_at' => 'datetime',
        'access_last_at' => 'datetime',
        'payment_required' => 'boolean',
        'payment_amount' => 'float',
    ];

    protected $hidden = [
        'token_acesso',
        'room_token',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function specialist()
    {
        return $this->belongsTo(Specialist::class);
    }

    public function messages()
    {
        return $this->hasMany(TeleconsultationMessage::class);
    }

    public function accessLogs()
    {
        return $this->hasMany(TeleconsultationAccessLog::class);
    }

    public function prescription()
    {
        return $this->hasOne(Prescription::class, 'teleconsultation_id');
    }
}
