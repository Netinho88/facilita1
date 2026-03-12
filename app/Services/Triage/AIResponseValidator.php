<?php

namespace App\Services\Triage;

class AIResponseValidator
{
    public function validate(array $response): array
    {
        $errors = [];

        $required = [
            'risk_score',
            'urgency_level',
            'probable_conditions',
            'recommended_specialty',
            'explanation_text',
            'confidence_score',
        ];

        foreach ($required as $field) {
            if (!array_key_exists($field, $response)) {
                $errors[] = "Campo obrigatorio ausente: {$field}";
            }
        }

        $riskScore = (float) ($response['risk_score'] ?? -1);
        if ($riskScore < 0 || $riskScore > 10) {
            $errors[] = 'risk_score fora do intervalo 0-10.';
        }

        $urgency = (string) ($response['urgency_level'] ?? '');
        if (!in_array($urgency, ['baixo', 'moderado', 'alto', 'emergencia'], true)) {
            $errors[] = 'urgency_level invalido.';
        }

        $confidence = (float) ($response['confidence_score'] ?? -1);
        if ($confidence < 0 || $confidence > 100) {
            $errors[] = 'confidence_score fora do intervalo 0-100.';
        }

        $conditions = (array) ($response['probable_conditions'] ?? []);
        if (empty($conditions)) {
            $errors[] = 'probable_conditions vazio.';
        } else {
            foreach ($conditions as $index => $condition) {
                if (!is_array($condition)) {
                    $errors[] = "probable_conditions[{$index}] invalido.";
                    continue;
                }

                $name = trim((string) ($condition['nome'] ?? ''));
                $prob = (float) ($condition['probabilidade'] ?? -1);
                if ($name === '') {
                    $errors[] = "probable_conditions[{$index}].nome vazio.";
                }
                if ($prob < 0 || $prob > 100) {
                    $errors[] = "probable_conditions[{$index}].probabilidade fora de 0-100.";
                }
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }
}
