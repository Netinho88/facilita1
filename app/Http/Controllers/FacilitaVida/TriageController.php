<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Services\Triage\TriageFrontendWizard;
use App\Services\Triage\TriageOrchestratorService;
use App\Models\FacilitaVida\TriageSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TriageController extends Controller
{
    public function __construct(
        private TriageOrchestratorService $triageOrchestratorService,
        private TriageFrontendWizard $triageFrontendWizard
    ) {
    }

    public function create(Request $request): View
    {
        return view('facilita-vida.triage-wizard', [
            'wizard' => $this->triageFrontendWizard->schema(),
            'legalNotice' => (string) config('triage.legal_notice'),
            'startedAt' => now()->timestamp,
        ]);
    }

    public function store(Request $request): View|Response|RedirectResponse
    {
        $isAdmin = (bool) optional($request->user())->is_admin;
        $schema = $this->triageFrontendWizard->schema();
        $allowedMain = array_keys($schema['main_symptoms']);
        $allowedRedFlags = array_keys($schema['red_flags']);
        $allowedRiskFactors = array_keys($schema['risk_factors']);
        $allowedPreExisting = array_keys($schema['pre_existing_conditions']);

        $validated = $request->validate([
            'consent_accepted' => ['required', 'accepted'],
            'idade' => ['required', 'integer', 'min:1', 'max:120'],
            'sexo' => ['required', Rule::in($schema['sex_options'])],
            'localizacao' => ['required', 'string', 'max:120'],
            'municipio' => ['required', 'string', 'max:120'],
            'main_symptoms' => ['required', 'array', 'min:1'],
            'main_symptoms.*' => ['string', Rule::in($allowedMain)],
            'red_flags' => ['nullable', 'array'],
            'red_flags.*' => ['string', Rule::in($allowedRedFlags)],
            'risk_factors' => ['nullable', 'array'],
            'risk_factors.*' => ['string', Rule::in($allowedRiskFactors)],
            'doencas_pre_existentes' => ['nullable', 'array'],
            'doencas_pre_existentes.*' => ['string', Rule::in($allowedPreExisting)],
            'medicamentos_em_uso_raw' => ['nullable', 'string', 'max:500'],
            'descricao_livre' => ['required', 'string', 'min:20', 'max:1000'],
            'evolution_days' => ['required', 'integer', 'min:0', 'max:365'],
            'intensity' => ['required', 'integer', 'min:1', 'max:10'],
            'blood_type' => ['nullable', Rule::in($schema['blood_types'])],
            'is_pregnant' => ['nullable', 'boolean'],
            'wizard_started_at' => ['required', 'integer'],
            'website' => ['nullable', 'string', 'max:0'],
        ]);

        if (!$isAdmin && $this->isAutomatedTraffic($request)) {
            return response('Atividade automatizada detectada.', 429);
        }

        if (!$isAdmin) {
            $triagesLastHour = TriageSession::query()
                ->where('user_id', $request->user()->id)
                ->where('created_at', '>=', now()->subHour())
                ->count();
            if ($triagesLastHour >= 3) {
                return back()->withErrors([
                    'triage' => 'Limite de 3 triagens por hora atingido. Tente novamente mais tarde.',
                ])->withInput();
            }
        }

        $elapsed = now()->timestamp - (int) $validated['wizard_started_at'];
        $minDuration = (int) config('triage.min_completion_seconds', 6);
        if (!$isAdmin && $elapsed < $minDuration) {
            return back()
                ->withErrors(['triage' => 'Tempo de preenchimento muito curto. Revise os dados clinicos.'])
                ->withInput();
        }

        $validated['descricao_livre'] = $this->sanitizeFreeText((string) $validated['descricao_livre']);
        if (mb_strlen($validated['descricao_livre']) < 20) {
            return back()->withErrors([
                'descricao_livre' => 'A descricao detalhada deve ter pelo menos 20 caracteres apos sanitizacao.',
            ])->withInput();
        }
        $validated['medicamentos_em_uso'] = $this->parseCommaSeparated((string) ($validated['medicamentos_em_uso_raw'] ?? ''));
        unset($validated['medicamentos_em_uso_raw']);

        $result = $this->triageOrchestratorService->run($request->user(), $validated, $request->ip());

        return view('facilita-vida.triage-result', [
            'result' => $result,
            'wizard' => $schema,
        ]);
    }

    private function isAutomatedTraffic(Request $request): bool
    {
        if ($request->filled('website')) {
            return true;
        }

        $ua = strtolower((string) $request->userAgent());
        foreach (['bot', 'spider', 'crawler', 'curl/', 'wget/', 'python-requests'] as $signature) {
            if (str_contains($ua, $signature)) {
                return true;
            }
        }

        return false;
    }

    private function sanitizeFreeText(string $value): string
    {
        $value = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $value) ?? $value;
        $value = strip_tags($value);
        $value = preg_replace('/\s+/', ' ', $value) ?? $value;
        return trim($value);
    }

    private function parseCommaSeparated(string $input): array
    {
        if (trim($input) === '') {
            return [];
        }

        $items = array_map('trim', explode(',', $input));
        $items = array_values(array_filter($items, fn ($item) => $item !== ''));
        $items = array_map(fn ($item) => mb_substr($item, 0, 80), $items);
        return array_slice(array_values(array_unique($items)), 0, 15);
    }
}
