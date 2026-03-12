<?php

namespace App\Models\FacilitaVida;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalSymptomWeight extends Model
{
    use HasFactory;

    protected $table = 'medical_symptom_weights';

    protected $fillable = [
        'symptom_key',
        'label',
        'category',
        'weight',
        'meta',
        'active',
    ];

    protected $casts = [
        'weight' => 'float',
        'meta' => 'array',
        'active' => 'boolean',
    ];
}
