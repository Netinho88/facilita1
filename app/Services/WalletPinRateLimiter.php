<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class WalletPinRateLimiter
{
    private const MAX_ATTEMPTS = 5;
    private const BLOCK_MINUTES = 15;

    public function blockedUntil(int $userId): ?Carbon
    {
        $value = Cache::get($this->blockKey($userId));
        if (!$value) {
            return null;
        }
        return $value instanceof Carbon ? $value : Carbon::parse($value);
    }

    public function registerFailure(int $userId): array
    {
        $attemptKey = $this->attemptKey($userId);
        $attempts = (int) Cache::increment($attemptKey);
        Cache::put($attemptKey, $attempts, now()->addMinutes(self::BLOCK_MINUTES));

        if ($attempts >= self::MAX_ATTEMPTS) {
            $blockUntil = now()->addMinutes(self::BLOCK_MINUTES);
            Cache::put($this->blockKey($userId), $blockUntil, $blockUntil);
            return [
                'blocked' => true,
                'remaining' => 0,
                'block_until' => $blockUntil,
            ];
        }

        return [
            'blocked' => false,
            'remaining' => max(0, self::MAX_ATTEMPTS - $attempts),
            'block_until' => null,
        ];
    }

    public function clear(int $userId): void
    {
        Cache::forget($this->attemptKey($userId));
        Cache::forget($this->blockKey($userId));
    }

    private function attemptKey(int $userId): string
    {
        return 'wallet_pin_attempts_'.$userId;
    }

    private function blockKey(int $userId): string
    {
        return 'wallet_pin_block_'.$userId;
    }
}
