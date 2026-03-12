<?php

namespace App\Services\Triage\Contracts;

interface AIInferenceService
{
    /**
     * @param  array<string, mixed>  $patientData
     * @return array{
     *     risk_score: float|int,
     *     urgency_level: string,
     *     probable_conditions: array<int, array{nome: string, probabilidade: float|int}>,
     *     recommended_specialty: string,
     *     confidence_score: float|int
     * }
     */
    public function analyze(array $patientData): array;
}
