<?php

namespace App\Services;

use App\Models\FacilitaVida\Appointment;
use App\Models\FacilitaVida\DonationHistory;
use App\Models\FacilitaVida\DonationRequest;
use App\Models\FacilitaVida\Hospital;
use App\Models\FacilitaVida\HospitalPharmacy;
use App\Models\FacilitaVida\Prescription;
use App\Models\FacilitaVida\UserLevel;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminStatisticsService
{
    public function nationalIndicators(): array
    {
        return [
            'total_hospitals' => Hospital::count(),
            'approved_hospitals' => Hospital::where('status', 'aprovado')->count(),
            'pending_hospitals' => Hospital::where('status', 'pendente')->count(),
            'total_pharmacies' => HospitalPharmacy::count(),
            'active_donors' => User::where('is_donor', true)->count(),
            'active_emergencies' => DonationRequest::where('status', 'ativo')->count(),
            'completed_appointments' => Appointment::where('status', 'concluido')->count(),
            'completed_teleconsultations' => DB::table('teleconsultations')->where('status', 'concluido')->count(),
            'issued_prescriptions' => Prescription::count(),
            'confirmed_donations' => DonationHistory::count(),
        ];
    }

    public function topHospitals(int $limit = 5): Collection
    {
        return Hospital::query()
            ->with('user:id,name')
            ->withCount([
                'appointments',
                'teleconsultations',
                'donationRequests',
            ])
            ->orderByRaw('(appointments_count + teleconsultations_count + donation_requests_count) DESC')
            ->limit($limit)
            ->get();
    }

    public function topDonors(int $limit = 10): Collection
    {
        return UserLevel::query()
            ->with('user:id,name,provincia')
            ->orderByDesc('total_pontos')
            ->limit($limit)
            ->get();
    }

    public function provinceSummary(): Collection
    {
        $donors = User::query()
            ->select('provincia', DB::raw('COUNT(*) as total'))
            ->where('is_donor', true)
            ->whereNotNull('provincia')
            ->groupBy('provincia')
            ->get()
            ->keyBy('provincia');

        $emergencies = DonationRequest::query()
            ->join('hospitals', 'hospitals.id', '=', 'donation_requests.hospital_id')
            ->select('hospitals.provincia', DB::raw('COUNT(*) as total'))
            ->where('donation_requests.status', 'ativo')
            ->groupBy('hospitals.provincia')
            ->get()
            ->keyBy('provincia');

        $stockAvg = DB::table('blood_stocks')
            ->join('hospitals', 'hospitals.id', '=', 'blood_stocks.hospital_id')
            ->select('hospitals.provincia', DB::raw('AVG(blood_stocks.quantidade) as avg_qtd'))
            ->groupBy('hospitals.provincia')
            ->get()
            ->keyBy('provincia');

        $responseRate = DB::table('donation_requests')
            ->join('hospitals', 'hospitals.id', '=', 'donation_requests.hospital_id')
            ->leftJoin('donation_responses', 'donation_responses.donation_request_id', '=', 'donation_requests.id')
            ->select(
                'hospitals.provincia',
                DB::raw('COUNT(DISTINCT donation_requests.id) as total_requests'),
                DB::raw("COUNT(DISTINCT CASE WHEN donation_responses.id IS NOT NULL THEN donation_requests.id END) as responded_requests")
            )
            ->groupBy('hospitals.provincia')
            ->get()
            ->keyBy('provincia');

        $avgConfirmation = DB::table('donation_requests')
            ->join('hospitals', 'hospitals.id', '=', 'donation_requests.hospital_id')
            ->leftJoin('donation_responses', function ($join) {
                $join->on('donation_responses.donation_request_id', '=', 'donation_requests.id')
                    ->where('donation_responses.status', '=', 'confirmado');
            })
            ->select(
                'hospitals.provincia',
                DB::raw('AVG(TIMESTAMPDIFF(MINUTE, donation_requests.created_at, donation_responses.created_at)) as avg_minutes')
            )
            ->groupBy('hospitals.provincia')
            ->get()
            ->keyBy('provincia');

        return $donors->keys()->merge($emergencies->keys())->merge($stockAvg->keys())->unique()->map(function ($provincia) use ($donors, $emergencies, $stockAvg, $responseRate, $avgConfirmation) {
            $totalReq = (int) ($responseRate[$provincia]->total_requests ?? 0);
            $respondedReq = (int) ($responseRate[$provincia]->responded_requests ?? 0);
            $rate = $totalReq > 0 ? round(($respondedReq / $totalReq) * 100, 2) : 0;

            return [
                'provincia' => $provincia,
                'doadores' => (int) ($donors[$provincia]->total ?? 0),
                'emergencias_ativas' => (int) ($emergencies[$provincia]->total ?? 0),
                'estoque_medio' => round((float) ($stockAvg[$provincia]->avg_qtd ?? 0), 2),
                'taxa_resposta' => $rate,
                'tempo_medio_confirmacao_min' => round((float) ($avgConfirmation[$provincia]->avg_minutes ?? 0), 2),
            ];
        })->values();
    }
}
