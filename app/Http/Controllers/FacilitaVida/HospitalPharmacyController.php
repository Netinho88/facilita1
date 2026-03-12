<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\HospitalPharmacy;
use App\Services\HospitalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HospitalPharmacyController extends Controller
{
    public function __construct(private HospitalService $hospitalService)
    {
    }

    public function index(Request $request): View
    {
        $hospital = $request->user()->hospital()->firstOrFail();

        return view('hospital.pharmacies', [
            'hospital' => $hospital,
            'pharmacies' => $hospital->pharmacies()->latest()->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $hospital = $request->user()->hospital()->firstOrFail();

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'responsavel_nome' => ['required', 'string', 'max:255'],
            'telefone' => ['required', 'string', 'max:30'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $pharmacy = $hospital->pharmacies()->create([
            'nome' => $validated['nome'],
            'responsavel_nome' => $validated['responsavel_nome'],
            'telefone' => $validated['telefone'],
            'ativo' => $request->boolean('ativo', true),
        ]);

        $this->hospitalService->logAction($hospital, 'criar_farmacia_interna', null, 'Farmacia interna criada: '.$pharmacy->nome);

        return back()->with('status', 'Farmacia interna criada com sucesso.');
    }

    public function update(Request $request, HospitalPharmacy $hospitalPharmacy): RedirectResponse
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($hospitalPharmacy->hospital_id === $hospital->id, 403);

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'responsavel_nome' => ['required', 'string', 'max:255'],
            'telefone' => ['required', 'string', 'max:30'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $hospitalPharmacy->update([
            'nome' => $validated['nome'],
            'responsavel_nome' => $validated['responsavel_nome'],
            'telefone' => $validated['telefone'],
            'ativo' => $request->boolean('ativo'),
        ]);

        $this->hospitalService->logAction($hospital, 'atualizar_farmacia_interna', null, 'Farmacia interna atualizada: '.$hospitalPharmacy->nome);

        return back()->with('status', 'Farmacia interna atualizada.');
    }

    public function toggle(Request $request, HospitalPharmacy $hospitalPharmacy): RedirectResponse
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($hospitalPharmacy->hospital_id === $hospital->id, 403);

        $hospitalPharmacy->update(['ativo' => !$hospitalPharmacy->ativo]);
        $this->hospitalService->logAction($hospital, 'toggle_farmacia_interna', null, 'Farmacia '.$hospitalPharmacy->nome.' '.($hospitalPharmacy->ativo ? 'ativada' : 'desativada').'.');

        return back()->with('status', 'Status da farmacia atualizado.');
    }
}

