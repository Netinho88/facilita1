<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\Hospital;
use App\Models\Company;
use App\Models\CompanyCategory;
use App\Models\User;
use App\Services\DashboardRedirectService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function __construct(private DashboardRedirectService $dashboardRedirectService)
    {
    }

    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'type' => ['required', 'in:user,company,needy,hospital'],
            'account_type' => ['nullable', 'in:user,company,hospital'],
            'blood_group' => ['required_if:type,needy', 'nullable', 'string', 'max:10'],
            'company_name' => ['required_if:type,company', 'nullable', 'string', 'max:255'],
            'nif' => ['nullable', 'regex:/^[0-9]+$/', 'max:30', Rule::unique('users', 'nif')],
            'category' => ['required_if:type,company', 'nullable', 'string', 'max:100'],
            'description' => ['required_if:type,needy', 'nullable', 'string', 'max:2000'],
            'phone_country_code' => ['required', 'regex:/^\\+[0-9]+$/', 'max:6'],
            'phone_number' => ['required', 'regex:/^[0-9]+$/', 'max:30'],
            'location_latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_if:type,company', 'required_if:type,needy'],
            'location_longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_if:type,company', 'required_if:type,needy'],
            'location_accuracy' => ['nullable', 'numeric', 'min:0'],
            'hospital_nome_oficial' => ['required_if:type,hospital', 'nullable', 'string', 'max:255'],
            'hospital_tipo' => ['required_if:type,hospital', 'nullable', 'in:publico,privado,clinica,banco_sangue'],
            'hospital_nif' => ['required_if:type,hospital', 'nullable', 'regex:/^[0-9]+$/', 'max:30', Rule::unique('hospitals', 'nif')],
            'hospital_licenca' => ['required_if:type,hospital', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'hospital_email_institucional' => ['required_if:type,hospital', 'nullable', 'email', 'max:255'],
            'hospital_telefone_institucional' => ['required_if:type,hospital', 'nullable', 'string', 'max:30'],
            'hospital_provincia' => ['required_if:type,hospital', 'nullable', 'string', 'max:120'],
            'hospital_municipio' => ['required_if:type,hospital', 'nullable', 'string', 'max:120'],
            'hospital_bairro' => ['nullable', 'string', 'max:120'],
            'hospital_endereco' => ['required_if:type,hospital', 'nullable', 'string', 'max:255'],
            'hospital_latitude' => ['required_if:type,hospital', 'nullable', 'numeric', 'between:-90,90'],
            'hospital_longitude' => ['required_if:type,hospital', 'nullable', 'numeric', 'between:-180,180'],
        ]);

        if ($request->type !== 'company') {
            $request->merge(['nif' => null]);
        }

        $accountType = $request->account_type;
        if (empty($accountType)) {
            if ($request->type === 'company') {
                $accountType = 'company';
            } elseif ($request->type === 'hospital') {
                $accountType = 'hospital';
            } else {
                $accountType = 'user';
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'type' => $request->type,
            'account_type' => $accountType,
            'blood_group' => $request->blood_group,
            'blood_type' => $request->blood_group,
            'blood_visibility' => true,
            'company_name' => $request->company_name,
            'nif' => $request->nif,
            'category' => $request->category,
            'description' => $request->description,
            'phone_country_code' => $request->phone_country_code,
            'phone_number' => $request->phone_number,
            'latitude' => $request->location_latitude,
            'longitude' => $request->location_longitude,
            'location_accuracy' => $request->location_accuracy,
            'location_updated_at' => ($request->filled('location_latitude') && $request->filled('location_longitude')) ? now() : null,
        ]);

        if ($user->type === 'company') {
            $companyCategory = null;
            if (!empty($request->category)) {
                $companyCategory = CompanyCategory::firstOrCreate(
                    ['name' => $request->category],
                    ['type' => 'empresa']
                );
            }

            Company::create([
                'user_id' => $user->id,
                'company_name' => $request->company_name,
                'nif' => $request->nif,
                'company_category_id' => optional($companyCategory)->id,
                'description' => $request->description,
                'business_email' => $request->email,
                'business_phone' => $request->phone_country_code . ' ' . $request->phone_number,
                'latitude' => $request->location_latitude,
                'longitude' => $request->location_longitude,
                'status' => 'pending',
                'plan' => 'free',
            ]);
        }

        if ($user->isHospital()) {
            $licensePath = $request->file('hospital_licenca')->store('hospital-licenses', 'public');

            Hospital::create([
                'user_id' => $user->id,
                'nome_oficial' => $request->hospital_nome_oficial,
                'tipo' => $request->hospital_tipo,
                'nif' => $request->hospital_nif,
                'licenca_path' => $licensePath,
                'email_institucional' => $request->hospital_email_institucional,
                'telefone_institucional' => $request->hospital_telefone_institucional,
                'provincia' => $request->hospital_provincia,
                'municipio' => $request->hospital_municipio,
                'bairro' => $request->hospital_bairro,
                'endereco' => $request->hospital_endereco,
                'latitude' => $request->hospital_latitude,
                'longitude' => $request->hospital_longitude,
                'status' => 'pendente',
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        $redirect = redirect()->route($this->dashboardRedirectService->getRouteName($user));
        if (($user->account_type ?? null) === 'company' && empty($user->nif)) {
            $redirect->with('nif_notice', 'O NIF e importante para aumentar a credibilidade da empresa. Atualize no perfil.');
        }
        if ($user->isHospital()) {
            $redirect->with('status', 'Seu cadastro esta em analise pela equipe.');
        }
        return $redirect;
    }
}
