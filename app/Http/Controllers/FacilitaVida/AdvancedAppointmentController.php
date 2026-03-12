<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\Appointment;
use App\Models\FacilitaVida\Hospital;
use App\Models\FacilitaVida\Specialist;
use App\Models\FacilitaVida\TriageSession;
use App\Services\Triage\HospitalMatchingService;
use App\Services\HospitalService;
use App\Services\TeleconsultationService;
use App\Services\TeleconsultationAuditService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use RuntimeException;
use Illuminate\View\View;

class AdvancedAppointmentController extends Controller
{
    public function __construct(
        private HospitalService $hospitalService,
        private TeleconsultationService $teleconsultationService,
        private HospitalMatchingService $hospitalMatchingService,
        private TeleconsultationAuditService $teleconsultationAuditService
    ) {
    }

    public function create(Hospital $hospital): View
    {
        $specialists = Specialist::query()
            ->where('hospital_id', $hospital->id)
            ->where('ativo', true)
            ->orderBy('nome')
            ->get();

        return view('hospital.appointment-advanced-create', [
            'hospital' => $hospital,
            'specialists' => $specialists,
        ]);
    }

    public function store(Request $request, Hospital $hospital)
    {
        $validated = $request->validate([
            'specialist_id' => ['nullable', 'exists:specialists,id'],
            'tipo_consulta' => ['required', 'in:presencial,teleconsulta'],
            'data' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
            'motivo' => ['nullable', 'string', 'max:2000'],
            'wallet_pin' => ['nullable', 'digits_between:4,6'],
            'anexos' => ['nullable', 'array'],
            'anexos.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'comprovante_pagamento' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        if (!empty($validated['specialist_id'])) {
            $specialist = Specialist::query()->findOrFail($validated['specialist_id']);
            abort_unless($specialist->hospital_id === $hospital->id, 422, 'Especialista invalido para este hospital.');
        }

        $proofPath = null;
        if ($request->hasFile('comprovante_pagamento')) {
            $proofPath = $request->file('comprovante_pagamento')->store('appointments/payments', 'public');
        }

        $attachments = [];
        foreach (($request->file('anexos') ?? []) as $file) {
            $attachments[] = $file->store('appointments/attachments', 'public');
        }

        $appointment = Appointment::create([
            'user_id' => $request->user()->id,
            'hospital_id' => $hospital->id,
            'specialist_id' => $validated['specialist_id'] ?? null,
            'tipo_consulta' => $validated['tipo_consulta'],
            'preco' => $validated['tipo_consulta'] === 'teleconsulta' ? $hospital->teleconsulta_preco : null,
            'comprovante_pagamento' => $proofPath,
            'data' => $validated['data'],
            'hora' => $validated['hora'],
            'motivo' => $validated['motivo'] ?? null,
            'observacoes' => null,
            'anexos' => $attachments ?: null,
            'status' => 'pendente',
        ]);

        if ($appointment->tipo_consulta === 'teleconsulta') {
            try {
                $this->teleconsultationService->ensureCanSchedule($appointment);

                if (in_array((string) $hospital->tipo, ['privado', 'clinica'], true)) {
                    $walletPin = (string) ($validated['wallet_pin'] ?? '');
                    if ($walletPin === '') {
                        throw new RuntimeException('Hospitais privados exigem pagamento via carteira para teleconsulta.');
                    }
                    $this->teleconsultationService->processRequiredPayment($appointment, $walletPin);
                }

                $teleconsultation = $this->teleconsultationService->createOrUpdateFromAppointment($appointment);
                $this->teleconsultationAuditService->log($request, 'teleconsulta_agendada', $teleconsultation, 'alto', [
                    'appointment_id' => $appointment->id,
                    'hospital_id' => $hospital->id,
                    'tipo_hospital' => $hospital->tipo,
                ]);
            } catch (RuntimeException $exception) {
                $appointment->delete();
                return back()->withErrors([$exception->getMessage()])->withInput();
            }
        }

        return redirect()->route('hospital.public', $hospital->id)->with('status', 'Solicitacao de agendamento enviada.');
    }

    public function index(Request $request): View
    {
        $hospital = $request->user()->hospital()->firstOrFail();

        return view('hospital.appointments-advanced', [
            'hospital' => $hospital,
            'appointments' => $hospital->appointments()
                ->with(['user:id,name,email', 'specialist:id,nome,especialidade', 'teleconsultation:id,appointment_id,status'])
                ->latest()
                ->paginate(20),
        ]);
    }

    public function myAppointments(Request $request): View
    {
        $triageSessions = TriageSession::query()
            ->where('user_id', $request->user()->id)
            ->whereNull('dismissed_at')
            ->with('probableConditions')
            ->latest()
            ->limit(20)
            ->get();

        $triageSessions->each(function (TriageSession $triage) {
            $symptoms = (array) $triage->sintomas_json;
            $analysis = [
                'urgency_level' => $triage->urgency_level,
                'recommended_specialty' => $triage->recommended_specialty,
            ];
            $patientData = [
                'provincia' => (string) $triage->localizacao,
                'municipio' => (string) ($symptoms['municipio'] ?? ''),
                'blood_type' => (string) ($symptoms['blood_type'] ?? ''),
            ];

            $topHospital = $this->hospitalMatchingService->match($analysis, $patientData)->first();
            $triage->top_recommended_hospital = $topHospital;
        });

        return view('facilita-vida.my-appointments', [
            'appointments' => Appointment::query()
                ->where('user_id', $request->user()->id)
                ->with(['hospital:id,nome_oficial', 'specialist:id,nome,especialidade', 'teleconsultation'])
                ->latest()
                ->paginate(20),
            'triageSessions' => $triageSessions,
        ]);
    }

    public function dismissTriage(Request $request, TriageSession $triageSession): RedirectResponse
    {
        abort_unless($triageSession->user_id === $request->user()->id, 403);
        $triageSession->update(['dismissed_at' => now()]);

        return redirect()
            ->route('facilita-vida.my-appointments')
            ->with('status', 'Triagem removida da sua lista.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($appointment->hospital_id === $hospital->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:confirmado,cancelado,concluido'],
            'observacoes' => ['nullable', 'string', 'max:2000'],
            'preco' => ['nullable', 'numeric', 'min:0'],
            'link_sessao' => ['nullable', 'url', 'max:2000'],
        ]);

        $appointment->update([
            'status' => $validated['status'],
            'observacoes' => $validated['observacoes'] ?? $appointment->observacoes,
            'preco' => $validated['preco'] ?? $appointment->preco,
        ]);

        if ($appointment->tipo_consulta === 'teleconsulta') {
            $tele = $this->teleconsultationService->createOrUpdateFromAppointment(
                $appointment,
                $validated['link_sessao'] ?? null
            );

            if ($validated['status'] === 'confirmado') {
                $this->teleconsultationService->confirmSession($tele);
            } elseif ($validated['status'] === 'cancelado') {
                $this->teleconsultationService->cancelSession($tele);
            } elseif ($validated['status'] === 'concluido') {
                $this->teleconsultationService->endSession($tele);
            }
        }

        if ($validated['status'] === 'confirmado') {
            $this->hospitalService->logAction(
                $hospital,
                'confirmar_consulta',
                $appointment->user_id,
                'Consulta '.$appointment->tipo_consulta.' confirmada.'
            );
        }

        return redirect()->route('hospital.appointments.index')->with('status', 'Agendamento atualizado.');
    }
}
