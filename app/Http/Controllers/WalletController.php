<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Services\AuditCore\AuditLoggerService;
use App\Services\WalletPinConfirmationService;
use App\Services\WalletPinRateLimiter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WalletController extends Controller
{
    public function __construct(
        private WalletPinConfirmationService $walletPinConfirmationService,
        private AuditLoggerService $auditLogger,
        private WalletPinRateLimiter $walletPinRateLimiter
    ) {
    }

    public function index(Request $request)
    {
        $wallet = Wallet::firstOrCreate(['user_id' => $request->user()->id]);

        $transactions = WalletTransaction::query()
            ->where('wallet_id', $wallet->id)
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.wallet', [
            'wallet' => $wallet,
            'transactions' => $transactions,
        ]);
    }

    public function updatePin(Request $request)
    {
        $wallet = Wallet::firstOrCreate(['user_id' => $request->user()->id]);
        $defaultAction = $wallet->pin_hash ? 'update' : 'create';

        $validated = $request->validate([
            'action' => ['nullable', 'in:create,update,reset'],
            'pin' => ['required', 'regex:/^(?:\d{4}|\d{6})$/'],
            'pin_confirmation' => ['required', 'same:pin'],
            'email_code' => ['required', 'digits:6'],
            'account_password' => ['required', 'string'],
            'current_pin' => ['nullable', 'regex:/^(?:\d{4}|\d{6})$/'],
        ], [
            'pin.regex' => 'O PIN deve conter 4 ou 6 digitos numericos.',
            'pin_confirmation.same' => 'A confirmacao deve ser igual ao PIN informado.',
        ]);

        $action = (string) ($validated['action'] ?? $defaultAction);

        if ($action === 'create' && $wallet->pin_hash) {
            return $this->errorResponse($request, 'Nao foi possivel configurar o PIN. Verifique os dados e tente novamente.', [
                'action' => ['PIN ja configurado.'],
            ]);
        }

        if (in_array($action, ['update', 'reset'], true) && !$wallet->pin_hash) {
            return $this->errorResponse($request, 'Nao foi possivel atualizar o PIN.', [
                'action' => ['Nenhum PIN configurado.'],
            ]);
        }

        if (!Hash::check($validated['account_password'], $request->user()->password)) {
            $this->logAudit($request, $wallet, 'wallet_pin_failed_attempt', ['reason' => 'password_mismatch']);
            return $this->errorResponse($request, 'A palavra passe informada esta incorreta.', [
                'account_password' => ['A palavra passe informada esta incorreta.'],
            ]);
        }

        if ($action === 'update') {
            if (empty($validated['current_pin']) || !Hash::check($validated['current_pin'], $wallet->pin_hash)) {
                $this->logAudit($request, $wallet, 'wallet_pin_failed_attempt', ['reason' => 'current_pin_mismatch']);
                return $this->errorResponse($request, 'O PIN atual informado esta incorreto.', [
                    'current_pin' => ['O PIN atual informado esta incorreto.'],
                ]);
            }
            if (Hash::check($validated['pin'], $wallet->pin_hash)) {
                return $this->errorResponse($request, 'O novo PIN deve ser diferente do PIN atual.', [
                    'pin' => ['O novo PIN deve ser diferente do PIN atual.'],
                ]);
            }
        } elseif ($action === 'reset') {
            $validated['current_pin'] = null;
        }

        if (!$this->walletPinConfirmationService->verifyCode($request->user(), $wallet, (string) $validated['email_code'])) {
            $this->logAudit($request, $wallet, 'wallet_pin_failed_attempt', ['reason' => 'invalid_email_code']);
            return $this->errorResponse($request, 'O codigo de verificacao nao e valido ou expirou.', [
                'email_code' => ['O codigo de verificacao nao e valido ou expirou.'],
            ]);
        }

        $wallet->update([
            'pin_hash' => Hash::make($validated['pin']),
        ]);

        $this->walletPinRateLimiter->clear($request->user()->id);

        $auditAction = match ($action) {
            'create' => 'wallet_pin_created',
            'reset' => 'wallet_pin_reset',
            default => 'wallet_pin_updated',
        };
        $this->logAudit($request, $wallet, $auditAction, ['action' => $action]);

        $this->walletPinConfirmationService->notifyChange($request->user(), $action);

        if ($action === 'reset') {
            $request->session()->regenerate(true);
        }

        $successMessage = match ($action) {
            'create' => 'PIN da carteira configurado com sucesso.',
            'reset' => 'PIN redefinido com sucesso.',
            default => 'PIN da carteira atualizado com sucesso.',
        };

        if ($request->wantsJson()) {
            return response()->json(['message' => $successMessage]);
        }

        return redirect()->route('wallet.index')->with('status', $successMessage);
    }

    public function verifyPin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pin' => ['required', 'regex:/^(?:\d{4}|\d{6})$/'],
        ]);

        $wallet = Wallet::firstOrCreate(['user_id' => $request->user()->id]);
        if (!$wallet->pin_hash) {
            return response()->json([
                'ok' => false,
                'message' => 'PIN nao configurado.',
            ], 422);
        }

        if ($blockUntil = $this->walletPinRateLimiter->blockedUntil($request->user()->id)) {
            if ($blockUntil->isFuture()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Muitas tentativas incorretas. Tente novamente em 15 minutos.',
                ], 429);
            }
        }

        if (!Hash::check($validated['pin'], $wallet->pin_hash)) {
            $result = $this->walletPinRateLimiter->registerFailure($request->user()->id);
            $this->logAudit($request, $wallet, 'wallet_pin_failed_attempt', ['reason' => 'invalid_pin']);

            if ($result['blocked']) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Muitas tentativas incorretas. Tente novamente em 15 minutos.',
                ], 429);
            }

            return response()->json([
                'ok' => false,
                'message' => 'PIN incorreto. PIN nao atualizado.',
                'remaining' => $result['remaining'],
            ], 422);
        }

        $this->walletPinRateLimiter->clear($request->user()->id);

        return response()->json([
            'ok' => true,
        ]);
    }

    public function sendPinCode(Request $request)
    {
        $wallet = Wallet::firstOrCreate(['user_id' => $request->user()->id]);
        $this->walletPinConfirmationService->sendCode($request->user(), $wallet);

        $message = 'Enviamos um codigo para o seu email. Ele expira em 10 minutos.';
        if ($request->wantsJson()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->route('wallet.index')->with('code_status', $message);
    }

    private function errorResponse(Request $request, string $message, array $errors): RedirectResponse|JsonResponse
    {
        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'errors' => $errors,
            ], 422);
        }

        return redirect()->back()->withErrors($errors)->withInput();
    }

    private function logAudit(Request $request, Wallet $wallet, string $action, array $extra = []): void
    {
        $this->auditLogger->log([
            'modulo' => 'wallet',
            'entidade_tipo' => 'wallet',
            'entidade_id' => (string) $wallet->id,
            'acao' => $action,
            'usuario_id' => $request->user()->id,
            'ip' => $request->ip(),
            'payload_resumo' => $extra,
            'nivel_risco' => 'alto',
        ]);
    }
}
