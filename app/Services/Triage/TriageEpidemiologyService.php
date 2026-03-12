<?php

namespace App\Services\Triage;

use App\Models\FacilitaVida\TriageEpidemiologyWeekly;
use App\Models\FacilitaVida\TriageSession;
use Carbon\Carbon;

class TriageEpidemiologyService
{
    public function ingest(TriageSession $session, array $symptomKeys): void
    {
        $symptoms = array_values(array_unique(array_filter($symptomKeys)));
        if (empty($symptoms)) {
            return;
        }

        $province = trim((string) $session->localizacao);
        if ($province === '') {
            $province = 'desconhecida';
        }

        $weekStart = Carbon::now()->startOfWeek(Carbon::MONDAY)->toDateString();
        $isHighRisk = in_array($session->urgency_level, ['alto', 'emergencia'], true);

        foreach ($symptoms as $symptom) {
            $row = TriageEpidemiologyWeekly::query()->firstOrCreate([
                'week_start' => $weekStart,
                'province' => $province,
                'symptom_key' => $symptom,
            ], [
                'sessions_count' => 0,
                'high_risk_count' => 0,
                'abnormal_increase' => false,
            ]);

            $row->sessions_count = (int) $row->sessions_count + 1;
            if ($isHighRisk) {
                $row->high_risk_count = (int) $row->high_risk_count + 1;
            }
            $row->abnormal_increase = $this->detectAbnormalIncrease($row);
            $row->save();
        }
    }

    private function detectAbnormalIncrease(TriageEpidemiologyWeekly $currentRow): bool
    {
        $history = TriageEpidemiologyWeekly::query()
            ->where('province', $currentRow->province)
            ->where('symptom_key', $currentRow->symptom_key)
            ->where('week_start', '<', $currentRow->week_start)
            ->orderByDesc('week_start')
            ->limit(4)
            ->get(['sessions_count']);

        if ($history->isEmpty()) {
            return false;
        }

        $average = (float) $history->avg('sessions_count');
        if ($average <= 0) {
            return false;
        }

        return ((int) $currentRow->sessions_count >= 5)
            && ((float) $currentRow->sessions_count > ($average * 1.6));
    }
}
