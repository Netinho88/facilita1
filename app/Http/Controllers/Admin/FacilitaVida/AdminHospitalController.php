<?php

namespace App\Http\Controllers\Admin\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\Hospital;
use App\Services\AdminMonitoringService;
use App\Services\HospitalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminHospitalController extends Controller
{
    public function __construct(
        private HospitalService $hospitalService,
        private AdminMonitoringService $monitoringService
    ) {
    }

    public function index(): View
    {
        return view('admin.facilita-vida.hospitals', [
            'hospitals' => Hospital::query()
                ->with(['user:id,name,email', 'approver:id,name'])
                ->latest()
                ->paginate(20),
        ]);
    }

    public function approve(Request $request, Hospital $hospital)
    {
        $this->hospitalService->approveHospital($hospital, $request->user()->id);
        $hospital->update(['suspenso_ate' => null, 'motivo_suspensao' => null, 'bloqueado_permanente' => false]);

        $this->monitoringService->log($request->user(), 'hospitais', 'aprovar', 'hospital', $hospital->id, 'Hospital aprovado.');

        return back()->with('status', 'Hospital aprovado.');
    }

    public function reject(Request $request, Hospital $hospital)
    {
        $this->hospitalService->rejectHospital($hospital, $request->user()->id);
        $this->monitoringService->log($request->user(), 'hospitais', 'rejeitar', 'hospital', $hospital->id, 'Hospital rejeitado.');

        return back()->with('status', 'Hospital rejeitado.');
    }

    public function suspend(Request $request, Hospital $hospital)
    {
        $validated = $request->validate([
            'motivo_suspensao' => ['required', 'string', 'max:2000'],
            'dias' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'permanente' => ['nullable', 'boolean'],
            'confirm_text' => ['required', 'in:CONFIRMAR'],
        ]);

        $permanent = (bool) ($validated['permanente'] ?? false);
        $hospital->update([
            'status' => 'rejeitado',
            'suspenso_ate' => $permanent ? null : now()->addDays((int) ($validated['dias'] ?? 30)),
            'motivo_suspensao' => $validated['motivo_suspensao'],
            'bloqueado_permanente' => $permanent,
        ]);

        $this->monitoringService->log(
            $request->user(),
            'hospitais',
            $permanent ? 'bloquear_permanente' : 'suspender',
            'hospital',
            $hospital->id,
            'Hospital suspenso/bloqueado.',
            ['motivo' => $validated['motivo_suspensao']]
        );

        return back()->with('status', 'Hospital suspenso com sucesso.');
    }

    public function reactivate(Request $request, Hospital $hospital)
    {
        $request->validate(['confirm_text' => ['required', 'in:CONFIRMAR']]);

        $hospital->update([
            'status' => 'aprovado',
            'suspenso_ate' => null,
            'motivo_suspensao' => null,
            'bloqueado_permanente' => false,
            'verificado_em' => now(),
            'aprovado_por' => $request->user()->id,
        ]);

        $this->monitoringService->log($request->user(), 'hospitais', 'reativar', 'hospital', $hospital->id, 'Hospital reativado.');

        return back()->with('status', 'Hospital reativado.');
    }

    public function show(Hospital $hospital): View
    {
        return view('admin.facilita-vida.hospital-show', [
            'hospital' => $hospital->load([
                'user:id,name,email',
                'activityLogs' => fn ($q) => $q->latest()->limit(200),
            ]),
        ]);
    }
}
