<?php

namespace App\Models\FacilitaVida;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProvincialStat extends Model
{
    use HasFactory;

    protected $table = 'provincial_stats';

    protected $fillable = [
        'provincia',
        'doadores_ativos',
        'emergencias_ativas',
        'estoque_medio',
        'taxa_resposta_emergencia',
        'tempo_medio_confirmacao_min',
        'coletado_em',
    ];

    protected $casts = [
        'coletado_em' => 'datetime',
    ];
}
