<?php

namespace App\Http\Controllers\Admin\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Services\AdminMonitoringService;
use App\Services\SystemConfigService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSettingsController extends Controller
{
    public function __construct(
        private SystemConfigService $configService,
        private AdminMonitoringService $monitoringService
    ) {
    }

    public function edit(): View
    {
        return view('admin.facilita-vida.settings', [
            'settings' => $this->configService->settings(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'limite_doacao_dias' => ['required', 'integer', 'min:1', 'max:365'],
            'limite_estoque_baixo' => ['required', 'integer', 'min:0', 'max:100000'],
            'pontos_perfil_completo' => ['required', 'integer', 'min:0', 'max:10000'],
            'pontos_grupo_visivel' => ['required', 'integer', 'min:0', 'max:10000'],
            'pontos_responder_emergencia' => ['required', 'integer', 'min:0', 'max:10000'],
            'pontos_doacao_confirmada' => ['required', 'integer', 'min:0', 'max:10000'],
            'ativar_notificacoes' => ['nullable', 'boolean'],
            'ativar_teleconsulta' => ['nullable', 'boolean'],
        ]);

        $validated['ativar_notificacoes'] = $request->boolean('ativar_notificacoes');
        $validated['ativar_teleconsulta'] = $request->boolean('ativar_teleconsulta');

        $this->configService->update($validated);
        $this->monitoringService->log($request->user(), 'configuracoes', 'atualizar', 'facilita_vida_settings', 1, 'Configuracoes globais atualizadas.');

        return back()->with('status', 'Configuracoes atualizadas com sucesso.');
    }
}
