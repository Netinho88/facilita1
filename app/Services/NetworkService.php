<?php

namespace App\Services;

use App\Models\FacilitaVida\Hospital;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;

class NetworkService
{
    public function hospitalNetwork(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $query = $this->baseApprovedHospitalQuery();

        if (!empty($filters['provincia'])) {
            $query->where('provincia', $filters['provincia']);
        }

        if (!empty($filters['tipo'])) {
            $query->where('tipo', $filters['tipo']);
        }

        if (!empty($filters['especialidade'])) {
            $specialty = trim((string) $filters['especialidade']);
            $query->whereHas('specialists', function (Builder $specialistQuery) use ($specialty) {
                $specialistQuery->where('ativo', true)->where('especialidade', 'like', '%'.$specialty.'%');
            });
        }

        if (!empty($filters['critico']) && (int) $filters['critico'] === 1) {
            $query->whereHas('bloodStocks', function (Builder $stockQuery) {
                $stockQuery->where('status', 'critico');
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function facilitaHospitals(array $filters = [], int $perPage = 9): LengthAwarePaginator
    {
        $query = $this->baseApprovedHospitalQuery();

        if (!empty($filters['provincia'])) {
            $query->where('provincia', $filters['provincia']);
        }

        if (!empty($filters['tipo'])) {
            $query->where('tipo', $filters['tipo']);
        }

        if (!empty($filters['banco_sangue']) && (int) $filters['banco_sangue'] === 1) {
            $query->where('tipo', 'banco_sangue');
        }

        if (!empty($filters['atendimento_24h']) && (int) $filters['atendimento_24h'] === 1) {
            $query->where('atendimento_24h', true);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function provinces(): Collection
    {
        return Cache::remember('network:approved_provinces', now()->addMinutes(20), function () {
            return Hospital::query()
                ->where('status', 'aprovado')
                ->whereNotNull('provincia')
                ->select('provincia')
                ->distinct()
                ->orderBy('provincia')
                ->pluck('provincia');
        });
    }

    public function stockStatusForHospital(Hospital $hospital): string
    {
        $statuses = $hospital->bloodStocks->pluck('status')->filter()->values();
        if ($statuses->contains('critico')) {
            return 'critico';
        }
        if ($statuses->contains('baixo')) {
            return 'baixo';
        }
        if ($statuses->contains('normal')) {
            return 'normal';
        }

        return 'indefinido';
    }

    public function specialtiesSummary(Hospital $hospital, int $limit = 3): array
    {
        return $hospital->specialists
            ->where('ativo', true)
            ->pluck('especialidade')
            ->filter()
            ->unique()
            ->take($limit)
            ->values()
            ->all();
    }

    private function baseApprovedHospitalQuery(): Builder
    {
        return Hospital::query()
            ->where('status', 'aprovado')
            ->with([
                'specialists' => function ($query) {
                    $query->where('ativo', true)->select('id', 'hospital_id', 'especialidade', 'nome', 'ativo');
                },
                'bloodStocks' => function ($query) {
                    $query->select('id', 'hospital_id', 'status', 'blood_type');
                },
                'donationRequests' => function ($query) {
                    $query->where('status', 'ativo')->select('id', 'hospital_id', 'status');
                },
            ])
            ->orderBy('nome_oficial');
    }
}
