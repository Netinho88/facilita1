<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonorController extends Controller
{
    public function ranking(Request $request, ?string $provincia = null): View
    {
        $provincia = $provincia ?: $request->query('provincia');

        $query = User::query()
            ->leftJoin('user_levels', 'users.id', '=', 'user_levels.user_id')
            ->select([
                'users.id as user_id',
                \DB::raw('COALESCE(user_levels.total_pontos, 0) as total_pontos'),
                \DB::raw("COALESCE(user_levels.nivel, 'bronze') as nivel"),
                'users.name',
                'users.provincia',
                'users.blood_type',
            ])
            ->where('users.is_donor', true);

        if ($provincia) {
            $query->where('users.provincia', $provincia);
        }

        $donors = $query
            ->orderByDesc('total_pontos')
            ->limit(10)
            ->get();

        return view('facilita-vida.ranking', [
            'donors' => $donors,
            'provincia' => $provincia,
            'provincias' => User::query()
                ->whereNotNull('provincia')
                ->where('provincia', '!=', '')
                ->distinct()
                ->orderBy('provincia')
                ->pluck('provincia'),
        ]);
    }
}
