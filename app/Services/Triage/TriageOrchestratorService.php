<?php

namespace App\Services\Triage;

use App\Models\FacilitaVida\TriageSession;
use App\Services\AuditCore\AuditLoggerService;
use App\Services\Triage\Contracts\AIInferenceService;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TriageOrchestratorService
{
    public function __construct(
        private HospitalMatchingService $hospitalMatchingService,
        private TriageAuditService $triageAuditService,
        private TriageEpidemiologyService $triageEpidemiologyService,
        private RuleBasedEngine $ruleBasedEngine,
        private AuditLoggerService $auditLoggerService,
        private AIResponseValidator $aiResponseValidator
    ) {
    }

    public function run(User $user, array $payload, ?string $ip = null): array
    {
        $start = microtime(true);
        $patientData = $this->normalizePayload($payload);
        $providerMeta = $this->providerMeta();
        $providerName = (string) ($providerMeta['name'] ?? 'rule_based');
        $modelVersion = (string) ($providerMeta['model_version'] ?? 'rules.v1');

        $engine = $this->resolveInferenceEngine($providerMeta);
        $rawAnalysis = $engine->analyze($patientData);
        $analysis = $this->resolveValidatedAnalysis($rawAnalysis, $patientData, $providerName);
        $analysis = $this->applySafetyOverrides($analysis, $patientData);

        $meta = (array) ($analysis['_meta'] ?? []);
        $aiModel = (string) ($meta['ai_model'] ?? $modelVersion);
        $responseTimeMs = (int) ($meta['response_time_ms'] ?? 0);
        $aiPayloadHash = (string) ($meta['response_hash'] ?? hash('sha256', json_encode($analysis, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)));

        $session = DB::transaction(function () use ($user, $patientData, $analysis, $providerName, $modelVersion, $aiModel, $responseTimeMs, $aiPayloadHash) {
            /** @var TriageSession $session */
            $session = TriageSession::create([
                'user_id' => $user->id,
                'idade' => $patientData['idade'],
                'sexo' => $patientData['sexo'],
                'localizacao' => $patientData['provincia'],
                'sintomas_json' => [
                    'main_symptoms' => $patientData['main_symptoms'],
                    'red_flags' => $patientData['red_flags'],
                    'risk_factors' => $patientData['risk_factors'],
                    'evolution_days' => $patientData['evolution_days'],
                    'intensity' => $patientData['intensity_label'],
                    'blood_type' => $patientData['blood_type'],
                    'is_pregnant' => $patientData['is_pregnant'],
                    'municipio' => $patientData['municipio'],
                    'doencas_pre_existentes' => $patientData['doencas_pre_existentes'],
                    'medicamentos_em_uso' => $patientData['medicamentos_em_uso'],
                ],
                'descricao_livre' => $patientData['descricao_livre'],
                'risk_score' => $analysis['risk_score'],
                'urgency_level' => $analysis['urgency_level'],
                'recommended_specialty' => $analysis['recommended_specialty'],
                'explanation_text' => $analysis['explanation_text'],
                'confidence_score' => $analysis['confidence_score'],
                'ai_provider' => $providerName,
                'ai_model' => $aiModel,
                'ai_model_version' => $modelVersion,
                'response_time_ms' => $responseTimeMs,
                'ai_confidence_score' => $analysis['confidence_score'],
                'ai_payload_hash' => $aiPayloadHash,
                'consent_accepted_at' => now(),
            ]);

            foreach ($analysis['probable_conditions'] as $condition) {
                $session->probableConditions()->create([
                    'condition_name' => (string) $condition['nome'],
                    'probability' => (float) $condition['probabilidade'],
                ]);
            }

            return $session;
        });

        $hospitals = $this->hospitalMatchingService
            ->match($analysis, $patientData)
            ->take(8)
            ->values();

        $this->triageEpidemiologyService->ingest($session, array_unique(array_merge(
            $patientData['main_symptoms'],
            $patientData['red_flags'],
            $patientData['risk_factors']
        )));

        $executionMs = (int) round((microtime(true) - $start) * 1000);
        $this->triageAuditService->log(
            $session->id,
            [
                'patient_data' => $patientData,
                'provider' => $providerName,
                'model_version' => $modelVersion,
                'prompt_hash' => $meta['prompt_hash'] ?? null,
            ],
            [
                'analysis' => $analysis,
                'hospital_ids' => $hospitals->pluck('id')->all(),
                'response_hash' => $meta['response_hash'] ?? null,
                'ai_model' => $aiModel,
            ],
            $ip,
            $responseTimeMs > 0 ? $responseTimeMs : $executionMs,
            $providerName
        );

        $this->auditLoggerService->log([
            'modulo' => 'triage',
            'entidade_tipo' => 'triage_session',
            'entidade_id' => (string) $session->id,
            'acao' => 'triage_execute',
            'usuario_id' => $user->id,
            'perfil_usuario' => (string) ($user->account_type ?: $user->type ?: 'user'),
            'hospital_id' => null,
            'ip' => $ip,
            'payload_resumo' => [
                'urgency_level' => $analysis['urgency_level'],
                'risk_score' => $analysis['risk_score'],
                'confidence_score' => $analysis['confidence_score'],
                'provider' => $providerName,
                'model_version' => $aiModel,
                'response_time_ms' => $responseTimeMs > 0 ? $responseTimeMs : $executionMs,
                'payload_hash' => $aiPayloadHash,
            ],
            'payload_full' => [
                'patient_data' => $patientData,
                'analysis' => $analysis,
            ],
            'nivel_risco' => 'critico',
        ]);

        return [
            'session' => $session->load('probableConditions'),
            'analysis' => $analysis,
            'hospitals' => $hospitals,
            'provider' => $providerName,
            'model_version' => $aiModel,
            'execution_time_ms' => $responseTimeMs > 0 ? $responseTimeMs : $executionMs,
            'confidence_warning_threshold' => (int) config('triage.confidence_warning_threshold', 60),
            'legal_notice' => (string) config('triage.legal_notice'),
        ];
    }

    private function resolveInferenceEngine(array $providerMeta): AIInferenceService
    {
        $class = (string) ($providerMeta['class'] ?? RuleBasedEngine::class);

        try {
            $engine = app($class);
        } catch (\Throwable $e) {
            return $this->ruleBasedEngine;
        }

        if (!$engine instanceof AIInferenceService) {
            return $this->ruleBasedEngine;
        }

        return $engine;
    }

    private function providerMeta(): array
    {
        $providerName = (string) config('triage.ai_provider', 'rule_based');
        $providers = (array) config('triage.providers', []);
        $meta = (array) ($providers[$providerName] ?? []);

        return [
            'name' => $providerName,
            'class' => (string) ($meta['class'] ?? RuleBasedEngine::class),
            'model_version' => (string) ($meta['model_version'] ?? 'rules.v1'),
        ];
    }

    private function sanitizeAnalysis(array $analysis): array
    {
        $riskScore = $this->clamp((float) ($analysis['risk_score'] ?? 0), 0, 10);
        $confidence = $this->clamp((float) ($analysis['confidence_score'] ?? 0), 0, 100);
        $urgency = (string) ($analysis['urgency_level'] ?? 'baixo');
        $specialty = trim((string) ($analysis['recommended_specialty'] ?? 'Clinica Geral'));
        $explanationText = trim((string) ($analysis['explanation_text'] ?? 'Com base nas informacoes fornecidas, seus sintomas podem estar associados a condicoes que exigem avaliacao medica.'));
        $conditions = (array) ($analysis['probable_conditions'] ?? []);

        if (!in_array($urgency, ['baixo', 'moderado', 'alto', 'emergencia'], true)) {
            throw new InvalidArgumentException('urgency_level invalido no motor de IA.');
        }

        $safeConditions = [];
        foreach ($conditions as $condition) {
            if (!is_array($condition)) {
                continue;
            }
            $name = trim((string) ($condition['nome'] ?? ''));
            if ($name === '') {
                continue;
            }
            $safeConditions[] = [
                'nome' => $name,
                'probabilidade' => $this->clamp((float) ($condition['probabilidade'] ?? 0), 0, 100),
            ];
        }

        if (empty($safeConditions)) {
            $safeConditions[] = [
                'nome' => 'Necessidade de avaliacao clinica presencial',
                'probabilidade' => 50.0,
            ];
        }

        $explanationText = $this->ensureExplanationQuality($explanationText, $conditions);

        return [
            'risk_score' => $riskScore,
            'urgency_level' => $urgency,
            'probable_conditions' => $safeConditions,
            'recommended_specialty' => $specialty !== '' ? $specialty : 'Clinica Geral',
            'explanation_text' => $explanationText,
            'confidence_score' => $confidence,
            '_meta' => (array) ($analysis['_meta'] ?? []),
        ];
    }

    private function normalizePayload(array $payload): array
    {
        $intensityValue = (int) ($payload['intensity'] ?? 0);

        return [
            'idade' => (int) ($payload['idade'] ?? 0),
            'sexo' => (string) ($payload['sexo'] ?? ''),
            'provincia' => trim((string) ($payload['localizacao'] ?? '')),
            'municipio' => trim((string) ($payload['municipio'] ?? '')),
            'main_symptoms' => array_values(array_unique((array) ($payload['main_symptoms'] ?? []))),
            'red_flags' => array_values(array_unique((array) ($payload['red_flags'] ?? []))),
            'risk_factors' => array_values(array_unique((array) ($payload['risk_factors'] ?? []))),
            'evolution_days' => (int) ($payload['evolution_days'] ?? 0),
            'intensity_value' => $intensityValue,
            'intensity_label' => $this->intensityLabel($intensityValue),
            'blood_type' => (string) ($payload['blood_type'] ?? ''),
            'is_pregnant' => (bool) ($payload['is_pregnant'] ?? false),
            'descricao_livre' => trim((string) ($payload['descricao_livre'] ?? '')),
            'doencas_pre_existentes' => array_values(array_unique((array) ($payload['doencas_pre_existentes'] ?? []))),
            'medicamentos_em_uso' => array_values(array_unique((array) ($payload['medicamentos_em_uso'] ?? []))),
        ];
    }

    private function resolveValidatedAnalysis(array $rawAnalysis, array $patientData, string $providerName): array
    {
        $validation = $this->aiResponseValidator->validate($rawAnalysis);
        if ($validation['valid']) {
            return $this->sanitizeAnalysis($rawAnalysis);
        }

        $fallback = $this->ruleBasedEngine->analyze($patientData);
        $fallback['explanation_text'] = 'Analise orientativa gerada por motor interno de seguranca clinica.';
        $fallback['_meta'] = array_merge((array) ($rawAnalysis['_meta'] ?? []), [
            'provider' => $providerName.'_fallback',
            'validation_errors' => $validation['errors'],
        ]);

        return $this->sanitizeAnalysis($fallback);
    }

    private function applySafetyOverrides(array $analysis, array $patientData): array
    {
        $criticalTerms = (array) config('triage.red_flag_terms', []);
        $description = mb_strtolower((string) ($patientData['descricao_livre'] ?? ''));
        $symptoms = array_map(fn ($value) => mb_strtolower((string) $value), (array) ($patientData['main_symptoms'] ?? []));

        $hasCritical = false;
        foreach ($criticalTerms as $term) {
            $normalizedTerm = mb_strtolower((string) $term);
            if ($normalizedTerm === '') {
                continue;
            }
            if (str_contains($description, $normalizedTerm) || in_array($normalizedTerm, $symptoms, true)) {
                $hasCritical = true;
                break;
            }
        }

        if (!$hasCritical) {
            return $analysis;
        }

        $analysis['urgency_level'] = 'emergencia';
        $analysis['risk_score'] = max((float) $analysis['risk_score'], 9.5);
        $analysis['recommended_specialty'] = 'Medicina de Emergencia';
        $analysis['explanation_text'] = 'Sinais criticos foram identificados. Recomendamos atendimento presencial imediato para avaliacao medica.';
        return $analysis;
    }

    private function intensityLabel(int $value): string
    {
        if ($value >= 8) {
            return 'alta';
        }
        if ($value >= 4) {
            return 'moderada';
        }
        return 'baixa';
    }

    private function ensureExplanationQuality(string $explanationText, array $conditions): string
    {
        $text = trim($explanationText);
        $genericPatterns = [
            'avaliacao medica',
            'nao representa diagnostico',
        ];

        $isGeneric = mb_strlen($text) < 90;
        foreach ($genericPatterns as $pattern) {
            if (!str_contains(mb_strtolower($text), mb_strtolower($pattern))) {
                $isGeneric = false;
                break;
            }
        }

        if (!$isGeneric) {
            return $text;
        }

        $topCondition = (string) ($conditions[0]['nome'] ?? 'condicoes clinicas diversas');
        $secondCondition = (string) ($conditions[1]['nome'] ?? '');
        if ($secondCondition !== '') {
            return "Com base nos dados informados, existe probabilidade de associacao com {$topCondition} e {$secondCondition}. Recomendamos avaliacao clinica presencial para confirmacao diagnostica e definicao de conduta.";
        }

        return "Com base nos dados informados, existe probabilidade de associacao com {$topCondition}. Recomendamos avaliacao clinica presencial para confirmacao diagnostica e definicao de conduta.";
    }

    private function clamp(float $value, float $min, float $max): float
    {
        return round(max($min, min($max, $value)), 2);
    }
}
