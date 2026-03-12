<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\DonationRequest;
use App\Services\BloodMatchingService;
use App\Services\HospitalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationRequestController extends Controller
{
    public function __construct(
        private HospitalService $hospitalService,
        private BloodMatchingService $bloodMatchingService
    ) {}

    public function index(Request $request): View
    {
        $hospital = $request->user()->hospital()->firstOrFail();

        return view('hospital.emergencies', [
            'hospital' => $hospital,
            'requests' => $hospital->donationRequests()->with(['responses.user.userLevel'])->latest()->paginate(20),
        ]);
    }

    public function store(Request $request)
    {
        $hospital = $request->user()->hospital()->firstOrFail();

        $validated = $request->validate([
            'blood_type' => ['required', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'quantidade' => ['required', 'integer', 'min:1'],
            'urgencia' => ['required', 'in:normal,urgente,emergencia'],
            'mensagem' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['hospital_id'] = $hospital->id;
        $validated['status'] = 'ativo';

        DonationRequest::create($validated);

        $this->hospitalService->logAction($hospital, 'criar_emergencia', null, 'Pedido de emergencia criado.');

        return redirect()->route('hospital.emergencies.index')->with('status', 'Pedido de emergencia criado.');
    }

    public function close(Request $request, DonationRequest $donationRequest)
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($donationRequest->hospital_id === $hospital->id, 403);

        $donationRequest->update(['status' => 'encerrado']);

        $this->hospitalService->logAction($hospital, 'encerrar_emergencia', null, 'Pedido de emergencia encerrado.');

        return redirect()->route('hospital.emergencies.index')->with('status', 'Pedido encerrado com sucesso.');
    }

    public function match(Request $request, DonationRequest $donationRequest): View
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($donationRequest->hospital_id === $hospital->id, 403);

        $donors = $this->bloodMatchingService->matchDonors(
            $hospital->id,
            $donationRequest->blood_type,
            $donationRequest->urgencia
        );

        return view('hospital.emergency-match', [
            'hospital' => $hospital,
            'donationRequest' => $donationRequest,
            'donors' => $donors,
        ]);
    }
}
