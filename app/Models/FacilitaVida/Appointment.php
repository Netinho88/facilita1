<?php

namespace App\Models\FacilitaVida;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $table = 'appointments';

    protected $fillable = [
        'user_id',
        'hospital_id',
        'specialist_id',
        'tipo_consulta',
        'preco',
        'comprovante_pagamento',
        'data',
        'hora',
        'motivo',
        'observacoes',
        'anexos',
        'status',
    ];

    protected $casts = [
        'data' => 'date',
        'anexos' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function specialist()
    {
        return $this->belongsTo(Specialist::class);
    }

    public function teleconsultation()
    {
        return $this->hasOne(Teleconsultation::class);
    }

    public function medicalDocuments()
    {
        return $this->hasMany(MedicalDocument::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
