<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Services\HospitalService;
use App\Services\NetworkService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HospitalNetworkController extends Controller
{
    public function __construct(
        private NetworkService $networkService,
        private HospitalService $hospitalService
    ) {
    }

    public function index(Request $request): View
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        $filters = [
            'provincia' => trim((string) $request->query('provincia', '')),
            'tipo' => trim((string) $request->query('tipo', '')),
            'especialidade' => trim((string) $request->query('especialidade', '')),
            'critico' => (int) $request->query('critico', 0),
        ];

        $hospitals = $this->networkService->hospitalNetwork($filters, 12);

        $this->hospitalService->logAction(
            $hospital,
            'visualizar_rede_hospitais',
            null,
            'Acesso a rede de hospitais aprovados.'
        );

        return view('hospital.network', [
            'hospital' => $hospital,
            'hospitals' => $hospitals,
            'filters' => $filters,
            'provinces' => $this->networkService->provinces(),
            'networkService' => $this->networkService,
        ]);
    }
}

