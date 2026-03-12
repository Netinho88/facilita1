<?php

namespace App\Models\FacilitaVida;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalPharmacy extends Model
{
    use HasFactory;

    protected $table = 'hospital_pharmacies';

    protected $fillable = [
        'hospital_id',
        'nome',
        'responsavel_nome',
        'telefone',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function medications()
    {
        return $this->hasMany(HospitalMedication::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'hospital_pharmacy_id');
    }

    public function validations()
    {
        return $this->hasMany(PrescriptionValidation::class);
    }
}

