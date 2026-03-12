<?php

namespace App\Models\FacilitaVida;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $table = 'prescriptions';

    protected $fillable = [
        'appointment_id',
        'teleconsultation_id',
        'hospital_id',
        'hospital_pharmacy_id',
        'specialist_id',
        'user_id',
        'codigo_unico',
        'descricao',
        'medicamentos',
        'qr_payload',
        'hash_integridade',
        'validade_ate',
        'status',
    ];

    protected $casts = [
        'medicamentos' => 'array',
        'validade_ate' => 'date',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function teleconsultation()
    {
        return $this->belongsTo(Teleconsultation::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function specialist()
    {
        return $this->belongsTo(Specialist::class);
    }

    public function pharmacy()
    {
        return $this->belongsTo(HospitalPharmacy::class, 'hospital_pharmacy_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function validations()
    {
        return $this->hasMany(PrescriptionValidation::class);
    }

    public function isUsable(): bool
    {
        if ($this->status !== 'ativa') {
            return false;
        }

        if ($this->validade_ate && $this->validade_ate->isPast()) {
            return false;
        }

        return true;
    }
}
