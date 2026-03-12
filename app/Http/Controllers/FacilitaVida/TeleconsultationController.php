<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\Teleconsultation;
use App\Models\FacilitaVida\TeleconsultationAccessLog;
use App\Models\FacilitaVida\TeleconsultationMessage;
use App\Services\HospitalService;
use App\Services\PrescriptionService;
use App\Services\TeleconsultationService;
use App\Services\TeleconsultationAuditService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class TeleconsultationController extends Controller
{
    public function __construct(
        private HospitalService $hospitalService,
        private TeleconsultationService $teleconsultationService,
        private PrescriptionService $prescriptionService,
        private TeleconsultationAuditService $teleconsultationAuditService
    )
    {
    }

    public function index(Request $request): View
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        $hasAccessLogsTable = Schema::hasTable('teleconsultation_access_logs');
        $hasMessagesTable = Schema::hasTable('teleconsultation_messages');

        $teleconsultationsQuery = $hospital->teleconsultations()
            ->with(['user:id,name,email', 'specialist:id,nome,especialidade', 'appointment'])
            ->latest();

        if ($hasAccessLogsTable && $hasMessagesTable) {
            $teleconsultationsQuery->withCount(['accessLogs', 'messages']);
        } else {
            $teleconsultationsQuery
                ->select('teleconsultations.*')
                ->selectRaw('0 as access_logs_count')
                ->selectRaw('0 as messages_count');
        }

        return view('hospital.teleconsultations', [
            'hospital' => $hospital,
            'teleconsultations' => $teleconsultationsQuery->paginate(20),
            'teleconsultationAppointments' => $hospital->appointments()
                ->where('tipo_consulta', 'teleconsulta')
                ->whereIn('status', ['pendente', 'confirmado'])
                ->with(['user:id,name', 'specialist:id,nome'])
                ->latest('data')
                ->latest('hora')
                ->limit(100)
                ->get(['id', 'user_id', 'specialist_id', 'data', 'hora', 'status']),
        ]);
    }

    public function store(Request $request)
    {
        $hospital = $request->user()->hospital()->firstOrFail();

        $validated = $request->validate([
            'appointment_id' => ['required', 'exists:appointments,id'],
            'link_sessao' => ['nullable', 'url', 'max:2000'],
        ]);

        $appointment = $hospital->appointments()
            ->where('tipo_consulta', 'teleconsulta')
            ->findOrFail($validated['appointment_id']);

        $teleconsultation = $this->teleconsultationService->createOrUpdateFromAppointment(
            $appointment,
            $validated['link_sessao'] ?? null
        );

        $this->hospitalService->logAction(
            $hospital,
            'criar_teleconsulta',
            $teleconsultation->user_id,
            'Teleconsulta vinculada ao agendamento '.$appointment->id
        );
        $this->teleconsultationAuditService->log($request, 'teleconsulta_criada_hospital', $teleconsultation, 'alto', [
            'appointment_id' => $appointment->id,
        ]);

        return redirect()->route('hospital.teleconsultations.index')->with('status', 'Teleconsulta registrada com sucesso.');
    }

    public function updateStatus(Request $request, Teleconsultation $teleconsultation)
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($teleconsultation->hospital_id === $hospital->id, 403);

        $validated = $request->validate([
            'workflow_status' => ['required', 'in:agendada,confirmada,em_andamento,concluida,cancelada'],
            'link_sessao' => ['nullable', 'url', 'max:2000'],
        ]);

        if ($validated['workflow_status'] === 'confirmada') {
            $this->teleconsultationService->confirmSession($teleconsultation);
        } elseif ($validated['workflow_status'] === 'cancelada') {
            $this->teleconsultationService->cancelSession($teleconsultation);
        } elseif ($validated['workflow_status'] === 'em_andamento') {
            $this->teleconsultationService->startSession($teleconsultation);
        } elseif ($validated['workflow_status'] === 'concluida') {
            $this->teleconsultationService->endSession($teleconsultation);
        } else {
            $teleconsultation->update([
                'workflow_status' => 'agendada',
                'status' => 'pendente',
            ]);
        }
        if (!empty($validated['link_sessao'])) {
            $teleconsultation->update([
                'link_sessao' => $validated['link_sessao'],
                'video_session_url' => $validated['link_sessao'],
            ]);
        }

        $this->hospitalService->logAction(
            $hospital,
            'atualizar_teleconsulta',
            $teleconsultation->user_id,
            'Status/link de teleconsulta atualizado.'
        );
        $this->teleconsultationAuditService->log($request, 'teleconsulta_status_atualizado', $teleconsultation, 'alto', [
            'novo_status' => $teleconsultation->workflow_status,
        ]);

        return redirect()->route('hospital.teleconsultations.index')->with('status', 'Teleconsulta atualizada.');
    }

    public function show(Request $request, Teleconsultation $teleconsultation): View
    {
        $user = $request->user();
        $isPrivilegedViewer = (bool) (
            $user
            && (
                $user->is_admin
                || ($user->isHospitalApproved() && optional($user->hospital)->id === $teleconsultation->hospital_id)
            )
        );

        if ($teleconsultation->room_token_expires_at && $teleconsultation->room_token_expires_at->isPast()) {
            $appointment = $teleconsultation->appointment;
            if ($appointment) {
                $this->teleconsultationService->createOrUpdateFromAppointment(
                    $appointment,
                    $teleconsultation->video_session_url ?: $teleconsultation->link_sessao
                );
                $teleconsultation->refresh();
            }
        }

        // O middleware teleconsultation.access ja valida participante autorizado.
        // Token permanece opcional para compartilhamento seguro de link.
        $token = (string) $request->query('token', '');
        if (!$isPrivilegedViewer && $token !== '' && !$this->teleconsultationService->isValidRoomToken($teleconsultation, $token)) {
            abort(403, 'Token de acesso invalido.');
        }

        $teleconsultation->update(['access_last_at' => now()]);
        if (Schema::hasTable('teleconsultation_access_logs')) {
            TeleconsultationAccessLog::query()->create([
                'teleconsultation_id' => $teleconsultation->id,
                'user_id' => $request->user()?->id,
                'event' => 'view_room',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);
        }
        $this->teleconsultationAuditService->log($request, 'teleconsulta_visualizar_sala', $teleconsultation, 'medio');

        return view('hospital.teleconsultation-room', [
            'teleconsultation' => $teleconsultation->load(['hospital', 'user', 'specialist', 'appointment', 'messages.user:id,name']),
            'canShowLink' => $this->teleconsultationService->canShowLink($teleconsultation)
                || ($isPrivilegedViewer && !empty($teleconsultation->video_session_url ?: $teleconsultation->link_sessao)),
            'sessionUrl' => $teleconsultation->video_session_url ?: $teleconsultation->link_sessao,
        ]);
    }

    public function startRoom(Request $request, Teleconsultation $teleconsultation)
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($teleconsultation->hospital_id === $hospital->id, 403);

        $this->teleconsultationService->startSession($teleconsultation);

        $this->hospitalService->logAction($hospital, 'iniciar_teleconsulta', $teleconsultation->user_id, 'Sala iniciada.');
        if (Schema::hasTable('teleconsultation_access_logs')) {
            TeleconsultationAccessLog::query()->create([
                'teleconsultation_id' => $teleconsultation->id,
                'user_id' => $request->user()->id,
                'event' => 'start_room',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);
        }
        $this->teleconsultationAuditService->log($request, 'teleconsulta_iniciada', $teleconsultation, 'alto');

        return back()->with('status', 'Sala iniciada.');
    }

    public function endRoom(Request $request, Teleconsultation $teleconsultation)
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($teleconsultation->hospital_id === $hospital->id, 403);

        $this->teleconsultationService->endSession($teleconsultation);

        $this->hospitalService->logAction($hospital, 'encerrar_teleconsulta', $teleconsultation->user_id, 'Sala finalizada.');
        if (Schema::hasTable('teleconsultation_access_logs')) {
            TeleconsultationAccessLog::query()->create([
                'teleconsultation_id' => $teleconsultation->id,
                'user_id' => $request->user()->id,
                'event' => 'end_room',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);
        }
        $this->teleconsultationAuditService->log($request, 'teleconsulta_encerrada', $teleconsultation, 'alto');

        return back()->with('status', 'Sala finalizada.');
    }

    public function sendMessage(Request $request, Teleconsultation $teleconsultation)
    {
        $this->ensureParticipant($request, $teleconsultation);
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:1500'],
        ]);

        if (Schema::hasTable('teleconsultation_messages')) {
            TeleconsultationMessage::query()->create([
                'teleconsultation_id' => $teleconsultation->id,
                'user_id' => $request->user()->id,
                'message' => trim($validated['message']),
            ]);
        }

        if (Schema::hasTable('teleconsultation_access_logs')) {
            TeleconsultationAccessLog::query()->create([
                'teleconsultation_id' => $teleconsultation->id,
                'user_id' => $request->user()->id,
                'event' => 'chat_message',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);
        }
        $this->teleconsultationAuditService->log($request, 'teleconsulta_chat_mensagem', $teleconsultation, 'medio');

        return back()->with('status', 'Mensagem enviada.');
    }

    public function messages(Request $request, Teleconsultation $teleconsultation)
    {
        $this->ensureParticipant($request, $teleconsultation);

        return response()->json([
            'messages' => Schema::hasTable('teleconsultation_messages')
                ? $teleconsultation->messages()
                    ->with('user:id,name')
                    ->latest()
                    ->take(50)
                    ->get()
                    ->reverse()
                    ->values()
                : [],
        ]);
    }

    public function saveSummary(Request $request, Teleconsultation $teleconsultation)
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($teleconsultation->hospital_id === $hospital->id, 403);

        $validated = $request->validate([
            'medical_summary' => ['required', 'string', 'min:20', 'max:8000'],
        ]);

        $teleconsultation->update([
            'medical_summary' => trim($validated['medical_summary']),
        ]);

        $this->teleconsultationAuditService->log($request, 'teleconsulta_resumo_medico', $teleconsultation, 'alto');

        return back()->with('status', 'Resumo medico guardado.');
    }

    public function createPrescription(Request $request, Teleconsultation $teleconsultation)
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($teleconsultation->hospital_id === $hospital->id, 403);
        $appointment = $teleconsultation->appointment()->firstOrFail();

        $validated = $request->validate([
            'descricao' => ['required', 'string', 'max:6000'],
            'validade_ate' => ['nullable', 'date', 'after_or_equal:today'],
            'medicamentos' => ['nullable', 'array'],
            'medicamentos.*.nome' => ['required_with:medicamentos', 'string', 'max:255'],
            'medicamentos.*.dosagem' => ['nullable', 'string', 'max:255'],
            'medicamentos.*.frequencia' => ['nullable', 'string', 'max:255'],
        ]);

        $prescription = $this->prescriptionService->createForAppointment($appointment, $validated, $teleconsultation);
        $teleconsultation->update(['prescription_hash' => $prescription->hash_integridade]);
        $this->teleconsultationAuditService->log($request, 'teleconsulta_receita_digital', $teleconsultation, 'critico', [
            'prescription_id' => $prescription->id,
            'prescription_hash' => $prescription->hash_integridade,
        ]);

        return back()->with('status', 'Receita digital gerada com hash de integridade.');
    }

    public function downloadPrescription(Request $request, Teleconsultation $teleconsultation): Response
    {
        $this->ensureParticipant($request, $teleconsultation);
        $prescription = $teleconsultation->prescription()->firstOrFail();

        $contents = implode(PHP_EOL, [
            'Receita Digital - Facilita Vida',
            'Codigo: '.$prescription->codigo_unico,
            'Paciente: '.optional($teleconsultation->user)->name,
            'Hospital: '.optional($teleconsultation->hospital)->nome_oficial,
            'Descricao:',
            (string) $prescription->descricao,
            'Hash de Integridade: '.(string) $prescription->hash_integridade,
            'Gerado em: '.now()->format('d/m/Y H:i'),
        ]);

        $this->teleconsultationAuditService->log($request, 'teleconsulta_download_receita', $teleconsultation, 'alto', [
            'prescription_id' => $prescription->id,
        ]);

        return response($contents, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="receita_teleconsulta_'.$teleconsultation->id.'.txt"',
        ]);
    }

    private function ensureParticipant(Request $request, Teleconsultation $teleconsultation): void
    {
        $user = $request->user();
        abort_unless($user, 403);

        if ($teleconsultation->user_id === $user->id) {
            return;
        }

        if ($user->isHospitalApproved() && optional($user->hospital)->id === $teleconsultation->hospital_id) {
            return;
        }

        abort(403);
    }
}
