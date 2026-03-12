@extends('layouts.hospital')

@section('title', 'Matching de Doadores')

@section('content')
<h1 class="text-2xl font-black mb-2">Matching de Doadores</h1>
<p class="text-sm text-slate-600 mb-4">Pedido #{{ $donationRequest->id }} - Tipo {{ $donationRequest->blood_type }} ({{ strtoupper($donationRequest->urgencia) }})</p>

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left">Nome</th>
                <th class="px-4 py-3 text-left">Tipo</th>
                <th class="px-4 py-3 text-left">Grupo</th>
                <th class="px-4 py-3 text-left">Distancia (km)</th>
                <th class="px-4 py-3 text-left">Nivel</th>
                <th class="px-4 py-3 text-left">Telefone</th>
                <th class="px-4 py-3 text-left">Disponibilidade</th>
                <th class="px-4 py-3 text-left">Acao</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($donors as $donor)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $donor->name }}</td>
                    <td class="px-4 py-2">
                        @if (($donor->matching_source ?? '') === 'doador')
                            <span class="inline-flex items-center px-2 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-semibold">Doador</span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold">Usuario</span>
                        @endif
                    </td>
                    <td class="px-4 py-2">{{ $donor->blood_type ?? $donor->blood_group ?? '-' }}</td>
                    <td class="px-4 py-2">
                        @if (($donor->matching_distance_km ?? null) !== null)
                            {{ number_format($donor->matching_distance_km, 2) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-4 py-2 uppercase">{{ optional($donor->userLevel)->nivel ?? 'bronze' }}</td>
                    <td class="px-4 py-2">{{ trim(($donor->phone_country_code ?? '') . ' ' . ($donor->phone_number ?? '')) ?: '-' }}</td>
                    <td class="px-4 py-2">{{ $donor->disponivel_emergencia ? 'Sim' : 'Nao' }}</td>
                    <td class="px-4 py-2">
                        <form method="POST" action="{{ route('chat.start') }}">
                            @csrf
                            <input type="hidden" name="seller_user_id" value="{{ $donor->id }}">
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-brand text-white text-xs font-bold hover:bg-orange-600">
                                Conversar
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-4 py-6 text-center text-slate-500">Nenhum resultado compativel encontrado.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
