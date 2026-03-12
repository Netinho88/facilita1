<?php

namespace App\Services\Triage;

class TriageFrontendWizard
{
    public function schema(): array
    {
        return [
            'main_symptoms' => [
                'dor_toracica' => 'Dor toracica',
                'falta_ar' => 'Falta de ar',
                'febre' => 'Febre',
                'tosse' => 'Tosse',
                'cefaleia' => 'Dor de cabeca',
                'visao_turva' => 'Visao turva',
                'dor_abdominal' => 'Dor abdominal',
                'nausea' => 'Nausea',
                'palpitacoes' => 'Palpitacoes',
                'fadiga' => 'Fadiga intensa',
            ],
            'red_flags' => [
                'sangramento_ativo' => 'Sangramento ativo',
                'convulsao' => 'Convulsao',
                'desmaio' => 'Desmaio',
                'confusao_mental' => 'Confusao mental',
                'dor_subita_intensa' => 'Dor subita e intensa',
            ],
            'risk_factors' => [
                'hipertensao' => 'Hipertensao',
                'diabetes' => 'Diabetes',
                'cardiopatia' => 'Cardiopatia',
                'doenca_respiratoria' => 'Doenca respiratoria cronica',
                'imunossupressao' => 'Imunossupressao',
                'gravidez_alto_risco' => 'Gravidez de alto risco',
            ],
            'pre_existing_conditions' => [
                'hipertensao' => 'Hipertensao',
                'diabetes' => 'Diabetes',
                'asma' => 'Asma',
                'doenca_cardiaca' => 'Doenca cardiaca',
                'renal_cronica' => 'Doenca renal cronica',
                'nenhuma' => 'Nenhuma informada',
            ],
            'blood_types' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
            'sex_options' => ['feminino', 'masculino', 'outro'],
            'urgency_labels' => [
                'baixo' => 'Baixo',
                'moderado' => 'Moderado',
                'alto' => 'Alto',
                'emergencia' => 'Emergencia',
            ],
        ];
    }
}
