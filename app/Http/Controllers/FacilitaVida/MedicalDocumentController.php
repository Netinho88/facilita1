<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\Appointment;
use App\Models\FacilitaVida\MedicalDocument;
use App\Services\HospitalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MedicalDocumentController extends Controller
{
    public function __construct(private HospitalService $hospitalService)
    {
    }

    public function index(Request $request, Appointment $appointment): View
    {
        $this->authorizeAccess($request, $appointment);

        return view('hospital.medical-documents', [
            'appointment' => $appointment->load(['hospital', 'specialist', 'user']),
            'documents' => $appointment->medicalDocuments()->latest()->get(),
        ]);
    }

    public function store(Request $request, Appointment $appointment)
    {
        $this->authorizeAccess($request, $appointment);

        $validated = $request->validate([
            'tipo' => ['required', 'in:exame,receita,laudo'],
            'arquivo' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $user = $request->user();
        $sentBy = $user->isHospitalApproved() ? 'hospital' : 'user';
        if ($sentBy === 'user') {
            abort_unless($appointment->user_id === $user->id, 403);
        }

        $path = $request->file('arquivo')->store('medical-documents', 'public');
        MedicalDocument::create([
            'user_id' => $appointment->user_id,
            'appointment_id' => $appointment->id,
            'tipo' => $validated['tipo'],
            'arquivo_path' => $path,
            'enviado_por' => $sentBy,
        ]);

        if ($sentBy === 'hospital') {
            $hospital = $request->user()->hospital()->first();
            if ($hospital) {
                $this->hospitalService->logAction(
                    $hospital,
                    'upload_documento_medico',
                    $appointment->user_id,
                    'Documento '.$validated['tipo'].' enviado.'
                );
            }
        }

        return back()->with('status', 'Documento enviado com sucesso.');
    }

    public function download(Request $request, MedicalDocument $medicalDocument)
    {
        $appointment = $medicalDocument->appointment;
        abort_unless($appointment, 404);
        $this->authorizeAccess($request, $appointment);

        return Storage::disk('public')->download($medicalDocument->arquivo_path);
    }

    private function authorizeAccess(Request $request, Appointment $appointment): void
    {
        $user = $request->user();
        if (!$user) {
            abort(403);
        }

        if ($appointment->user_id === $user->id) {
            return;
        }

        if ($user->isHospitalApproved() && $user->hospital && $user->hospital->id === $appointment->hospital_id) {
            return;
        }

        abort(403, 'Acesso restrito aos envolvidos.');
    }
}
