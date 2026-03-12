<?php

namespace App\Services\AuditCore;

use App\Models\SystemAuditLog;
use Illuminate\Support\Facades\DB;

class AuditHashChainService
{
    public const GENESIS_HASH = '0000000000000000000000000000000000000000000000000000000000000000';

    public function withLockedPreviousHash(callable $callback)
    {
        return DB::transaction(function () use ($callback) {
            $previousHash = SystemAuditLog::query()
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->value('hash_atual');

            return $callback($previousHash ?: self::GENESIS_HASH);
        }, 3);
    }

    public function computeCurrentHash(array $data, string $previousHash): string
    {
        $normalized = $this->normalize($data);
        $payload = json_encode($normalized, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return hash('sha256', $payload.$previousHash);
    }

    public function signHash(string $currentHash): string
    {
        return hash_hmac('sha256', $currentHash, $this->secret());
    }

    public function signatureMatches(string $currentHash, string $signature): bool
    {
        return hash_equals($this->signHash($currentHash), $signature);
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

    private function secret(): string
    {
        return (string) config('audit.system_secret', config('app.key'));
    }
}
