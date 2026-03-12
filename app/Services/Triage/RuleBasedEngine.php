<?php

namespace App\Services\Triage;

use App\Models\FacilitaVida\MedicalSymptomWeight;
use App\Services\Triage\Contracts\AIInferenceService;

class RuleBasedEngine implements AIInferenceService
{
    public function analyze(array $patientData): array
    {
        $selectedKeys = array_values(array_unique(array_filter(array_merge(
            (array) ($patientData['main_symptoms'] ?? []),
            (array) ($patientData['red_flags'] ?? []),
            (array) ($patientData['risk_factors'] ?? [])
        ))));

        $weightMap = $this->weightsFromDatabase();
        $defaultWeights = $this->defaultWeights();
        $score = 0.0;

        foreach ($selectedKeys as $key) {
            $score += (float) ($weightMap[$key] ?? $defaultWeights[$key] ?? 0);
        }

        $intensity = (int) ($patientData['intensity_value'] ?? $patientData['intensity'] ?? 0);
        $evolutionDays = (int) ($patientData['evolution_days'] ?? 0);
        $score += max(0, min(10, $intensity)) * 2.4;

        if ($evolutionDays <= 1) {
            $score += 8;
        } elseif ($evolutionDays <= 3) {
            $score += 5;
        } elseif ($evolutionDays >= 14) {
            $score += 3;
        }

        if ((int) ($patientData['idade'] ?? 0) >= 65) {
            $score += 8;
        }

        if (!empty($patientData['is_pregnant'])) {
            $score += 6;
        }

        $riskScore = $this->clamp($score / 10, 0, 10);
        $urgency = $this->urgencyByScore($riskScore, (array) ($patientData['red_flags'] ?? []));
        $conditions = $this->inferConditions($patientData, $riskScore);
        $specialty = $this->suggestSpecialty($patientData, $urgency);
        $confidence = $this->confidence($patientData, $conditions);
        $explanationText = $this->buildExplanation($patientData, $conditions, $urgency, $specialty);

        return [
            'risk_score' => $riskScore,
            'urgency_level' => $urgency,
            'probable_conditions' => $conditions,
            'recommended_specialty' => $specialty,
            'explanation_text' => $explanationText,
            'confidence_score' => $confidence,
        ];
    }

    private function urgencyByScore(float $riskScore, array $redFlags): string
    {
        if (!empty($redFlags) && count($redFlags) >= 2) {
            return 'emergencia';
        }

        if ($riskScore >= 8.5) {
            return 'emergencia';
        }
        if ($riskScore >= 6.5) {
            return 'alto';
        }
        if ($riskScore >= 3.5) {
            return 'moderado';
        }
        return 'baixo';
    }

    private function inferConditions(array $patientData, float $riskScore): array
    {
        $symptoms = (array) ($patientData['main_symptoms'] ?? []);
        $riskFactors = (array) ($patientData['risk_factors'] ?? []);
        $conditions = [];

        if ($this->hasAll($symptoms, ['dor_toracica', 'falta_ar'])) {
            $conditions[] = ['nome' => 'Sindroma coronaria aguda (hipotese)', 'probabilidade' => 78];
        }

        if ($this->hasAll($symptoms, ['febre', 'tosse'])) {
            $conditions[] = ['nome' => 'Infeccao respiratoria (hipotese)', 'probabilidade' => 72];
        }

        if ($this->hasAll($symptoms, ['cefaleia', 'visao_turva']) || $this->hasAll($symptoms, ['cefaleia', 'vomito'])) {
            $base = in_array('hipertensao', $riskFactors, true) ? 74 : 61;
            $conditions[] = ['nome' => 'Crise neurologica/hipertensiva (hipotese)', 'probabilidade' => $base];
        }

        if ($this->hasAll($symptoms, ['dor_abdominal', 'nausea'])) {
            $conditions[] = ['nome' => 'Disturbio gastrointestinal (hipotese)', 'probabilidade' => 66];
        }

        if ($this->hasAll($symptoms, ['palpitacoes', 'fadiga'])) {
            $conditions[] = ['nome' => 'Evento cardiovascular funcional (hipotese)', 'probabilidade' => 58];
        }

        if (empty($conditions)) {
            $fallback = $riskScore >= 6.5 ? 69 : 52;
            $conditions[] = ['nome' => 'Necessidade de avaliacao clinica presencial', 'probabilidade' => $fallback];
        }

        usort($conditions, fn ($a, $b) => $b['probabilidade'] <=> $a['probabilidade']);
        return array_slice($conditions, 0, 4);
    }

    private function suggestSpecialty(array $patientData, string $urgency): string
    {
        if ($urgency === 'emergencia') {
            return 'Medicina de Emergencia';
        }

        $symptoms = (array) ($patientData['main_symptoms'] ?? []);

        if ($this->hasAny($symptoms, ['dor_toracica', 'palpitacoes'])) {
            return 'Cardiologia';
        }
        if ($this->hasAny($symptoms, ['cefaleia', 'visao_turva'])) {
            return 'Neurologia';
        }
        if ($this->hasAny($symptoms, ['dor_abdominal', 'nausea'])) {
            return 'Gastroenterologia';
        }
        if ($this->hasAny($symptoms, ['tosse', 'falta_ar'])) {
            return 'Pneumologia';
        }

        return 'Clinica Geral';
    }

    private function confidence(array $patientData, array $conditions): float
    {
        $symptoms = (array) ($patientData['main_symptoms'] ?? []);
        $redFlags = (array) ($patientData['red_flags'] ?? []);
        $riskFactors = (array) ($patientData['risk_factors'] ?? []);
        $intensity = (int) ($patientData['intensity_value'] ?? $patientData['intensity'] ?? 0);
        $evolutionDays = (int) ($patientData['evolution_days'] ?? 0);

        $score = 45;
        $score += min(20, count($symptoms) * 4);
        $score += min(12, count($redFlags) * 4);
        $score += min(8, count($riskFactors) * 2);
        $score += ($intensity >= 1 && $intensity <= 10) ? 7 : 0;
        $score += ($evolutionDays >= 0) ? 6 : 0;
        $score += !empty($conditions) ? 6 : 0;

        return $this->clamp($score, 35, 95);
    }

    private function weightsFromDatabase(): array
    {
        return MedicalSymptomWeight::query()
            ->where('active', true)
            ->pluck('weight', 'symptom_key')
            ->map(fn ($value) => (float) $value)
            ->all();
    }

    private function defaultWeights(): array
    {
        return [
            'dor_toracica' => 24,
            'falta_ar' => 22,
            'febre' => 12,
            'tosse' => 10,
            'cefaleia' => 11,
            'visao_turva' => 16,
            'dor_abdominal' => 14,
            'nausea' => 10,
            'palpitacoes' => 18,
            'fadiga' => 8,
            'convulsao' => 30,
            'sangramento_ativo' => 28,
            'confusao_mental' => 26,
            'gravidez_alto_risco' => 18,
            'hipertensao' => 9,
            'diabetes' => 9,
            'cardiopatia' => 12,
            'doenca_respiratoria' => 11,
            'imunossupressao' => 14,
        ];
    }

    private function hasAll(array $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (!in_array($needle, $haystack, true)) {
                return false;
            }
        }
        return true;
    }

    private function hasAny(array $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (in_array($needle, $haystack, true)) {
                return true;
            }
        }
        return false;
    }

    private function clamp(float $value, float $min, float $max): float
    {
        return round(max($min, min($max, $value)), 2);
    }

    private function buildExplanation(array $patientData, array $conditions, string $urgency, string $specialty): string
    {
        $symptoms = (array) ($patientData['main_symptoms'] ?? []);
        $labelMap = [
            'dor_toracica' => 'dor toracica',
            'falta_ar' => 'falta de ar',
            'febre' => 'febre',
            'tosse' => 'tosse',
            'cefaleia' => 'dor de cabeca',
            'visao_turva' => 'visao turva',
            'dor_abdominal' => 'dor abdominal',
            'nausea' => 'nausea',
            'palpitacoes' => 'palpitacoes',
            'fadiga' => 'fadiga',
        ];

        $topSymptoms = [];
        foreach ($symptoms as $symptom) {
            if (isset($labelMap[$symptom])) {
                $topSymptoms[] = $labelMap[$symptom];
            }
        }
        $topSymptoms = array_slice(array_values(array_unique($topSymptoms)), 0, 4);

        $topCondition = (string) ($conditions[0]['nome'] ?? 'condicoes clinicas diversas');
        $urgencyLabel = strtoupper($urgency);
        $symptomText = !empty($topSymptoms) ? implode(', ', $topSymptoms) : 'sinais clinicos informados';

        return "Com base nos sintomas relatados ({$symptomText}), existe probabilidade de associacao com {$topCondition}. A classificacao orientativa atual e {$urgencyLabel}, com recomendacao de avaliacao em {$specialty}. Esta analise nao representa diagnostico definitivo.";
    }
}
