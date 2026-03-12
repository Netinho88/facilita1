<?php

namespace App\Services\Triage;

use App\Models\FacilitaVida\TriageAuditLog;

class TriageAuditService
{
    public function log(
        int $sessionId,
        array $requestPayload,
        array $responsePayload,
        ?string $ip,
        int $executionTimeMs,
        string $aiProvider
    ): TriageAuditLog {
        return TriageAuditLog::create([
            'session_id' => $sessionId,
            'request_payload_hash' => $this->hashPayload($requestPayload),
            'response_payload_hash' => $this->hashPayload($responsePayload),
            'ip' => $ip,
            'execution_time_ms' => max(0, $executionTimeMs),
            'ai_provider' => $aiProvider,
            'created_at' => now(),
        ]);
    }

    private function hashPayload(array $payload): string
    {
        $normalized = $this->normalize($payload);
        return hash('sha256', json_encode($normalized, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function normalize($value)
    {
        if (!is_array($value)) {
            return $value;
        }

        if ($this->isAssoc($value)) {
            ksort($value);
        }

        foreach ($value as $key => $item) {
            $value[$key] = $this->normalize($item);
        }

        return $value;
    }

    private function isAssoc(array $array): bool
    {
        return array_keys($array) !== range(0, count($array) - 1);
    }
}
