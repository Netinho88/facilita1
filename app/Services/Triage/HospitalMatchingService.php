<?php

namespace App\Services\Triage;

use App\Models\FacilitaVida\Hospital;
use Illuminate\Support\Collection;

class HospitalMatchingService
{
    /**
     * @param  array<string, mixed>  $analysis
     * @param  array<string, mixed>  $patientData
     * @return Collection<int, Hospital>
     */
    public function match(array $analysis, array $patientData): Collection
    {
        $specialty = (string) ($analysis['recommended_specialty'] ?? 'Clinica Geral');
        $urgency = (string) ($analysis['urgency_level'] ?? 'baixo');
        $bloodType = (string) ($patientData['blood_type'] ?? '');
        $province = mb_strtolower(trim((string) ($patientData['provincia'] ?? '')));
        $municipio = mb_strtolower(trim((string) ($patientData['municipio'] ?? '')));

        $hospitals = Hospital::query()
            ->where('status', 'aprovado')
            ->with([
                'specialists' => function ($query) {
                    $query->where('ativo', true)->select('id', 'hospital_id', 'especialidade', 'ativo');
                },
                'donationRequests' => function ($query) {
                    $query->where('status', 'ativo')->select('id', 'hospital_id', 'urgencia', 'status');
                },
                'bloodStocks' => function ($query) {
                    $query->select('id', 'hospital_id', 'blood_type', 'quantidade', 'status');
                },
                'reviews' => function ($query) {
                    $query->select('id', 'hospital_id', 'rating');
                },
            ])
            ->get();

        return $hospitals
            ->map(function (Hospital $hospital) use ($specialty, $urgency, $bloodType, $province, $municipio) {
                $score = 0.0;
                $reasons = [];
                $hospitalProvince = mb_strtolower((string) $hospital->provincia);
                $hospitalMunicipio = mb_strtolower((string) $hospital->municipio);

                if ($municipio !== '' && $municipio === $hospitalMunicipio) {
                    $score += 22;
                    $reasons[] = 'Mesmo municipio';
                } elseif ($province !== '' && $province === $hospitalProvince) {
                    $score += 12;
                    $reasons[] = 'Mesma provincia';
                }

                $hasSpecialty = $hospital->specialists->contains(function ($specialist) use ($specialty) {
                    return stripos((string) $specialist->especialidade, $specialty) !== false;
                });

                if ($hasSpecialty) {
                    $score += 35;
                    $reasons[] = 'Especialidade compativel';
                }

                $hasEmergencyFlow = $hospital->atendimento_24h
                    || $hospital->donationRequests->contains(fn ($request) => $request->urgencia === 'emergencia');

                if ($urgency === 'emergencia') {
                    if ($hasEmergencyFlow) {
                        $score += 30;
                        $reasons[] = 'Fluxo de emergencia ativo';
                    }
                } elseif ($urgency === 'alto') {
                    $score += $hasEmergencyFlow ? 22 : 10;
                } else {
                    $score += $hospital->atendimento_24h ? 10 : 6;
                }

                if ($bloodType !== '' && $this->hasCompatibleBlood($hospital, $bloodType)) {
                    $score += 15;
                    $reasons[] = 'Estoque de sangue compativel';
                }

                $avgRating = round((float) $hospital->reviews->avg('rating'), 2);
                if ($avgRating > 0) {
                    $score += min(15, ($avgRating / 5) * 15);
                    $reasons[] = 'Boa avaliacao de pacientes';
                }

                // Campo de capacidade preparado para integracao futura.
                $capacityFactor = 1.0;
                $score += 5 * $capacityFactor;

                $hospital->triage_match_score = round($score, 2);
                $hospital->triage_match_reasons = $reasons;
                $hospital->triage_avg_rating = $avgRating;
                $hospital->triage_has_emergency = $hasEmergencyFlow;

                return $hospital;
            })
            ->sortByDesc('triage_match_score')
            ->values();
    }

    private function hasCompatibleBlood(Hospital $hospital, string $patientBloodType): bool
    {
        $compatible = $this->compatibleDonorTypes($patientBloodType);
        return $hospital->bloodStocks->contains(function ($stock) use ($compatible) {
            return in_array((string) $stock->blood_type, $compatible, true)
                && (int) $stock->quantidade > 0;
        });
    }

    private function compatibleDonorTypes(string $requestedBloodType): array
    {
        $map = [
            'O-' => ['O-'],
            'O+' => ['O-', 'O+'],
            'A-' => ['O-', 'A-'],
            'A+' => ['O-', 'O+', 'A-', 'A+'],
            'B-' => ['O-', 'B-'],
            'B+' => ['O-', 'O+', 'B-', 'B+'],
            'AB-' => ['O-', 'A-', 'B-', 'AB-'],
            'AB+' => ['O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+'],
        ];

        return $map[$requestedBloodType] ?? [$requestedBloodType];
    }
}
