<?php

namespace App\Services\Triage;

use App\Services\Triage\Contracts\AIInferenceService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class ExternalAIProvider implements AIInferenceService
{
    public function __construct(private RuleBasedEngine $fallbackEngine)
    {
    }

    public function analyze(array $patientData): array
    {
        $requestData = $this->buildUserData($patientData);
        $requestHash = hash('sha256', json_encode($requestData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $cacheKey = 'triage:external:'.$requestHash;

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            $cached['_meta']['cached'] = true;
            return $cached;
        }

        $endpoint = (string) config('triage.external.endpoint', '');
        $apiKey = (string) config('triage.external.api_key', '');
        $model = (string) config('triage.external.model', 'medical-triage-v1');
        $timeoutSeconds = (int) config('triage.external.timeout_seconds', 10);
        $cacheSeconds = (int) config('triage.external.cache_seconds', 3600);

        if ($endpoint === '' || $apiKey === '') {
            $fallback = $this->fallbackEngine->analyze($patientData);
            $fallback['explanation_text'] = 'Avaliacao orientativa gerada por motor interno de seguranca.';
            $fallback['_meta'] = [
                'provider' => 'rule_based_fallback',
                'ai_model' => 'rules.v1',
                'prompt_hash' => null,
                'response_hash' => null,
                'response_time_ms' => 0,
                'cached' => false,
            ];
            return $fallback;
        }

        $systemMessage = 'Voce e um assistente de triagem medica inicial. Nao forneca diagnostico definitivo. Utilize linguagem probabilistica. Classifique risco com base clinica. Retorne resposta apenas em JSON estruturado. Nao inclua texto fora do JSON.';
        $promptPayload = [
            'model' => $model,
            'messages' => [
                ['role' => 'system', 'content' => $systemMessage],
                ['role' => 'user', 'content' => json_encode($requestData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)],
            ],
            'temperature' => 0.2,
            'response_format' => ['type' => 'json_object'],
        ];
        $promptHash = hash('sha256', json_encode($promptPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $start = microtime(true);
        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->retry(1, 250)
                ->timeout($timeoutSeconds)
                ->post($endpoint, $promptPayload);

            if (!$response->successful()) {
                throw new \RuntimeException('Resposta nao-sucesso da IA externa.');
            }

            $json = $response->json();
            $content = data_get($json, 'choices.0.message.content');
            if (!is_string($content) || trim($content) === '') {
                throw new \RuntimeException('Conteudo vazio da IA externa.');
            }

            $parsed = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
            $elapsedMs = (int) round((microtime(true) - $start) * 1000);
            $responseHash = hash('sha256', $content);

            $result = array_merge($parsed, [
                '_meta' => [
                    'provider' => 'external',
                    'ai_model' => $model,
                    'prompt_hash' => $promptHash,
                    'response_hash' => $responseHash,
                    'response_time_ms' => $elapsedMs,
                    'cached' => false,
                ],
            ]);

            Cache::put($cacheKey, $result, $cacheSeconds);
            return $result;
        } catch (Throwable $e) {
            $fallback = $this->fallbackEngine->analyze($patientData);
            $fallback['explanation_text'] = 'Analise orientativa por fallback interno devido indisponibilidade temporaria do provedor externo.';
            $fallback['_meta'] = [
                'provider' => 'rule_based_fallback',
                'ai_model' => 'rules.v1',
                'prompt_hash' => $promptHash,
                'response_hash' => null,
                'response_time_ms' => (int) round((microtime(true) - $start) * 1000),
                'cached' => false,
                'error' => $e->getMessage(),
            ];
            return $fallback;
        }
    }

    private function buildUserData(array $patientData): array
    {
        return [
            'idade' => (int) ($patientData['idade'] ?? 0),
            'sexo' => (string) ($patientData['sexo'] ?? ''),
            'localizacao' => [
                'provincia' => (string) ($patientData['provincia'] ?? $patientData['localizacao'] ?? ''),
                'municipio' => (string) ($patientData['municipio'] ?? ''),
            ],
            'sintomas_selecionados' => (array) ($patientData['main_symptoms'] ?? []),
            'descricao_livre' => (string) ($patientData['descricao_livre'] ?? ''),
            'duracao_dias' => (int) ($patientData['evolution_days'] ?? 0),
            'intensidade' => (string) ($patientData['intensity_label'] ?? 'moderada'),
            'doencas_pre_existentes' => (array) ($patientData['doencas_pre_existentes'] ?? []),
            'medicamentos_em_uso' => (array) ($patientData['medicamentos_em_uso'] ?? []),
        ];
    }
}
