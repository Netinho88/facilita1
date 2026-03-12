<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Services\NetworkService;
use Illuminate\Http\Request;

class FacilitaVidaController extends Controller
{
    public function __construct(private NetworkService $networkService)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $accountType = (string) ($user->account_type ?? '');
        $legacyType = (string) ($user->type ?? '');
        $canAccessTriage = !in_array($accountType, ['hospital', 'company'], true)
            && !in_array($legacyType, ['hospital', 'company'], true);

        $filters = [
            'provincia' => trim((string) $request->query('provincia', '')),
            'tipo' => trim((string) $request->query('tipo', '')),
            'banco_sangue' => (int) $request->query('banco_sangue', 0),
            'atendimento_24h' => (int) $request->query('atendimento_24h', 0),
        ];

        return view('facilita-vida.index', [
            'hospitals' => $this->networkService->facilitaHospitals($filters, 9),
            'provinces' => $this->networkService->provinces(),
            'filters' => $filters,
            'networkService' => $this->networkService,
            'canAccessTriage' => $canAccessTriage,
        ]);
    }

    public function hospitalDashboard()
    {
        return view('facilita-vida.dashboard');
    }
}
