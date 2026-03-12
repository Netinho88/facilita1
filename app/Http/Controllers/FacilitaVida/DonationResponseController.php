<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\DonationHistory;
use App\Models\FacilitaVida\DonationRequest;
use App\Models\FacilitaVida\DonationResponse;
use App\Services\HospitalService;
use App\Services\NotificationService;
use App\Services\SolidarityPointService;
use App\Services\SystemConfigService;
use Illuminate\Http\Request;

class DonationResponseController extends Controller
{
    public function __construct(
        private SolidarityPointService $pointService,
        private HospitalService $hospitalService,
        private NotificationService $notificationService,
        private SystemConfigService $configService
    ) {
    }

    public function store(Request $request, DonationRequest $donationRequest)
    {
        $user = $request->user();

        abort_unless($donationRequest->status === 'ativo', 422, 'Pedido nao esta ativo.');
        abort_unless($user->is_donor, 422, 'Ative o modo doador para responder.');

        $response = DonationResponse::query()->firstOrCreate(
            [
                'donation_request_id' => $donationRequest->id,
                'user_id' => $user->id,
            ],
            [
                'status' => 'interessado',
            ]
        );

        if ($response->wasRecentlyCreated) {
            $settings = $this->configService->settings();
            $this->pointService->addPoints($user, (int) $settings->pontos_responder_emergencia, 'resposta_emergencia', $response->id);
        }

        $hospitalUser = $donationRequest->hospital?->user;
        if ($hospitalUser) {
            $this->notificationService->notifyInternal(
                $hospitalUser,
                'Novo doador interessado',
                $user->name.' respondeu ao pedido de emergencia.',
                ['donation_request_id' => $donationRequest->id]
            );
        }

        return back()->with('status', 'Resposta registrada. Obrigado por ajudar!');
    }

    public function updateStatus(Request $request, DonationResponse $donationResponse)
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($donationResponse->donationRequest->hospital_id === $hospital->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:interessado,confirmado,cancelado'],
        ]);

        $donationResponse->update(['status' => $validated['status']]);

        return redirect()->route('hospital.emergencies.index')->with('status', 'Status da resposta atualizado.');
    }

    public function confirmDonation(Request $request, DonationResponse $donationResponse)
    {
        $hospital = $request->user()->hospital()->firstOrFail();
        abort_unless($donationResponse->donationRequest->hospital_id === $hospital->id, 403);

        $alreadyConfirmed = DonationHistory::query()
            ->where('user_id', $donationResponse->user_id)
            ->where('hospital_id', $hospital->id)
            ->whereDate('data_doacao', now()->toDateString())
            ->exists();

        if ($alreadyConfirmed) {
            return redirect()->route('hospital.emergencies.index')->with('status', 'Doacao deste usuario ja foi confirmada hoje.');
        }

        $donationResponse->update(['status' => 'confirmado']);

        DonationHistory::create([
            'user_id' => $donationResponse->user_id,
            'hospital_id' => $hospital->id,
            'blood_type' => $donationResponse->donationRequest->blood_type,
            'data_doacao' => now()->toDateString(),
            'confirmado_por' => $request->user()->id,
        ]);

        $donor = $donationResponse->user;
        $donor->update(['ultima_doacao' => now()->toDateString()]);
        $settings = $this->configService->settings();
        $this->pointService->addPoints($donor, (int) $settings->pontos_doacao_confirmada, 'doacao_confirmada', $donationResponse->id);

        $this->hospitalService->logAction(
            $hospital,
            'confirmar_doacao',
            $donor->id,
            'Doacao confirmada para pedido '.$donationResponse->donation_request_id
        );

        return redirect()->route('hospital.emergencies.index')->with('status', 'Doacao confirmada e historico atualizado.');
    }
}
