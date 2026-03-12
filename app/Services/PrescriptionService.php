<?php

namespace App\Services;

use App\Models\FacilitaVida\Appointment;
use App\Models\FacilitaVida\Prescription;
use App\Models\FacilitaVida\Teleconsultation;
use Illuminate\Support\Str;

class PrescriptionService
{
    public function createForAppointment(Appointment $appointment, array $payload, ?Teleconsultation $teleconsultation = null): Prescription
    {
        $code = $this->generateUniqueCode();
        $hashBase = [
            'appointment_id' => $appointment->id,
            'teleconsultation_id' => $teleconsultation?->id,
            'hospital_id' => $appointment->hospital_id,
            'user_id' => $appointment->user_id,
            'descricao' => (string) $payload['descricao'],
            'medicamentos' => $payload['medicamentos'] ?? [],
            'created_at' => now()->toISOString(),
        ];
        $integrityHash = hash('sha256', json_encode($hashBase, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return Prescription::create([
            'appointment_id' => $appointment->id,
            'teleconsultation_id' => $teleconsultation?->id,
            'hospital_id' => $appointment->hospital_id,
            'hospital_pharmacy_id' => $payload['hospital_pharmacy_id'] ?? null,
            'specialist_id' => $appointment->specialist_id,
            'user_id' => $appointment->user_id,
            'codigo_unico' => $code,
            'descricao' => (string) $payload['descricao'],
            'medicamentos' => $payload['medicamentos'] ?? null,
            'validade_ate' => $payload['validade_ate'] ?? null,
            'status' => 'ativa',
            // Base pronta para gerar QR real no futuro.
            'qr_payload' => 'PRESC:'.$code,
            'hash_integridade' => $integrityHash,
        ]);
    }

    public function expireIfNeeded(Prescription $prescription): void
    {
        if ($prescription->status === 'ativa' && $prescription->validade_ate && $prescription->validade_ate->isPast()) {
            $prescription->update(['status' => 'expirada']);
        }
    }

    private function generateUniqueCode(): string
    {
        do {
            $candidate = strtoupper(Str::random(10));
        } while (Prescription::query()->where('codigo_unico', $candidate)->exists());

        return $candidate;
    }
}
