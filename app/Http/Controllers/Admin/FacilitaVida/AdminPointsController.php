<?php

namespace App\Http\Controllers\Admin\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\PointAdjustmentLog;
use App\Models\User;
use App\Services\AdminMonitoringService;
use App\Services\SolidarityPointService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPointsController extends Controller
{
    public function __construct(
        private SolidarityPointService $pointService,
        private AdminMonitoringService $monitoringService
    ) {
    }

    public function index(): View
    {
        return view('admin.facilita-vida.points', [
            'users' => User::query()->with('userLevel')->orderBy('name')->paginate(20),
            'logs' => PointAdjustmentLog::query()->with(['admin:id,name', 'user:id,name'])->latest()->limit(100)->get(),
        ]);
    }

    public function adjust(Request $request, User $user)
    {
        $validated = $request->validate([
            'delta_pontos' => ['required', 'integer', 'min:-10000', 'max:10000'],
            'acao' => ['required', 'in:ajuste,penalidade,promocao,reset'],
            'motivo' => ['nullable', 'string', 'max:2000'],
            'confirm_text' => ['required', 'in:CONFIRMAR'],
        ]);

        if ($validated['acao'] === 'reset') {
            $user->solidarityPoints()->delete();
            $this->pointService->updateUserLevel($user);
            $delta = 0;
        } else {
            $delta = (int) $validated['delta_pontos'];
            if ($delta !== 0) {
                $this->pointService->addPoints($user, $delta, 'admin_'.$validated['acao'], null);
            }
        }

        PointAdjustmentLog::create([
            'admin_id' => $request->user()->id,
            'user_id' => $user->id,
            'delta_pontos' => $delta,
            'acao' => $validated['acao'],
            'motivo' => $validated['motivo'] ?? null,
        ]);

        $this->monitoringService->log(
            $request->user(),
            'pontos',
            'ajustar',
            'user',
            $user->id,
            'Ajuste de pontos realizado.',
            ['acao' => $validated['acao'], 'delta' => $delta]
        );

        return back()->with('status', 'Pontos atualizados com sucesso.');
    }
}
