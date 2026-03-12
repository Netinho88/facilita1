<?php

namespace App\Services;

use App\Mail\SecurityMail;
use App\Models\AdminOtpToken;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class TwoFactorService
{
    public function __construct(private EmailTemplateService $emailTemplateService)
    {
    }

    public function sendEmailCode(User $admin, string $purpose, ?string $ip = null, int $expiresInMinutes = 5): void
    {
        $this->assertSendRate($admin, $purpose);

        $code = (string) random_int(100000, 999999);
        $token = Str::uuid()->toString();

        AdminOtpToken::create([
            'admin_id' => $admin->id,
            'purpose' => $purpose,
            'token' => $token,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes($expiresInMinutes),
            'ip' => $ip,
        ]);

        $payload = $this->emailTemplateService->payload(
            'Codigo de Seguranca',
            "Use o codigo abaixo para concluir a verificacao. O codigo expira em {$expiresInMinutes} minutos.",
            null,
            null,
            $code
        );

        Mail::to($admin->email)->send(new SecurityMail('Codigo de Seguranca - Facilita', $payload));
    }

    public function verifyEmailCode(User $admin, string $purpose, string $code): bool
    {
        $otp = AdminOtpToken::query()
            ->where('admin_id', $admin->id)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (!$otp) {
            return false;
        }

        if ($otp->expires_at->isPast()) {
            return false;
        }

        if (!Hash::check($code, $otp->code_hash)) {
            return false;
        }

        $otp->update(['used_at' => now()]);

        return true;
    }

    public function generateAuthenticatorSecret(): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < 32; $i++) {
            $secret .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        return $secret;
    }

    public function getOtpAuthUrl(User $admin, string $secret): string
    {
        $issuer = rawurlencode(config('app.name', 'Facilita'));
        $label = rawurlencode(config('app.name', 'Facilita').':'.$admin->email);
        return "otpauth://totp/{$label}?secret={$secret}&issuer={$issuer}&algorithm=SHA1&digits=6&period=30";
    }

    public function verifyAuthenticatorCode(string $secret, string $code): bool
    {
        $code = trim($code);
        if (!preg_match('/^[0-9]{6}$/', $code)) {
            return false;
        }

        $currentSlice = (int) floor(time() / 30);
        for ($offset = -1; $offset <= 1; $offset++) {
            $calc = $this->totp($secret, $currentSlice + $offset);
            if (hash_equals($calc, $code)) {
                return true;
            }
        }

        return false;
    }

    private function assertSendRate(User $admin, string $purpose): void
    {
        $lastSend = AdminOtpToken::query()
            ->where('admin_id', $admin->id)
            ->where('purpose', $purpose)
            ->latest('id')
            ->first();

        if ($lastSend && $lastSend->created_at->gt(now()->subSeconds(60))) {
            abort(429, 'Aguarde 60 segundos para solicitar novo codigo.');
        }

        $countHour = AdminOtpToken::query()
            ->where('admin_id', $admin->id)
            ->where('purpose', $purpose)
            ->where('created_at', '>=', now()->subHour())
            ->count();

        if ($countHour >= 10) {
            abort(429, 'Limite de envios atingido. Tente novamente mais tarde.');
        }
    }

    private function totp(string $secret, int $timeSlice): string
    {
        $secretKey = $this->base32Decode($secret);
        $time = pack('N*', 0).pack('N*', $timeSlice);
        $hm = hash_hmac('sha1', $time, $secretKey, true);
        $offset = ord(substr($hm, -1)) & 0x0F;
        $hashPart = substr($hm, $offset, 4);
        $value = unpack('N', $hashPart)[1] & 0x7FFFFFFF;
        $mod = $value % 1000000;
        return str_pad((string) $mod, 6, '0', STR_PAD_LEFT);
    }

    private function base32Decode(string $secret): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = strtoupper(preg_replace('/[^A-Z2-7]/', '', $secret) ?? '');
        $bits = '';
        foreach (str_split($secret) as $char) {
            $pos = strpos($alphabet, $char);
            if ($pos === false) {
                continue;
            }
            $bits .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
        }

        $result = '';
        foreach (str_split($bits, 8) as $byte) {
            if (strlen($byte) === 8) {
                $result .= chr(bindec($byte));
            }
        }

        return $result;
    }
}
