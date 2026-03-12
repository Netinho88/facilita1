<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminKeyService;
use App\Services\AuditCore\AuditLoggerService;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AdminSecurityController extends Controller
{
    public function __construct(
        private AdminKeyService $adminKeyService,
        private TwoFactorService $twoFactorService,
        private AuditLoggerService $auditLoggerService
    ) {
    }

    public function index(Request $request): View
    {
        $admin = $request->user();
        abort_unless($admin && $admin->is_admin, 403);

        return view('admin.security', [
            'admin' => $admin,
            'hasAdminKey' => !empty($admin->admin_key_hash),
        ]);
    }

    public function sendAdminKeyOtp(Request $request): RedirectResponse
    {
        $admin = $request->user();
        abort_unless($admin && $admin->is_admin, 403);

        try {
            $this->twoFactorService->sendEmailCode($admin, 'admin_key_setup', $request->ip());
        } catch (HttpException $exception) {
            if ($exception->getStatusCode() === 429) {
                return back()->withErrors([
                    'security' => $exception->getMessage() ?: 'Muitas solicitacoes de codigo. Aguarde alguns instantes.',
                ]);
            }

            throw $exception;
        }

        return back()->with('status', 'Codigo enviado para seu email. Expira em 5 minutos.');
    }

    public function updateAdminKey(Request $request): RedirectResponse
    {
        $admin = $request->user();
        abort_unless($admin && $admin->is_admin, 403);

        $validated = $request->validate([
            'otp_code' => ['required', 'digits:6'],
            'admin_key' => ['required', 'string', 'size:10', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)\S{10}$/'],
            'admin_key_confirmation' => ['required', 'same:admin_key'],
        ], [
            'admin_key.size' => 'A chave do administrador deve ter exatamente 10 caracteres.',
            'admin_key.regex' => 'A chave do administrador deve conter maiusculas, minusculas e numeros, sem espacos.',
            'admin_key_confirmation.same' => 'A confirmacao da chave nao confere.',
        ]);

        if (!$this->twoFactorService->verifyEmailCode($admin, 'admin_key_setup', (string) $validated['otp_code'])) {
            return back()->withErrors(['otp_code' => 'Codigo OTP invalido ou expirado.']);
        }

        $this->adminKeyService->setKey($admin, (string) $validated['admin_key']);

        $this->auditLoggerService->logFromRequest(
            $request,
            'seguranca',
            'admin_key_update',
            'critico',
            'user',
            (string) $admin->id,
            ['status' => 'sucesso', 'motivo' => 'Chave do administrador atualizada.']
        );

        return back()->with('status', 'Chave do administrador definida com sucesso.');
    }
}
