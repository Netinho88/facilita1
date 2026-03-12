<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\HospitalMedication;
use App\Models\FacilitaVida\Prescription;
use App\Models\FacilitaVida\PrescriptionValidation;
use App\Services\HospitalService;
use App\Services\PrescriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrescriptionValidationController extends Controller
{
    public function __construct(
        private PrescriptionService $prescriptionService,
        private HospitalService $hospitalService
    ) {
    }

    public function pending(Request $request): View
    {
        $hospital = $request->user()->hospital()->firstOrFail();

        return view('hospital.prescriptions-pending', [
            'hospital' => $hospital,
            'prescriptions' => Prescription::query()
                ->where('hospital_id', $hospital->id)
                ->where('status', 'ativa')
                ->with(['user:id,name', 'pharmacy:id,nome'])
                ->latest()
                ->paginate(20),
        ]);
    }

    public function history(Request $request): View
    {
        $hospital = $request->user()->hospital()->firstOrFail();

        return view('hospital.prescription-validations', [
            'hospital' => $hospital,
            'validations' => PrescriptionValidation::query()
                ->whereHas('pharmacy', fn ($query) => $query->where('hospital_id', $hospital->id))
                ->with(['prescription:id,codigo_unico,status', 'pharmacy:id,nome', 'validatedBy:id,name'])
                ->latest()
                ->paginate(20),
        ]);
    }

    public function validateByCode(Request $request): RedirectResponse
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        $validated = $request->validate([
            'codigo_unico' => ['required', 'string', 'max:40'],
        ]);

        $prescription = Prescription::query()
            ->where('hospital_id', $hospital->id)
            ->where('codigo_unico', $validated['codigo_unico'])
            ->with('pharmacy')
            ->firstOrFail();

        if (!$prescription->pharmacy || $prescription->pharmacy->hospital_id !== $hospital->id) {
            abort(403, 'Receita nao vinculada a farmacia interna deste hospital.');
        }

        $this->prescriptionService->expireIfNeeded($prescription);
        $status = $prescription->isUsable() ? 'validada' : 'recusada';

        PrescriptionValidation::create([
            'prescription_id' => $prescription->id,
            'hospital_pharmacy_id' => $prescription->hospital_pharmacy_id,
            'validado_por' => $request->user()->id,
            'status' => $status,
            'data_validacao' => now(),
        ]);

        $this->hospitalService->logAction(
            $hospital,
            'validar_receita',
            $prescription->user_id,
            'Receita '.$prescription->codigo_unico.' '.$status.'.'
        );

        return back()->with('status', $status === 'validada' ? 'Receita validada.' : 'Receita recusada/invalida.');
    }

    public function markUsed(Request $request, Prescription $prescription): RedirectResponse
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($prescription->hospital_id === $hospital->id, 403);
        abort_unless($prescription->pharmacy && $prescription->pharmacy->hospital_id === $hospital->id, 403);

        $this->prescriptionService->expireIfNeeded($prescription);
        abort_unless($prescription->isUsable(), 422, 'Receita nao esta ativa.');

        $prescription->update(['status' => 'utilizada']);

        PrescriptionValidation::create([
            'prescription_id' => $prescription->id,
            'hospital_pharmacy_id' => $prescription->hospital_pharmacy_id,
            'validado_por' => $request->user()->id,
            'status' => 'validada',
            'data_validacao' => now(),
        ]);

        if (is_array($prescription->medicamentos)) {
            foreach ($prescription->medicamentos as $item) {
                $name = trim((string) ($item['nome'] ?? ''));
                if ($name === '') {
                    continue;
                }

                $medication = HospitalMedication::query()
                    ->where('hospital_pharmacy_id', $prescription->hospital_pharmacy_id)
                    ->where('nome_medicamento', $name)
                    ->where('ativo', true)
                    ->first();

                if ($medication && $medication->quantidade_disponivel > 0) {
                    $medication->decrement('quantidade_disponivel');
                }
            }
        }

        $this->hospitalService->logAction(
            $hospital,
            'utilizar_receita',
            $prescription->user_id,
            'Receita '.$prescription->codigo_unico.' marcada como utilizada.'
        );

        return back()->with('status', 'Receita marcada como utilizada.');
    }
}

