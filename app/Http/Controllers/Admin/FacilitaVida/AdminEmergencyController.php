<?php

namespace App\Http\Controllers\Admin\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\DonationRequest;
use App\Services\AdminMonitoringService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminEmergencyController extends Controller
{
    public function __construct(private AdminMonitoringService $monitoringService)
    {
    }

    public function index(): View
    {
        $activeByProvince = DonationRequest::query()
            ->selectRaw('hospitals.provincia as provincia, COUNT(*) as total')
            ->join('hospitals', 'hospitals.id', '=', 'donation_requests.hospital_id')
            ->where('donation_requests.status', 'ativo')
            ->groupBy('hospitals.provincia')
            ->orderByDesc('total')
            ->get();

        return view('admin.facilita-vida.emergencies', [
            'emergencies' => DonationRequest::query()
                ->with(['hospital:id,nome_oficial,provincia', 'responses.user:id,name,email'])
                ->latest()
                ->paginate(20),
            'activeByProvince' => $activeByProvince,
        ]);
    }

    public function close(Request $request, DonationRequest $donationRequest)
    {
        $request->validate(['confirm_text' => ['required', 'in:CONFIRMAR']]);

        $donationRequest->update(['status' => 'encerrado']);

        $this->monitoringService->log(
            $request->user(),
            'emergencias',
            'encerrar_manual',
            'donation_request',
            $donationRequest->id,
            'Emergencia encerrada manualmente pelo admin.'
        );

        return back()->with('status', 'Emergencia encerrada manualmente.');
    }
}
