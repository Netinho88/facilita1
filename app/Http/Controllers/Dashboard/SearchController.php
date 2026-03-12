<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyCategory;
use App\Models\CompanyProduct;
use App\Models\FacilitaVida\Hospital;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function global(Request $request)
    {
        $authUser = $request->user();
        $q = trim((string) $request->query('q', ''));

        if ($q === '') {
            return response()->json([
                'products' => [],
                'companies' => [],
                'users' => [],
                'needy' => [],
                'hospitals' => [],
                'blood' => [],
                'categories' => [],
                'entertainment' => [],
            ]);
        }

        $products = CompanyProduct::with('company')
            ->where('is_active', true)
            ->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhereHas('company', function ($companyQuery) use ($q) {
                        $companyQuery->where('company_name', 'like', "%{$q}%");
                    });
            })
            ->latest()
            ->take(6)
            ->get()
            ->map(function (CompanyProduct $product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'company' => $product->company?->company_name,
                    'price' => $product->price,
                    'url' => $product->company
                        ? route('market.company.profile', $product->company).'?produto='.$product->id
                        : null,
                ];
            })
            ->values();

        $companies = Company::with('category')
            ->where(function ($query) use ($q) {
                $query->where('company_name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            })
            ->latest()
            ->take(6)
            ->get()
            ->map(function (Company $company) {
                return [
                    'id' => $company->id,
                    'name' => $company->company_name,
                    'category' => $company->category?->name,
                    'url' => route('market.company.profile', $company),
                ];
            })
            ->values();

        $users = User::query()
            ->where(function ($adminQuery) {
                $adminQuery->whereNull('is_admin')
                    ->orWhere('is_admin', false);
            })
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            })
            ->latest()
            ->take(6)
            ->get()
            ->map(function (User $user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'url' => route('profile.public', $user),
                ];
            })
            ->values();

        $needy = User::query()
            ->where('type', 'needy')
            ->where(function ($adminQuery) {
                $adminQuery->whereNull('is_admin')
                    ->orWhere('is_admin', false);
            })
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            })
            ->latest()
            ->take(6)
            ->get()
            ->map(function (User $user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'url' => route('profile.public', $user),
                ];
            })
            ->values();

        $hospitals = Hospital::query()
            ->where('status', 'aprovado')
            ->where(function ($query) use ($q) {
                $query->where('nome_oficial', 'like', "%{$q}%")
                    ->orWhere('provincia', 'like', "%{$q}%")
                    ->orWhere('municipio', 'like', "%{$q}%")
                    ->orWhere('tipo', 'like', "%{$q}%");
            })
            ->latest()
            ->take(6)
            ->get()
            ->map(function (Hospital $hospital) {
                return [
                    'id' => $hospital->id,
                    'name' => $hospital->nome_oficial,
                    'type' => ucfirst(str_replace('_', ' ', $hospital->tipo)),
                    'location' => trim(($hospital->provincia ?? '').' / '.($hospital->municipio ?? '')),
                    'url' => route('hospital.public', $hospital),
                ];
            })
            ->values();

        $bloodQuery = User::query()
            ->where(function ($query) {
                $query->where(function ($bloodTypeQuery) {
                    $bloodTypeQuery->whereNotNull('blood_type')
                        ->where('blood_type', '!=', '');
                })->orWhere(function ($bloodGroupQuery) {
                    $bloodGroupQuery->whereNotNull('blood_group')
                        ->where('blood_group', '!=', '');
                });
            });

        $canViewAllBlood = $authUser && $authUser->isHospitalApproved();
        if (!$canViewAllBlood) {
            $bloodQuery->where('blood_visibility', true);
        }

        $blood = $bloodQuery
            ->where(function ($adminQuery) {
                $adminQuery->whereNull('is_admin')
                    ->orWhere('is_admin', false);
            })
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('blood_type', 'like', "%{$q}%")
                    ->orWhere('blood_group', 'like', "%{$q}%");
            })
            ->latest()
            ->take(6)
            ->get()
            ->map(function (User $user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'blood_group' => $user->blood_type ?: $user->blood_group,
                    'url' => route('profile.public', $user),
                ];
            })
            ->values();

        $categories = CompanyCategory::query()
            ->where('name', 'like', "%{$q}%")
            ->orderBy('name')
            ->take(6)
            ->get()
            ->map(function (CompanyCategory $category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'type' => $category->type,
                    'url' => route('companies.index').'?categoria='.urlencode($category->name),
                ];
            })
            ->values();

        $entertainment = [];
        $qLower = mb_strtolower($q);
        if (str_contains($qLower, 'entretenimento') || str_contains($qLower, 'entertain')) {
            $entertainment[] = [
                'id' => 1,
                'name' => 'Entretenimento',
                'category' => 'Conteudos',
                'url' => route('entertainment.index'),
            ];
        }

        return response()->json([
            'products' => $products,
            'companies' => $companies,
            'users' => $users,
            'needy' => $needy,
            'hospitals' => $hospitals,
            'blood' => $blood,
            'categories' => $categories,
            'entertainment' => $entertainment,
        ]);
    }
}
