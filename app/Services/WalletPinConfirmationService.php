<?php

namespace App\Services;

use App\Mail\SecurityMail;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletPinConfirmation;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class WalletPinConfirmationService
{
    public function __construct(private EmailTemplateService $emailTemplateService)
    {
    }

    public function sendCode(User $user, Wallet $wallet): void
    {
        WalletPinConfirmation::query()
            ->where('wallet_id', $wallet->id)
            ->where('user_id', $user->id)
            ->whereNull('used_at')
            ->delete();

        $code = (string) random_int(100000, 999999);
        $token = Str::uuid()->toString();
        $expiresInMinutes = 10;

        WalletPinConfirmation::create([
            'wallet_id' => $wallet->id,
            'user_id' => $user->id,
            'token' => $token,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes($expiresInMinutes),
        ]);

        $payload = $this->emailTemplateService->payload(
            'Codigo para alterar PIN da carteira',
            "Use o codigo abaixo para confirmar a criacao ou atualizacao do PIN da sua carteira. O codigo expira em {$expiresInMinutes} minutos.",
            null,
            null,
            $code
        );

        Mail::to($user->email)->send(new SecurityMail('Codigo - PIN da Carteira', $payload));
    }

    public function verifyCode(User $user, Wallet $wallet, string $code): bool
    {
        $record = WalletPinConfirmation::query()
            ->where('wallet_id', $wallet->id)
            ->where('user_id', $user->id)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (!$record) {
            return false;
        }

        if ($record->expires_at->isPast()) {
            return false;
        }

        if (!Hash::check($code, $record->code_hash)) {
            return false;
        }

        $record->update(['used_at' => now()]);

        return true;
    }

    public function notifyChange(User $user, string $context): void
    {
        $body = "Uma alteracao foi realizada no PIN da sua carteira (acao: {$context}). Se nao foi voce, altere imediatamente sua palavra passe e contacte o suporte.";
        $payload = $this->emailTemplateService->payload(
            'Atualizacao do PIN da carteira',
            $body
        );

        Mail::to($user->email)->send(new SecurityMail('PIN da carteira atualizado', $payload));
    }
}
