<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\BloodStock;
use App\Models\FacilitaVida\Hospital;
use App\Models\FacilitaVida\Specialist;
use App\Models\User;
use App\Services\HospitalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HospitalDashboardController extends Controller
{
    public function __construct(private HospitalService $hospitalService)
    {
    }

    public function dashboard(Request $request): View
    {
        $hospital = $this->resolveHospitalFromAuth($request);

        return view('hospital.dashboard', [
            'hospital' => $hospital->loadCount([
                'specialists',
                'donationRequests',
                'appointments',
                'teleconsultations',
                'activityLogs',
            ]),
            'activeEmergencies' => $hospital->donationRequests()->where('status', 'ativo')->count(),
            'criticalStocks' => $hospital->bloodStocks()->where('status', 'critico')->count(),
            'upcomingAppointments' => $hospital->appointments()->whereDate('data', '>=', now()->toDateString())->count(),
        ]);
    }

    public function bloodGroups(Request $request): View
    {
        $hospital = $this->resolveHospitalFromAuth($request);
        $group = trim((string) $request->query('blood_group', ''));

        $query = User::query()
            ->whereNotNull('blood_type')
            ->orderBy('name');

        if ($group !== '') {
            $query->where('blood_type', $group);
        }

        $users = $query->paginate(20)->withQueryString();

        $this->hospitalService->logAction(
            $hospital,
            'visualizar_grupo_sanguineo',
            null,
            'Consulta de grupos sanguineos por hospital aprovado.'
        );

        return view('hospital.blood-groups', [
            'hospital' => $hospital,
            'users' => $users,
            'bloodGroupFilter' => $group,
        ]);
    }

    public function settings(Request $request): View
    {
        return view('hospital.settings', [
            'hospital' => $this->resolveHospitalFromAuth($request),
        ]);
    }

    public function updateSettings(Request $request)
    {
        $hospital = $this->resolveHospitalFromAuth($request);

        $validated = $request->validate([
            'horario_funcionamento' => ['nullable', 'string', 'max:120'],
            'atendimento_24h' => ['nullable', 'boolean'],
            'aceita_seguro' => ['nullable', 'boolean'],
            'teleconsulta_ativa' => ['nullable', 'boolean'],
            'teleconsulta_preco' => ['nullable', 'numeric', 'min:0'],
            'teleconsulta_duracao_minutos' => ['nullable', 'integer', 'min:10', 'max:240'],
            'teleconsulta_video_provider' => ['nullable', 'string', 'max:80'],
            'descricao_institucional' => ['nullable', 'string', 'max:4000'],
            'foto_capa' => ['nullable', 'image', 'max:5120'],
            'logotipo' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('foto_capa')) {
            $validated['foto_capa'] = $request->file('foto_capa')->store('hospital/capas', 'public');
        }
        if ($request->hasFile('logotipo')) {
            $validated['logotipo'] = $request->file('logotipo')->store('hospital/logotipos', 'public');
        }

        $validated['atendimento_24h'] = $request->boolean('atendimento_24h');
        $validated['aceita_seguro'] = $request->boolean('aceita_seguro');
        $validated['teleconsulta_ativa'] = $request->boolean('teleconsulta_ativa');

        $hospital->update($validated);

        $this->hospitalService->logAction($hospital, 'atualizar_configuracoes', null, 'Configuracoes institucionais atualizadas.');

        return redirect()->route('hospital.settings')->with('status', 'Configuracoes atualizadas com sucesso.');
    }

    public function logs(Request $request): View
    {
        $hospital = $this->resolveHospitalFromAuth($request);

        return view('hospital.logs', [
            'hospital' => $hospital,
            'logs' => $hospital->activityLogs()->with('relatedUser:id,name,email')->latest()->paginate(30),
        ]);
    }

    public function publicShow(Request $request, int $id): View
    {
        $viewer = $request->user();
        if ($viewer && $viewer->isHospitalApproved() && $viewer->hospital) {
            $dailyViews = $viewer->hospital->activityLogs()
                ->where('acao', 'visualizar_perfil_hospital_rede')
                ->whereDate('created_at', now()->toDateString())
                ->count();

            if ($dailyViews >= 250) {
                abort(429, 'Limite diario de visualizacoes da rede atingido.');
            }
        }

        $hospital = Hospital::query()
            ->with([
                'specialists' => function ($query) {
                    $query->where('ativo', true)->orderBy('nome');
                },
                'bloodStocks',
            ])
            ->findOrFail($id);

        $stockLevels = BloodStock::query()
            ->selectRaw("SUM(CASE WHEN status = 'normal' THEN 1 ELSE 0 END) AS normal")
            ->selectRaw("SUM(CASE WHEN status = 'baixo' THEN 1 ELSE 0 END) AS baixo")
            ->selectRaw("SUM(CASE WHEN status = 'critico' THEN 1 ELSE 0 END) AS critico")
            ->where('hospital_id', $hospital->id)
            ->first();

        if ($viewer && $viewer->isHospitalApproved() && $viewer->hospital) {
            $this->hospitalService->logAction(
                $viewer->hospital,
                'visualizar_perfil_hospital_rede',
                null,
                'Visualizacao institucional do hospital '.$hospital->id
            );
        }

        return view('hospital.public-profile', [
            'hospital' => $hospital,
            'specialists' => $hospital->specialists,
            'bloodStocks' => $hospital->bloodStocks,
            'stockLevels' => $stockLevels,
            'activeRequests' => $hospital->donationRequests()->where('status', 'ativo')->latest()->take(6)->get(),
        ]);
    }

    private function resolveHospitalFromAuth(Request $request): Hospital
    {
        return $request->user()->hospital()->firstOrFail();
    }
}
