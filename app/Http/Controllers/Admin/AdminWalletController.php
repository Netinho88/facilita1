<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Services\AdminKeyService;
use App\Services\AuditCore\AuditLoggerService;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AdminWalletController extends Controller
{
    public function __construct(
        private AdminKeyService $adminKeyService,
        private TwoFactorService $twoFactorService,
        private AuditLoggerService $auditLoggerService
    ) {
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($search) use ($q) {
                    $search->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->select(['id', 'name', 'email'])
            ->with(['wallet:id,user_id,balance_available,balance_blocked,pin_hash'])
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.wallets', [
            'users' => $users,
            'q' => $q,
            'hasAdminKey' => !empty($request->user()->admin_key_hash),
        ]);
    }

    public function sendDepositCode(Request $request): RedirectResponse
    {
        $admin = $request->user();
        if (!$admin || !$admin->is_admin) {
            abort(403);
        }

        try {
            $this->twoFactorService->sendEmailCode($admin, 'admin_wallet_deposit', $request->ip(), 10);
        } catch (HttpException $exception) {
            if ($exception->getStatusCode() === 429) {
                return redirect()->route('admin.wallets')->withErrors([
                    'security' => $exception->getMessage() ?: 'Muitas solicitacoes de codigo. Aguarde alguns instantes.',
                ]);
            }

            throw $exception;
        }

        return redirect()->route('admin.wallets')->with('status', 'Codigo de seguranca enviado para o seu email. Expira em 10 minutos.');
    }

    public function deposit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'motivo' => ['required', 'string', 'max:255'],
            'admin_key' => ['required', 'string', 'size:10'],
            'two_factor_code' => ['required', 'string', 'max:10'],
            'admin_password' => ['required', 'string', 'max:255'],
        ]);

        $admin = $request->user();
        if (!$admin || !$admin->is_admin) {
            abort(403);
        }

        if (!$this->adminKeyService->verify($admin, (string) $validated['admin_key'])) {
            return $this->handleSecurityFailure($request, $validated, 'Chave do administrador invalida.');
        }

        $secondaryValid = $this->verifySecondaryAuth(
            $admin,
            $validated['two_factor_code'] ?? null,
            $validated['admin_password'] ?? null
        );
        if (!$secondaryValid) {
            return $this->handleSecurityFailure($request, $validated, 'Codigo de email e/ou senha do admin invalido.');
        }

        DB::transaction(function () use ($validated, $admin, $request) {
            $wallet = Wallet::firstOrCreate(['user_id' => $validated['user_id']]);
            $wallet->increment('balance_available', (float) $validated['amount']);

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'admin_deposit_secure',
                'amount' => (float) $validated['amount'],
                'to_user_id' => $validated['user_id'],
                'from_user_id' => $admin->id,
                'description' => $validated['motivo'],
            ]);

            $this->auditLoggerService->logFromRequest(
                $request,
                'wallet',
                'wallet_deposit',
                'alto',
                'user',
                (string) $validated['user_id'],
                [
                    'amount' => (float) $validated['amount'],
                    'motivo' => $validated['motivo'],
                    'status' => 'sucesso',
                ]
            );
        });

        $this->adminKeyService->clearFailures($admin, 'chave_admin');

        return redirect()->route('admin.wallets')->with('status', 'Saldo atualizado com sucesso.');
    }

    public function resetPin(Request $request, User $user)
    {
        $tempPin = (string) random_int(1000, 999999);

        DB::transaction(function () use ($user, $tempPin) {
            $wallet = Wallet::firstOrCreate(['user_id' => $user->id]);
            $wallet->update([
                'pin_hash' => Hash::make($tempPin),
            ]);

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'pin_reset',
                'amount' => 0,
                'to_user_id' => $user->id,
                'description' => 'Reset de PIN pelo admin',
            ]);
        });

        return redirect()
            ->route('admin.wallets')
            ->with('status', "PIN temporario gerado para {$user->name}: {$tempPin}");
    }

    private function verifySecondaryAuth(User $admin, ?string $emailCode, ?string $adminPassword): bool
    {
        $emailValid = !empty($emailCode) && $this->twoFactorService->verifyEmailCode($admin, 'admin_wallet_deposit', (string) $emailCode);
        $passwordValid = !empty($adminPassword) && Hash::check((string) $adminPassword, (string) $admin->password);
        return $emailValid && $passwordValid;
    }

    private function handleSecurityFailure(Request $request, array $validated, string $reason): RedirectResponse
    {
        $admin = $request->user();
        if (!$admin) {
            return redirect()->route('login');
        }

        $attempts = $this->adminKeyService->registerFailure($admin, 'chave_admin', $request->ip(), [
            'acao' => 'wallet_deposit',
            'usuario_afetado_id' => $validated['user_id'] ?? null,
            'valor' => $validated['amount'] ?? null,
            'motivo' => $validated['motivo'] ?? null,
            'erro' => $reason,
        ]);

        $this->auditLoggerService->logFromRequest(
            $request,
            'wallet',
            'wallet_deposit_failure',
            'critico',
            'user',
            isset($validated['user_id']) ? (string) $validated['user_id'] : null,
            [
                'amount' => (float) ($validated['amount'] ?? 0),
                'motivo' => $validated['motivo'] ?? null,
                'status' => 'falha',
                'reason' => $reason,
                'tentativas' => $attempts,
            ]
        );

        if ($attempts >= 3) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'security' => 'Sessao encerrada por excesso de tentativas invalidas.',
            ]);
        }

        return redirect()->route('admin.wallets')->withErrors([
            'security' => $reason.' Tentativa '.$attempts.'/3.',
        ]);
    }
}
