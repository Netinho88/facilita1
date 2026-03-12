<?php

return [
    'ai_provider' => env('TRIAGE_AI_PROVIDER', 'rule_based'),
    'providers' => [
        'rule_based' => [
            'class' => \App\Services\Triage\RuleBasedEngine::class,
            'model_version' => 'rules.v1',
        ],
        'external' => [
            'class' => \App\Services\Triage\ExternalAIProvider::class,
            'model_version' => env('TRIAGE_AI_MODEL_VERSION', 'external.pending'),
        ],
    ],
    'external' => [
        'endpoint' => env('TRIAGE_EXTERNAL_ENDPOINT', ''),
        'api_key' => env('TRIAGE_EXTERNAL_API_KEY', ''),
        'model' => env('TRIAGE_EXTERNAL_MODEL', 'medical-triage-v1'),
        'timeout_seconds' => (int) env('TRIAGE_EXTERNAL_TIMEOUT', 10),
        'cache_seconds' => (int) env('TRIAGE_EXTERNAL_CACHE_SECONDS', 3600),
    ],
    'min_completion_seconds' => (int) env('TRIAGE_MIN_COMPLETION_SECONDS', 6),
    'legal_notice' => 'Este sistema utiliza Inteligencia Artificial para apoio a decisao e nao substitui avaliacao medica presencial.',
    'confidence_warning_threshold' => (int) env('TRIAGE_CONFIDENCE_WARNING_THRESHOLD', 60),
    'red_flag_terms' => [
        'dor no peito intensa',
        'dor_toracica',
        'falta de ar',
        'falta_ar',
        'perda de consciencia',
        'sangramento intenso',
        'sangramento_ativo',
    ],
];
