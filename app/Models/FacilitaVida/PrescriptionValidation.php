<?php

namespace App\Models\FacilitaVida;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrescriptionValidation extends Model
{
    use HasFactory;

    protected $table = 'prescription_validations';

    protected $fillable = [
        'prescription_id',
        'hospital_pharmacy_id',
        'validado_por',
        'status',
        'data_validacao',
    ];

    protected $casts = [
        'data_validacao' => 'datetime',
    ];

    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }

    public function pharmacy()
    {
        return $this->belongsTo(HospitalPharmacy::class, 'hospital_pharmacy_id');
    }

    public function validatedBy()
    {
        return $this->belongsTo(User::class, 'validado_por');
    }
}

