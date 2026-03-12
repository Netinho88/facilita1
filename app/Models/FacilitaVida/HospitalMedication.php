<?php

namespace App\Models\FacilitaVida;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalMedication extends Model
{
    use HasFactory;

    protected $table = 'hospital_medications';

    protected $fillable = [
        'hospital_pharmacy_id',
        'nome_medicamento',
        'descricao',
        'quantidade_disponivel',
        'preco',
        'exige_receita',
        'ativo',
    ];

    protected $casts = [
        'exige_receita' => 'boolean',
        'ativo' => 'boolean',
        'preco' => 'decimal:2',
    ];

    public function pharmacy()
    {
        return $this->belongsTo(HospitalPharmacy::class, 'hospital_pharmacy_id');
    }
}

