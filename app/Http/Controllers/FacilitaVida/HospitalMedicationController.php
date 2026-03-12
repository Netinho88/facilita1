<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\HospitalMedication;
use App\Models\FacilitaVida\HospitalPharmacy;
use App\Services\HospitalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HospitalMedicationController extends Controller
{
    public function __construct(private HospitalService $hospitalService)
    {
    }

    public function index(Request $request): View
    {
        $hospital = $request->user()->hospital()->firstOrFail();

        return view('hospital.medications', [
            'hospital' => $hospital,
            'pharmacies' => $hospital->pharmacies()->where('ativo', true)->orderBy('nome')->get(),
            'medications' => HospitalMedication::query()
                ->whereHas('pharmacy', fn ($query) => $query->where('hospital_id', $hospital->id))
                ->with('pharmacy:id,nome')
                ->latest()
                ->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $hospital = $request->user()->hospital()->firstOrFail();

        $validated = $request->validate([
            'hospital_pharmacy_id' => ['required', 'integer', 'exists:hospital_pharmacies,id'],
            'nome_medicamento' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string', 'max:2000'],
            'quantidade_disponivel' => ['required', 'integer', 'min:0'],
            'preco' => ['nullable', 'numeric', 'min:0'],
            'exige_receita' => ['nullable', 'boolean'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $pharmacy = HospitalPharmacy::query()->findOrFail((int) $validated['hospital_pharmacy_id']);
        abort_unless($pharmacy->hospital_id === $hospital->id, 403);

        $medication = HospitalMedication::create([
            'hospital_pharmacy_id' => $pharmacy->id,
            'nome_medicamento' => $validated['nome_medicamento'],
            'descricao' => $validated['descricao'] ?? null,
            'quantidade_disponivel' => $validated['quantidade_disponivel'],
            'preco' => $validated['preco'] ?? null,
            'exige_receita' => $request->boolean('exige_receita', true),
            'ativo' => $request->boolean('ativo', true),
        ]);

        $this->hospitalService->logAction($hospital, 'criar_medicamento', null, 'Medicamento criado: '.$medication->nome_medicamento);

        return back()->with('status', 'Medicamento cadastrado com sucesso.');
    }

    public function update(Request $request, HospitalMedication $hospitalMedication): RedirectResponse
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($hospitalMedication->pharmacy && $hospitalMedication->pharmacy->hospital_id === $hospital->id, 403);

        $validated = $request->validate([
            'nome_medicamento' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string', 'max:2000'],
            'quantidade_disponivel' => ['required', 'integer', 'min:0'],
            'preco' => ['nullable', 'numeric', 'min:0'],
            'exige_receita' => ['nullable', 'boolean'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $hospitalMedication->update([
            'nome_medicamento' => $validated['nome_medicamento'],
            'descricao' => $validated['descricao'] ?? null,
            'quantidade_disponivel' => $validated['quantidade_disponivel'],
            'preco' => $validated['preco'] ?? null,
            'exige_receita' => $request->boolean('exige_receita', true),
            'ativo' => $request->boolean('ativo', true),
        ]);

        $this->hospitalService->logAction($hospital, 'atualizar_medicamento', null, 'Medicamento atualizado: '.$hospitalMedication->nome_medicamento);

        return back()->with('status', 'Medicamento atualizado.');
    }

    public function toggle(Request $request, HospitalMedication $hospitalMedication): RedirectResponse
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($hospitalMedication->pharmacy && $hospitalMedication->pharmacy->hospital_id === $hospital->id, 403);

        $hospitalMedication->update(['ativo' => !$hospitalMedication->ativo]);
        $this->hospitalService->logAction($hospital, 'toggle_medicamento', null, 'Medicamento '.$hospitalMedication->nome_medicamento.' '.($hospitalMedication->ativo ? 'ativado' : 'desativado').'.');

        return back()->with('status', 'Status do medicamento atualizado.');
    }
}

