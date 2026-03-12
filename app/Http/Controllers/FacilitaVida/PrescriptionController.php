<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\Appointment;
use App\Models\FacilitaVida\HospitalPharmacy;
use App\Models\FacilitaVida\Prescription;
use App\Services\HospitalService;
use App\Services\PrescriptionService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrescriptionController extends Controller
{
    public function __construct(
        private PrescriptionService $prescriptionService,
        private HospitalService $hospitalService
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isHospitalApproved()) {
            $hospital = $user->hospital()->firstOrFail();
            $items = Prescription::query()
                ->where('hospital_id', $hospital->id)
                ->with(['user:id,name', 'specialist:id,nome', 'appointment:id,data,hora'])
                ->latest()
                ->paginate(20);
        } else {
            $items = Prescription::query()
                ->where('user_id', $user->id)
                ->with(['hospital:id,nome_oficial', 'specialist:id,nome', 'appointment:id,data,hora'])
                ->latest()
                ->paginate(20);
        }

        return view('hospital.prescriptions', ['prescriptions' => $items]);
    }

    public function store(Request $request, Appointment $appointment)
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($appointment->hospital_id === $hospital->id, 403);

        $validated = $request->validate([
            'descricao' => ['required', 'string', 'max:6000'],
            'validade_ate' => ['nullable', 'date', 'after_or_equal:today'],
            'hospital_pharmacy_id' => ['nullable', 'integer', 'exists:hospital_pharmacies,id'],
            'medicamentos' => ['nullable', 'array'],
            'medicamentos.*.nome' => ['required_with:medicamentos', 'string', 'max:255'],
            'medicamentos.*.dosagem' => ['nullable', 'string', 'max:255'],
            'medicamentos.*.frequencia' => ['nullable', 'string', 'max:255'],
        ]);

        if (!empty($validated['hospital_pharmacy_id'])) {
            $pharmacy = HospitalPharmacy::query()->findOrFail((int) $validated['hospital_pharmacy_id']);
            abort_unless($pharmacy->hospital_id === $hospital->id, 403, 'Farmacia interna invalida para este hospital.');
        } else {
            $defaultPharmacy = $hospital->pharmacies()->where('ativo', true)->orderBy('id')->first();
            if ($defaultPharmacy) {
                $validated['hospital_pharmacy_id'] = $defaultPharmacy->id;
            }
        }

        $prescription = $this->prescriptionService->createForAppointment($appointment, $validated);

        $this->hospitalService->logAction(
            $hospital,
            'criar_receita_digital',
            $appointment->user_id,
            'Receita '.$prescription->codigo_unico.' criada.'
        );

        return back()->with('status', 'Receita digital criada com sucesso.');
    }

    public function show(Request $request, Prescription $prescription): View
    {
        $this->authorizeAccess($request, $prescription);
        $this->prescriptionService->expireIfNeeded($prescription);

        return view('hospital.prescription-show', [
            'prescription' => $prescription->load(['appointment', 'hospital', 'specialist', 'user', 'pharmacy', 'validations.pharmacy']),
        ]);
    }

    private function authorizeAccess(Request $request, Prescription $prescription): void
    {
        $user = $request->user();
        if (!$user) {
            abort(403);
        }

        if ($prescription->user_id === $user->id) {
            return;
        }

        if ($user->isHospitalApproved() && $user->hospital && $user->hospital->id === $prescription->hospital_id) {
            return;
        }

        abort(403, 'Acesso restrito aos envolvidos.');
    }
}
