<?php

namespace App\Services;

use App\Models\FacilitaVida\Hospital;
use App\Models\User;
use Illuminate\Support\Collection;

class BloodMatchingService
{
    public function __construct(
        private HospitalService $hospitalService,
        private SystemConfigService $configService
    )
    {
    }

    public function matchDonors(int $hospitalId, string $bloodType, string $urgencia = 'normal'): Collection
    {
        $hospital = Hospital::query()->findOrFail($hospitalId);

        if (!$hospital->isApproved()) {
            abort(403, 'Matching permitido apenas para hospitais aprovados.');
        }

        $dailyLimit = 50;
        $todaySearches = $hospital->activityLogs()
            ->where('acao', 'match_doadores')
            ->whereDate('created_at', now()->toDateString())
            ->count();

        if ($todaySearches >= $dailyLimit) {
            abort(429, 'Limite diario de pesquisas de doadores atingido.');
        }

        $compatibles = $this->compatibleDonorTypes($bloodType);
        $hospitalLat = (float) $hospital->latitude;
        $hospitalLng = (float) $hospital->longitude;
        $settings = $this->configService->settings();
        $minDays = (int) ($settings->limite_doacao_dias ?? 90);

        $donorCandidates = User::query()
            ->where('is_donor', true)
            ->where('disponivel_emergencia', true)
            ->whereIn('blood_type', $compatibles)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with('userLevel')
            ->get()
            ->filter(function (User $user) use ($hospitalLat, $hospitalLng, $minDays) {
                $distance = $this->haversineKm($hospitalLat, $hospitalLng, (float) $user->latitude, (float) $user->longitude);
                $maxRadius = (int) ($user->raio_disponivel_km ?: 20);

                if ($distance > $maxRadius) {
                    return false;
                }

                if ($user->ultima_doacao && $user->ultima_doacao->diffInDays(now()) < $minDays) {
                    return false;
                }

                return true;
            })
            ->map(function (User $user) use ($hospitalLat, $hospitalLng) {
                $distance = $this->haversineKm($hospitalLat, $hospitalLng, (float) $user->latitude, (float) $user->longitude);
                $user->matching_distance_km = round($distance, 2);
                $user->matching_level_score = $this->levelScore(optional($user->userLevel)->nivel);
                $user->matching_source = 'doador';
                return $user;
            })
            ->values();

        $extraUsers = User::query()
            ->whereNotIn('id', $donorCandidates->pluck('id')->all())
            ->whereIn('type', ['user', 'needy'])
            ->where(function ($query) use ($bloodType) {
                $query->where('blood_type', $bloodType)
                    ->orWhere('blood_group', $bloodType);
            })
            ->with('userLevel')
            ->get()
            ->map(function (User $user) use ($hospitalLat, $hospitalLng) {
                if ($user->latitude !== null && $user->longitude !== null) {
                    $distance = $this->haversineKm($hospitalLat, $hospitalLng, (float) $user->latitude, (float) $user->longitude);
                    $user->matching_distance_km = round($distance, 2);
                } else {
                    $user->matching_distance_km = null;
                }

                $user->matching_level_score = $this->levelScore(optional($user->userLevel)->nivel);
                $user->matching_source = 'usuario';
                return $user;
            })
            ->values();

        $candidates = $donorCandidates
            ->concat($extraUsers)
            ->sort(function (User $a, User $b) {
                $sourceCompare = ($a->matching_source === 'doador' ? 0 : 1) <=> ($b->matching_source === 'doador' ? 0 : 1);
                if ($sourceCompare !== 0) {
                    return $sourceCompare;
                }

                $aDistance = $a->matching_distance_km ?? 999999;
                $bDistance = $b->matching_distance_km ?? 999999;
                $distanceCompare = $aDistance <=> $bDistance;
                if ($distanceCompare !== 0) {
                    return $distanceCompare;
                }

                return $b->matching_level_score <=> $a->matching_level_score;
            })
            ->values();

        $this->hospitalService->logAction(
            $hospital,
            'match_doadores',
            null,
            'Pesquisa de doadores para '.$bloodType.' com urgencia '.$urgencia.'. Resultado: '.$candidates->count()
        );

        return $candidates;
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

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    private function levelScore(?string $nivel): int
    {
        return match ($nivel) {
            'diamante' => 4,
            'ouro' => 3,
            'prata' => 2,
            default => 1,
        };
    }
}
