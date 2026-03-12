<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyCategory;
use App\Services\SolidarityPointService;
use App\Services\SystemConfigService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function __construct(
        private SolidarityPointService $pointService,
        private SystemConfigService $configService
    ) {
    }

    /**
     * Display the profile page.
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        $user = auth()->user()->load('company.category');

        return view('dashboard.profile', [
            'user' => $user,
            'companyCategories' => CompanyCategory::where('type', 'empresa')->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the authenticated user's profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = $request->user();
        $this->normalizeDecimalInputs($request, ['location_latitude', 'location_longitude', 'location_accuracy']);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'type' => ['required', 'in:user,company,needy,hospital'],
            'account_type' => ['nullable', 'in:user,company,hospital'],
            'blood_group' => ['required_if:type,needy', 'nullable', 'string', 'max:10'],
            'blood_visibility' => ['nullable', 'boolean'],
            'is_donor' => ['nullable', 'boolean'],
            'disponivel_emergencia' => ['nullable', 'boolean'],
            'raio_disponivel_km' => ['nullable', 'integer', 'min:1', 'max:500'],
            'ultima_doacao' => ['nullable', 'date'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'nif' => ['nullable', 'regex:/^[0-9]+$/', 'max:30', Rule::unique('users', 'nif')->ignore($user->id)],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['required_if:type,needy', 'nullable', 'string', 'max:2000'],
            'phone_country_code' => ['required_with:phone_number', 'nullable', 'regex:/^\\+[0-9]+$/', 'max:6'],
            'phone_number' => ['required_with:phone_country_code', 'nullable', 'regex:/^[0-9]+$/', 'max:30'],
            'location_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'location_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'location_accuracy' => ['nullable', 'numeric', 'min:0'],
        ]);

        if ($validated['type'] !== 'needy') {
            $validated['description'] = null;
        }

        if (!in_array($validated['type'], ['user', 'needy'], true)) {
            $validated['blood_group'] = null;
            $validated['is_donor'] = false;
            $validated['disponivel_emergencia'] = false;
            $validated['raio_disponivel_km'] = 20;
            $validated['ultima_doacao'] = null;
        }

        $validated['blood_type'] = $validated['blood_group'] ?? null;

        if (($validated['type'] ?? null) !== 'user' && ($validated['type'] ?? null) !== 'needy') {
            $validated['blood_visibility'] = false;
        }

        $wasDonor = (bool) $user->is_donor;
        $wasVisible = (bool) $user->blood_visibility;

        if (in_array($validated['type'], ['user', 'needy'], true)) {
            $validated['is_donor'] = $request->boolean('is_donor');
            $validated['disponivel_emergencia'] = $request->boolean('disponivel_emergencia');
            $validated['blood_visibility'] = $request->boolean('blood_visibility');
            $validated['raio_disponivel_km'] = (int) ($validated['raio_disponivel_km'] ?? ($user->raio_disponivel_km ?? 20));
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

        $locationLat = $validated['location_latitude'] ?? null;
        $locationLng = $validated['location_longitude'] ?? null;
        $locationAccuracy = $validated['location_accuracy'] ?? null;

        unset($validated['location_latitude'], $validated['location_longitude'], $validated['location_accuracy']);

        if ($locationLat !== null && $locationLng !== null) {
            $validated['latitude'] = $locationLat;
            $validated['longitude'] = $locationLng;
            $validated['location_accuracy'] = $locationAccuracy;
            $validated['location_updated_at'] = now();
        }

        $user->update($validated);

        if (!$wasDonor && $user->is_donor) {
            $settings = $this->configService->settings();
            $this->pointService->addPoints($user, (int) $settings->pontos_perfil_completo, 'perfil_doador_completo');
        }

        if (!$wasVisible && $user->blood_visibility) {
            $settings = $this->configService->settings();
            $this->pointService->addPoints($user, (int) $settings->pontos_grupo_visivel, 'grupo_visivel');
        }

        if ($locationLat !== null && $locationLng !== null && $user->company) {
            $user->company->update([
                'latitude' => $locationLat,
                'longitude' => $locationLng,
            ]);
        }

        $message = 'Perfil atualizado com sucesso.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ]);
        }

        return redirect()
            ->route('profile.index')
            ->with('status', $message);
    }

    private function normalizeDecimalInputs(Request $request, array $keys): void
    {
        $merged = [];

        foreach ($keys as $key) {
            if (!$request->has($key)) {
                continue;
            }

            $value = $request->input($key);
            if ($value === null || $value === '') {
                continue;
            }

            if (is_string($value)) {
                $normalized = str_replace([' ', ','], ['', '.'], trim($value));
                $merged[$key] = $normalized;
            }
        }

        if (!empty($merged)) {
            $request->merge($merged);
        }
    }

    /**
     * Create a company profile linked to the authenticated user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function createCompany(Request $request)
    {
        $user = $request->user()->load('company');

        if ($user->company) {
            return redirect()
                ->route('my-company.index')
                ->with('status', 'Sua empresa ja esta ativa no perfil.');
        }

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'nif' => ['nullable', 'regex:/^[0-9]+$/', 'max:30', Rule::unique('companies', 'nif')],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'business_phone' => ['nullable', 'string', 'max:30'],
            'business_email' => ['nullable', 'email', 'max:255'],
        ]);

        $category = CompanyCategory::firstOrCreate(
            ['name' => $validated['category']],
            ['type' => 'empresa']
        );

        $businessPhone = $validated['business_phone']
            ?: trim(($user->phone_country_code ?? '') . ' ' . ($user->phone_number ?? ''));
        if ($businessPhone === '') {
            $businessPhone = null;
        }

        Company::create([
            'user_id' => $user->id,
            'company_name' => $validated['company_name'],
            'nif' => $validated['nif'] ?? null,
            'company_category_id' => $category->id,
            'description' => $validated['description'] ?? null,
            'business_email' => $validated['business_email'] ?? $user->email,
            'business_phone' => $businessPhone,
            'status' => 'pending',
            'plan' => 'free',
        ]);

        $user->update([
            'company_name' => $validated['company_name'],
            'nif' => $validated['nif'] ?? null,
            'category' => $validated['category'],
        ]);

        return redirect()
            ->route('my-company.index')
            ->with('status', 'Empresa criada com sucesso. Agora voce tambem pode vender produtos e servicos.');
    }

    /**
     * Delete the linked company profile for user/needy accounts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyCompany(Request $request)
    {
        $user = $request->user()->load('company');

        if (!in_array($user->type, ['user', 'needy'], true)) {
            return redirect()
                ->route('profile.index')
                ->withErrors(['company' => 'A eliminacao de empresa por este atalho e permitida apenas para perfis Usuario e Necessitado.']);
        }

        if (!$user->company) {
            return redirect()
                ->route('profile.index')
                ->withErrors(['company' => 'Nenhuma empresa ativa encontrada para este perfil.']);
        }

        $user->company()->delete();

        $user->update([
            'company_name' => null,
            'nif' => null,
            'category' => null,
        ]);

        return redirect()
            ->route('profile.index')
            ->with('status', 'Sua empresa foi eliminada com sucesso.');
    }
}
