<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditCoreSetting;
use App\Models\Company;
use App\Models\DeliverySetting;
use App\Models\SystemAuditLog;
use App\Models\User;
use App\Services\AuditCore\AuditIntegrityValidator;
use App\Services\AuditCore\AuditLoggerService;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AdminController extends Controller
{
    public function __construct(
        private TwoFactorService $twoFactorService,
        private AuditLoggerService $auditLoggerService,
        private AuditIntegrityValidator $auditIntegrityValidator
    ) {
    }

    public function dashboard(): View
    {
        $userStats = User::query()
            ->selectRaw('COUNT(*) as total_users')
            ->selectRaw("SUM(CASE WHEN type = 'needy' THEN 1 ELSE 0 END) as total_needy")
            ->selectRaw('SUM(CASE WHEN google_id IS NOT NULL THEN 1 ELSE 0 END) as google_users')
            ->first();

        $companyStats = Company::query()
            ->selectRaw('COUNT(*) as total_companies')
            ->selectRaw("SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as verified_companies")
            ->first();

        $totalUsers = (int) ($userStats->total_users ?? 0);
        $totalCompanies = (int) ($companyStats->total_companies ?? 0);
        $totalNeedy = (int) ($userStats->total_needy ?? 0);
        $googleUsers = (int) ($userStats->google_users ?? 0);
        $verifiedCompanies = (int) ($companyStats->verified_companies ?? 0);
        $hybridAccounts = User::whereIn('type', ['user', 'needy'])
            ->whereHas('company')
            ->count();
        $totalFollowLinks = (int) DB::table('user_follows')->count();

        $recentUsers = User::withCount('followers')
            ->latest()
            ->take(8)
            ->get(['id', 'name', 'email', 'type', 'google_id', 'created_at']);

        $topFollowedUsers = User::withCount('followers')
            ->orderByDesc('followers_count')
            ->latest('id')
            ->take(6)
            ->get(['id', 'name', 'email', 'type']);

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalCompanies' => $totalCompanies,
            'totalNeedy' => $totalNeedy,
            'googleUsers' => $googleUsers,
            'verifiedCompanies' => $verifiedCompanies,
            'hybridAccounts' => $hybridAccounts,
            'totalFollowLinks' => $totalFollowLinks,
            'recentUsers' => $recentUsers,
            'topFollowedUsers' => $topFollowedUsers,
        ]);
    }

    public function users(): View
    {
        return view('admin.users', [
            'users' => User::query()
                ->select([
                    'id',
                    'name',
                    'email',
                    'phone_country_code',
                    'phone_number',
                    'blood_group',
                    'type',
                    'company_name',
                    'google_id',
                    'is_admin',
                    'admin_level',
                    'created_at',
                ])
                ->with([
                    'company:id,user_id,company_name',
                ])
                ->withCount('followers')
                ->latest('id')
                ->paginate(15),
        ]);
    }

    public function companies(): View
    {
        return view('admin.companies', [
            'companies' => User::query()
                ->select([
                    'id',
                    'name',
                    'email',
                    'phone_country_code',
                    'phone_number',
                    'blood_group',
                    'type',
                    'company_name',
                    'category',
                    'created_at',
                ])
                ->whereHas('company')
                ->with([
                    'company:id,user_id,company_name,company_category_id',
                    'company.category:id,name',
                ])
                ->withCount('followers')
                ->latest('id')
                ->paginate(15),
        ]);
    }

    public function needy(): View
    {
        return view('admin.needy', [
            'needyUsers' => User::query()
                ->select([
                    'id',
                    'name',
                    'email',
                    'phone_country_code',
                    'phone_number',
                    'blood_group',
                    'description',
                    'created_at',
                ])
                ->where('type', 'needy')
                ->withCount('followers')
                ->latest('id')
                ->paginate(15),
        ]);
    }

    public function settings(): View
    {
        $auditSettings = AuditCoreSetting::query()->first();
        if (!$auditSettings) {
            $auditSettings = AuditCoreSetting::create([]);
        }

        return view('admin.settings', [
            'deliverySetting' => DeliverySetting::query()->where('ativo', true)->latest('id')->first(),
            'auditSettings' => $auditSettings,
        ]);
    }

    public function updateDeliverySettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'valor_por_km' => ['required', 'numeric', 'min:0'],
            'percentual_plataforma' => ['required', 'numeric', 'min:0', 'max:100'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $setting = DeliverySetting::query()->where('ativo', true)->latest('id')->first();

        if ($setting) {
            $setting->update([
                'valor_por_km' => $validated['valor_por_km'],
                'percentual_plataforma' => $validated['percentual_plataforma'],
                'ativo' => $request->boolean('ativo', true),
            ]);
        } else {
            DeliverySetting::create([
                'valor_por_km' => $validated['valor_por_km'],
                'percentual_plataforma' => $validated['percentual_plataforma'],
                'ativo' => $request->boolean('ativo', true),
            ]);
        }

        return redirect()->route('admin.settings')->with('status', 'Configuracoes de entrega atualizadas.');
    }

    public function auditIndex(Request $request): View
    {
        $isUnlocked = (bool) $request->session()->get('admin_audit_unlocked', false);

        if (!$isUnlocked) {
            return view('admin.audit-unlock');
        }

        $query = $this->applyAuditFilters($request, SystemAuditLog::query()->latest('created_at'));

        return view('admin.audit-index', [
            'logs' => $query->paginate(40)->withQueryString(),
        ]);
    }

    public function auditUnlock(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'admin_password' => ['required', 'string', 'max:255'],
        ]);

        $admin = $request->user();
        abort_unless($admin && $admin->is_admin, 403);

        if (!Hash::check((string) $validated['admin_password'], (string) $admin->password)) {
            return back()->withErrors(['admin_password' => 'Senha do admin invalida.']);
        }

        $request->session()->put('admin_audit_unlocked', true);

        return redirect()->route('admin.audit.index')->with('status', 'Auditoria desbloqueada.');
    }

    public function auditLock(Request $request): Response
    {
        $request->session()->forget('admin_audit_unlocked');
        return response()->noContent();
    }

    public function auditExport(Request $request): StreamedResponse|RedirectResponse
    {
        $isUnlocked = (bool) $request->session()->get('admin_audit_unlocked', false);
        if (!$isUnlocked) {
            return redirect()->route('admin.audit.index')->withErrors([
                'audit_export' => 'Desbloqueie a auditoria novamente para exportar.',
            ]);
        }

        $query = $this->applyAuditFilters($request, SystemAuditLog::query()->latest('created_at'));
        $logs = $query->limit(5000)->get();

        $fileName = 'auditoria_geral_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($logs) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['data', 'modulo', 'acao', 'usuario_id', 'perfil_usuario', 'entidade_tipo', 'entidade_id', 'nivel_risco', 'ip']);

            foreach ($logs as $log) {
                fputcsv($out, [
                    optional($log->created_at)->format('Y-m-d H:i:s'),
                    $log->modulo,
                    $log->acao,
                    $log->usuario_id,
                    $log->perfil_usuario,
                    $log->entidade_tipo,
                    $log->entidade_id,
                    $log->nivel_risco,
                    $log->ip,
                ]);
            }

            fclose($out);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function applyAuditFilters(Request $request, $query)
    {
        if ($request->filled('data_inicio')) {
            $query->whereDate('created_at', '>=', $request->string('data_inicio')->toString());
        }
        if ($request->filled('data_fim')) {
            $query->whereDate('created_at', '<=', $request->string('data_fim')->toString());
        }
        if ($request->filled('modulo')) {
            $query->where('modulo', 'like', '%'.$request->string('modulo')->toString().'%');
        }
        if ($request->filled('nivel_risco')) {
            $query->where('nivel_risco', $request->string('nivel_risco')->toString());
        }
        if ($request->filled('acao')) {
            $query->where('acao', 'like', '%'.$request->string('acao')->toString().'%');
        }

        return $query;
    }

    public function updateAuditSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'enabled' => ['nullable', 'boolean'],
            'min_risk_level' => ['required', 'in:baixo,medio,alto,critico'],
            'active_retention_days' => ['required', 'integer', 'min:7', 'max:3650'],
            'archive_after_days' => ['required', 'integer', 'min:30', 'max:3650'],
            'auto_integrity_verification' => ['nullable', 'boolean'],
            'alert_chain_break' => ['nullable', 'boolean'],
            'encrypted_export_enabled' => ['nullable', 'boolean'],
            'retention_low_days' => ['required', 'integer', 'min:30', 'max:3650'],
            'retention_medium_days' => ['required', 'integer', 'min:60', 'max:7300'],
            'retention_high_days' => ['required', 'integer', 'min:365', 'max:7300'],
            'retention_critical_permanent' => ['nullable', 'boolean'],
        ]);

        $settings = AuditCoreSetting::query()->firstOrCreate([]);
        $settings->update([
            'enabled' => $request->boolean('enabled'),
            'min_risk_level' => $validated['min_risk_level'],
            'active_retention_days' => $validated['active_retention_days'],
            'archive_after_days' => $validated['archive_after_days'],
            'auto_integrity_verification' => $request->boolean('auto_integrity_verification'),
            'alert_chain_break' => $request->boolean('alert_chain_break'),
            'encrypted_export_enabled' => $request->boolean('encrypted_export_enabled'),
            'retention_low_days' => $validated['retention_low_days'],
            'retention_medium_days' => $validated['retention_medium_days'],
            'retention_high_days' => $validated['retention_high_days'],
            'retention_critical_permanent' => $request->boolean('retention_critical_permanent'),
        ]);

        $this->auditLoggerService->logFromRequest(
            $request,
            'configuracao_global',
            'admin.settings.audit.update',
            'critico',
            'audit_core_settings',
            $settings->id
        );

        return redirect()->route('admin.settings')->with('status', 'Configuracoes de auditoria atualizadas.');
    }

    public function sendAuditExportOtp(Request $request): RedirectResponse
    {
        $admin = $request->user();
        abort_unless($admin && $admin->is_admin && $admin->admin_level === 'super', 403);

        try {
            $this->twoFactorService->sendEmailCode($admin, 'audit_export', $request->ip(), 10);
        } catch (HttpException $exception) {
            if ($exception->getStatusCode() === 429) {
                return back()->withErrors([
                    'audit_export' => $exception->getMessage() ?: 'Muitas solicitacoes. Tente novamente em instantes.',
                ]);
            }
            throw $exception;
        }

        return back()->with('status', 'Codigo de exportacao enviado para o email do super admin.');
    }

    public function validateAuditChain(Request $request): RedirectResponse
    {
        $admin = $request->user();
        abort_unless($admin && $admin->is_admin, 403);

        $result = $this->auditIntegrityValidator->validateAuditChain($admin->id);

        $this->auditLoggerService->logFromRequest(
            $request,
            'seguranca',
            'admin.settings.audit.validate',
            'critico',
            'system_audit_logs',
            null,
            ['checked' => $result['checked'], 'ok' => $result['ok']]
        );

        if (!$result['ok']) {
            return back()->withErrors([
                'audit_integrity' => 'Falha de integridade detectada em '.count($result['errors']).' registro(s).',
            ]);
        }

        return back()->with('status', 'Cadeia de auditoria validada com sucesso.');
    }

    public function exportAuditLogs(Request $request): Response|RedirectResponse
    {
        $admin = $request->user();
        abort_unless($admin && $admin->is_admin && $admin->admin_level === 'super', 403);

        $settings = AuditCoreSetting::query()->firstOrCreate([]);
        if (!$settings->encrypted_export_enabled) {
            return back()->withErrors(['audit_export' => 'Exportacao criptografada esta desativada.']);
        }

        $validated = $request->validate([
            'otp_code' => ['required', 'digits:6'],
            'admin_password' => ['required', 'string', 'max:255'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date'],
        ]);

        if (!$this->twoFactorService->verifyEmailCode($admin, 'audit_export', (string) $validated['otp_code'])) {
            return back()->withErrors(['audit_export' => 'Codigo OTP invalido ou expirado.']);
        }

        if (!Hash::check((string) $validated['admin_password'], (string) $admin->password)) {
            return back()->withErrors(['audit_export' => 'Senha do admin invalida.']);
        }

        $query = SystemAuditLog::query()->orderBy('created_at')->orderBy('id');
        if (!empty($validated['from_date'])) {
            $query->whereDate('created_at', '>=', $validated['from_date']);
        }
        if (!empty($validated['to_date'])) {
            $query->whereDate('created_at', '<=', $validated['to_date']);
        }

        $payload = $query->get()->map(fn ($log) => [
            'id' => $log->id,
            'modulo' => $log->modulo,
            'entidade_tipo' => $log->entidade_tipo,
            'entidade_id' => $log->entidade_id,
            'acao' => $log->acao,
            'usuario_id' => $log->usuario_id,
            'perfil_usuario' => $log->perfil_usuario,
            'hospital_id' => $log->hospital_id,
            'ip' => $log->ip,
            'user_agent' => $log->user_agent,
            'payload_resumo' => $log->payload_resumo,
            'payload_hash' => $log->payload_hash,
            'hash_anterior' => $log->hash_anterior,
            'hash_atual' => $log->hash_atual,
            'assinatura_integridade' => $log->assinatura_integridade,
            'nivel_risco' => $log->nivel_risco,
            'created_at' => (string) $log->created_at,
        ])->all();

        $integrity = $this->auditIntegrityValidator->validateAuditChain($admin->id);
        $bundle = [
            'exported_at' => now()->toIso8601String(),
            'exported_by' => $admin->id,
            'integrity' => $integrity,
            'logs' => $payload,
        ];

        $encrypted = $this->encryptBundle($bundle);
        $fileName = 'audit_export_'.now()->format('Ymd_His').'.enc';
        $path = 'exports/'.$fileName;
        Storage::disk('local')->put($path, $encrypted);

        $this->auditLoggerService->logFromRequest(
            $request,
            'configuracao_global',
            'admin.settings.audit.export',
            'critico',
            'system_audit_logs',
            null,
            ['export_size' => count($payload)]
        );

        return response(Storage::disk('local')->get($path), 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
        ]);
    }

    private function encryptBundle(array $bundle): string
    {
        $plaintext = json_encode($bundle, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $cipher = (string) config('audit.export_cipher', 'AES-256-CBC');
        $key = hash('sha256', (string) config('audit.system_secret', config('app.key')), true);
        $ivLength = openssl_cipher_iv_length($cipher);
        $iv = random_bytes($ivLength ?: 16);
        $encrypted = openssl_encrypt((string) $plaintext, $cipher, $key, OPENSSL_RAW_DATA, $iv);

        return base64_encode($iv).'::'.base64_encode((string) $encrypted);
    }

    public function editUser(User $user): View
    {
        $actor = auth()->user();

        if (($user->admin_level === 'super') && ($actor->admin_level !== 'super')) {
            abort(403, 'Somente o admin geral pode editar este usuario.');
        }

        return view('admin.user-edit', compact('user'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        $canManageAdmins = $actor->canManageAdmins();

        if (($user->admin_level === 'super') && ($actor->admin_level !== 'super')) {
            abort(403, 'Somente o admin geral pode editar este usuario.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'type' => ['required', 'in:user,company,needy,hospital'],
            'account_type' => ['nullable', 'in:user,company,hospital'],
            'blood_group' => ['required_if:type,needy', 'nullable', 'string', 'max:10'],
            'blood_visibility' => ['nullable', 'boolean'],
            'company_name' => ['required_if:type,company', 'nullable', 'string', 'max:255'],
            'nif' => ['nullable', 'regex:/^[0-9]+$/', 'max:30', Rule::unique('users', 'nif')->ignore($user->id)],
            'category' => ['required_if:type,company', 'nullable', 'string', 'max:100'],
            'description' => ['required_if:type,needy', 'nullable', 'string', 'max:2000'],
            'phone_country_code' => ['required_with:phone_number', 'nullable', 'regex:/^\\+[0-9]+$/', 'max:6'],
            'phone_number' => ['required_with:phone_country_code', 'nullable', 'regex:/^[0-9]+$/', 'max:30'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_admin' => ['nullable', 'boolean'],
            'admin_level' => ['nullable', 'in:limited,full'],
        ]);

        if (!in_array($validated['type'], ['user', 'needy'], true)) {
            $validated['blood_group'] = null;
            $validated['blood_visibility'] = false;
        }

        $validated['blood_type'] = $validated['blood_group'] ?? null;

        if ($validated['type'] !== 'company') {
            $validated['company_name'] = null;
            $validated['nif'] = null;
            $validated['category'] = null;
        }

        if ($validated['type'] !== 'needy') {
            $validated['description'] = null;
        }

        if (!array_key_exists('account_type', $validated) || empty($validated['account_type'])) {
            if (($validated['type'] ?? null) === 'company') {
                $validated['account_type'] = 'company';
            } elseif (($validated['type'] ?? null) === 'hospital') {
                $validated['account_type'] = 'hospital';
            } else {
                $validated['account_type'] = 'user';
            }
        }

        if ($canManageAdmins) {
            $validated['is_admin'] = $request->boolean('is_admin');

            if ($validated['is_admin']) {
                $validated['admin_level'] = $request->input('admin_level', 'limited');
                if (!in_array($validated['admin_level'], ['limited', 'full'], true)) {
                    $validated['admin_level'] = 'limited';
                }
            } else {
                $validated['admin_level'] = null;
            }

            // Prevent super admin from removing own super access.
            if ($actor->id === $user->id && $actor->admin_level === 'super') {
                $validated['is_admin'] = true;
                $validated['admin_level'] = 'super';
            }
        } else {
            unset($validated['is_admin'], $validated['admin_level']);
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        unset($validated['password_confirmation']);

        $user->update($validated);

        return redirect()
            ->route('admin.users.edit', $user)
            ->with('status', 'Dados atualizados com sucesso.');
    }
}
