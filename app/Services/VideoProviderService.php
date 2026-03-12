<?php

namespace App\Services;

use App\Models\FacilitaVida\Teleconsultation;
use Illuminate\Support\Str;

class VideoProviderService
{
    public function createRoom(Teleconsultation $teleconsultation, ?string $forcedProvider = null): array
    {
        $provider = $forcedProvider ?: (string) config('teleconsultation.video_provider', 'jitsi');
        $baseUrl = rtrim((string) config('teleconsultation.video_base_url', 'https://meet.jit.si'), '/');

        $roomId = 'fv-tele-'.($teleconsultation->id ?: Str::lower(Str::random(6))).'-'.Str::lower(Str::random(8));
        $roomUrl = $baseUrl.'/'.$roomId;
        $tokenTtl = max(5, (int) config('teleconsultation.room_token_ttl_minutes', 30));
        $tokenExpiresAt = now()->addMinutes($tokenTtl);
        $token = hash_hmac(
            'sha256',
            $roomId.'|'.$teleconsultation->id.'|'.$tokenExpiresAt->timestamp.'|'.Str::random(16),
            (string) config('teleconsultation.video_secret', (string) config('app.key'))
        );

        return [
            'provider' => $provider,
            'room_id' => $roomId,
            'room_url' => $roomUrl,
            'room_token' => $token,
            'room_token_expires_at' => $tokenExpiresAt,
        ];
    }
}
