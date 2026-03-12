<?php

namespace App\Services;

use App\Models\FacilitaVida\Appointment;
use App\Models\FacilitaVida\Payment;
use App\Models\FacilitaVida\Teleconsultation;
use App\Models\FacilitaVida\TriageSession;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;
use App\Services\WalletPinRateLimiter;

class TeleconsultationService
{
    public function __construct(
        private VideoProviderService $videoProviderService,
        private WalletPinRateLimiter $walletPinRateLimiter
    )
    {
    }

    public function createOrUpdateFromAppointment(Appointment $appointment, ?string $linkSessao = null, array $options = []): Teleconsultation
    {
        $hospital = $appointment->hospital()->firstOrFail();
        $isPaidTeleconsultation = in_array((string) $hospital->tipo, ['privado', 'clinica'], true);
        $paymentAmount = $isPaidTeleconsultation ? (float) ($hospital->teleconsulta_preco ?? 0) : null;
        $tele = Teleconsultation::query()->firstOrNew(['appointment_id' => $appointment->id]);
        $paymentConfirmed = Payment::query()
            ->where('appointment_id', $appointment->id)
            ->where('status', 'confirmado')
            ->exists();
        $needsNewRoom = empty($tele->room_token) || ($tele->room_token_expires_at && $tele->room_token_expires_at->isPast());
        $room = $needsNewRoom
            ? $this->videoProviderService->createRoom($tele)
            : [
                'provider' => $tele->video_provider,
                'room_id' => $tele->provider_room_id,
                'room_url' => $tele->video_session_url ?: $tele->link_sessao,
                'room_token' => $tele->room_token,
                'room_token_expires_at' => $tele->room_token_expires_at,
            ];
        $forcedLink = $linkSessao ?: ($options['video_session_url'] ?? null);

        $tele->fill([
            'user_id' => $appointment->user_id,
            'hospital_id' => $appointment->hospital_id,
            'specialist_id' => $appointment->specialist_id,
            'data' => $appointment->data,
            'hora' => $appointment->hora,
            'link_sessao' => $forcedLink ?: $tele->link_sessao,
            'token_acesso' => $tele->token_acesso ?: Str::random(64),
            'status' => $this->legacyStatusFromAppointment((string) $appointment->status),
            'workflow_status' => $tele->workflow_status ?: 'agendada',
            'video_provider' => $hospital->teleconsulta_video_provider ?: ($room['provider'] ?? null),
            'provider_room_id' => $room['room_id'] ?? $tele->provider_room_id,
            'video_session_url' => $forcedLink ?: ($room['room_url'] ?? $tele->video_session_url),
            'room_token' => $room['room_token'] ?? $tele->room_token,
            'room_token_expires_at' => $room['room_token_expires_at'] ?? $tele->room_token_expires_at,
            'payment_required' => $isPaidTeleconsultation,
            'payment_status' => $isPaidTeleconsultation
                ? ($paymentConfirmed ? 'confirmado' : ($tele->payment_status ?: 'pendente'))
                : 'nao_aplicavel',
            'payment_amount' => $paymentAmount,
        ]);
        $tele->save();

        return $tele;
    }

    public function ensureCanSchedule(Appointment $appointment): void
    {
        $hospital = $appointment->hospital()->firstOrFail();
        if (!$hospital->teleconsulta_ativa) {
            throw new RuntimeException('Teleconsulta desativada para este hospital.');
        }

        if ($this->hasEmergencyTriage($appointment->user_id)) {
            throw new RuntimeException('Triagem recente indica emergencia. Procure atendimento presencial imediato.');
        }

        if ($this->hasSlotConflict($appointment)) {
            throw new RuntimeException('Horario indisponivel para teleconsulta. Escolha outro horario.');
        }
    }

    public function processRequiredPayment(Appointment $appointment, string $walletPin): void
    {
        $hospital = $appointment->hospital()->firstOrFail();
        if (!in_array((string) $hospital->tipo, ['privado', 'clinica'], true)) {
            return;
        }

        $amount = (float) ($hospital->teleconsulta_preco ?? 0);
        if ($amount <= 0) {
            throw new RuntimeException('Hospital privado sem preco de teleconsulta configurado.');
        }

        $userId = $appointment->user_id;
        if ($blockUntil = $this->walletPinRateLimiter->blockedUntil($userId)) {
            if ($blockUntil->isFuture()) {
                throw new RuntimeException('Muitas tentativas incorretas. Tente novamente em 15 minutos.');
            }
        }

        DB::transaction(function () use ($appointment, $amount, $walletPin, $userId) {
            $wallet = Wallet::query()->firstOrCreate(['user_id' => $appointment->user_id]);
            if (!$wallet->pin_hash || !Hash::check($walletPin, $wallet->pin_hash)) {
                $result = $this->walletPinRateLimiter->registerFailure($userId);
                $message = $result['blocked']
                    ? 'Muitas tentativas incorretas. Tente novamente em 15 minutos.'
                    : 'PIN da carteira invalido para pagamento da teleconsulta.';
                throw new RuntimeException($message);
            }
            $this->walletPinRateLimiter->clear($userId);
            if ((float) $wallet->balance_available < $amount) {
                throw new RuntimeException('Saldo insuficiente na carteira Facilita.');
            }

            $wallet->update([
                'balance_available' => (float) $wallet->balance_available - $amount,
            ]);

            WalletTransaction::query()->create([
                'wallet_id' => $wallet->id,
                'order_id' => null,
                'type' => 'teleconsultation_payment',
                'amount' => $amount,
                'from_user_id' => $appointment->user_id,
                'to_user_id' => optional($appointment->hospital)->user_id,
                'description' => 'Pagamento teleconsulta #'.$appointment->id,
            ]);

            Payment::query()->updateOrCreate(
                ['appointment_id' => $appointment->id],
                [
                    'user_id' => $appointment->user_id,
                    'valor' => $amount,
                    'status' => 'confirmado',
                    'metodo' => 'facilita_wallet',
                ]
            );
        });
    }

    public function startSession(Teleconsultation $teleconsultation): Teleconsultation
    {
        $teleconsultation->update([
            'sala_iniciada_em' => now(),
            'workflow_status' => 'em_andamento',
            'status' => 'confirmado',
            'access_last_at' => now(),
        ]);

        return $teleconsultation;
    }

    public function endSession(Teleconsultation $teleconsultation): Teleconsultation
    {
        $grace = max(2, (int) config('teleconsultation.room_grace_minutes_after_end', 10));

        $teleconsultation->update([
            'sala_finalizada_em' => now(),
            'workflow_status' => 'concluida',
            'status' => 'concluido',
            'room_expires_at' => now()->addMinutes($grace),
        ]);

        return $teleconsultation;
    }

    public function confirmSession(Teleconsultation $teleconsultation): Teleconsultation
    {
        $teleconsultation->update([
            'workflow_status' => 'confirmada',
            'status' => 'confirmado',
            'payment_status' => $teleconsultation->payment_required ? 'confirmado' : $teleconsultation->payment_status,
        ]);

        return $teleconsultation;
    }

    public function cancelSession(Teleconsultation $teleconsultation): Teleconsultation
    {
        $teleconsultation->update([
            'workflow_status' => 'cancelada',
            'status' => 'cancelado',
        ]);

        return $teleconsultation;
    }

    public function canShowLink(Teleconsultation $teleconsultation): bool
    {
        if (!in_array($teleconsultation->workflow_status, ['confirmada', 'em_andamento'], true)) {
            return false;
        }
        if (empty($teleconsultation->video_session_url) && empty($teleconsultation->link_sessao)) {
            return false;
        }
        if ($teleconsultation->room_expires_at && $teleconsultation->room_expires_at->isPast()) {
            return false;
        }
        return !$teleconsultation->room_token_expires_at || $teleconsultation->room_token_expires_at->isFuture();
    }

    public function isValidRoomToken(Teleconsultation $teleconsultation, ?string $token): bool
    {
        if (!$token || !$teleconsultation->room_token) {
            return false;
        }
        if (!hash_equals($teleconsultation->room_token, $token)) {
            return false;
        }
        return !$teleconsultation->room_token_expires_at || $teleconsultation->room_token_expires_at->isFuture();
    }

    private function hasSlotConflict(Appointment $appointment): bool
    {
        $query = Appointment::query()
            ->where('hospital_id', $appointment->hospital_id)
            ->where('data', $appointment->data)
            ->where('hora', $appointment->hora)
            ->where('id', '!=', $appointment->id)
            ->whereIn('status', ['pendente', 'confirmado']);

        if ($appointment->specialist_id) {
            $query->where('specialist_id', $appointment->specialist_id);
        }

        return $query->exists();
    }

    private function hasEmergencyTriage(int $userId): bool
    {
        return TriageSession::query()
            ->where('user_id', $userId)
            ->where('urgency_level', 'emergencia')
            ->where('created_at', '>=', now()->subDays(2))
            ->exists();
    }

    private function legacyStatusFromAppointment(string $status): string
    {
        return match ($status) {
            'confirmado' => 'confirmado',
            'cancelado' => 'cancelado',
            'concluido' => 'concluido',
            default => 'pendente',
        };
    }
}
