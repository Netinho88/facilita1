<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use App\Services\WalletPinRateLimiter;
use Illuminate\Support\Facades\Hash;

class NeedyController extends Controller
{
    public function __construct(private WalletPinRateLimiter $walletPinRateLimiter)
    {
    }

    public function index()
    {
        $needyUsers = User::query()
            ->where('type', 'needy')
            ->latest()
            ->take(20)
            ->get();

        $posts = $needyUsers->map(function (User $user, int $index) {
            $categories = ['Alimentos', 'Saúde', 'Roupas', 'Financeiro', 'Educação', 'Abrigo'];
            return [
                'id' => $user->id,
                'name' => $user->name ?? 'Necessitado',
                'category' => $categories[$index % count($categories)],
                'title' => $user->description ? mb_strimwidth($user->description, 0, 40, '...') : 'Preciso de ajuda',
                'urgency' => $index % 2 === 0 ? 'Alta' : 'Média',
                'raised' => null,
                'target' => null,
            ];
        })->values();

        return view('dashboard.needy', [
            'posts' => $posts,
        ]);
    }

    public function donate(Request $request, User $user)
    {
        if (($user->type ?? null) !== 'needy') {
            abort(404);
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'wallet_pin' => ['required', 'digits_between:4,6'],
        ]);

        $donorWallet = Wallet::firstOrCreate(['user_id' => $request->user()->id]);
        if (!$donorWallet->pin_hash) {
            return redirect()
                ->back()
                ->withErrors(['Defina o PIN da carteira antes de usar a Carteira Facilita.'])
                ->with('pin_required', true);
        }
        if ($blockUntil = $this->walletPinRateLimiter->blockedUntil($request->user()->id)) {
            if ($blockUntil->isFuture()) {
                return redirect()->back()
                    ->withErrors(['wallet_pin' => 'Muitas tentativas incorretas. Tente novamente em 15 minutos.']);
            }
        }
        if (!Hash::check($validated['wallet_pin'], $donorWallet->pin_hash)) {
            $result = $this->walletPinRateLimiter->registerFailure($request->user()->id);
            $message = $result['blocked']
                ? 'Muitas tentativas incorretas. Tente novamente em 15 minutos.'
                : 'PIN da carteira invalido.';

            return redirect()->back()
                ->withErrors(['wallet_pin' => $message])
                ->with('pin_invalid', true);
        }
        $this->walletPinRateLimiter->clear($request->user()->id);
        if ($donorWallet->balance_available < $validated['amount']) {
            return redirect()->back()->withErrors(['Saldo insuficiente na carteira.']);
        }

        $needyWallet = Wallet::firstOrCreate(['user_id' => $user->id]);

        $donorWallet->update([
            'balance_available' => $donorWallet->balance_available - $validated['amount'],
        ]);

        $needyWallet->update([
            'balance_available' => $needyWallet->balance_available + $validated['amount'],
        ]);

        WalletTransaction::create([
            'wallet_id' => $donorWallet->id,
            'type' => 'donation_out',
            'amount' => $validated['amount'],
            'from_user_id' => $request->user()->id,
            'to_user_id' => $user->id,
            'description' => 'Doacao para necessitado',
        ]);

        WalletTransaction::create([
            'wallet_id' => $needyWallet->id,
            'type' => 'donation_in',
            'amount' => $validated['amount'],
            'from_user_id' => $request->user()->id,
            'to_user_id' => $user->id,
            'description' => 'Doacao recebida',
        ]);

        return redirect()->back()->with('status', 'Doacao realizada com sucesso.');
    }
}
