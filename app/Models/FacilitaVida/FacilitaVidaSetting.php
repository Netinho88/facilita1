<?php

namespace App\Models\FacilitaVida;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacilitaVidaSetting extends Model
{
    use HasFactory;

    protected $table = 'facilita_vida_settings';

    protected $fillable = [
        'limite_doacao_dias',
        'limite_estoque_baixo',
        'pontos_perfil_completo',
        'pontos_grupo_visivel',
        'pontos_responder_emergencia',
        'pontos_doacao_confirmada',
        'ativar_notificacoes',
        'ativar_teleconsulta',
        'frontend_asset_mode',
        'use_cdn_assets',
        'enable_service_worker',
        'enable_asset_preload',
    ];

    protected $casts = [
        'ativar_notificacoes' => 'boolean',
        'ativar_teleconsulta' => 'boolean',
        'use_cdn_assets' => 'boolean',
        'enable_service_worker' => 'boolean',
        'enable_asset_preload' => 'boolean',
    ];
}
