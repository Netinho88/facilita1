@extends('layouts.app')

@section('title', 'Agendar Consulta')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-black mb-4">Agendar Consulta - {{ $hospital->nome_oficial }}</h1>

    <div class="mb-4 rounded-xl border border-cyan-100 bg-cyan-50 p-4 text-sm text-cyan-900">
        <p class="font-bold">Teleconsulta Inteligente</p>
        <p class="mt-1">
            Disponibilidade do horario e validada automaticamente. Se sua triagem indicar emergencia, o sistema bloqueia teleconsulta para sua seguranca.
        </p>
        @if(in_array((string) $hospital->tipo, ['privado', 'clinica'], true))
            <p class="mt-2 font-semibold">
                Hospital privado: pagamento via carteira obrigatorio.
                Valor: AOA {{ number_format((float) $hospital->teleconsulta_preco, 2, ',', '.') }}
            </p>
        @endif
    </div>

    <form method="POST" action="{{ route('hospital.appointments.store', $hospital->id) }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-gray-100 p-5 grid gap-3 shadow-sm">
        @csrf
        <select name="specialist_id" class="px-3 py-2 border rounded-lg">
            <option value="">Sem preferencia</option>
            @foreach ($specialists as $specialist)
                <option value="{{ $specialist->id }}">{{ $specialist->nome }} - {{ $specialist->especialidade }}</option>
            @endforeach
        </select>
        <select name="tipo_consulta" class="px-3 py-2 border rounded-lg" required id="tipo_consulta">
            <option value="presencial">Presencial</option>
            <option value="teleconsulta" @disabled(!$hospital->teleconsulta_ativa)>Teleconsulta</option>
        </select>
        @if(!$hospital->teleconsulta_ativa)
            <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                Este hospital esta com teleconsulta temporariamente desativada.
            </p>
        @endif
        <input type="date" name="data" class="px-3 py-2 border rounded-lg" required>
        <input type="time" name="hora" class="px-3 py-2 border rounded-lg" required>
        <textarea name="motivo" rows="3" class="px-3 py-2 border rounded-lg" placeholder="Motivo da consulta"></textarea>
        @if(in_array((string) $hospital->tipo, ['privado', 'clinica'], true))
            <div id="wallet_pin_wrapper">
                <label class="text-sm font-semibold text-slate-700">PIN da carteira (obrigatorio para teleconsulta)</label>
                <input type="password" name="wallet_pin" maxlength="6" inputmode="numeric" class="mt-1 w-full px-3 py-2 border rounded-lg" placeholder="Digite o PIN da carteira">
            </div>
        @endif
        <input type="file" name="anexos[]" multiple accept=".pdf,.jpg,.jpeg,.png" class="px-3 py-2 border rounded-lg">
        <input type="file" name="comprovante_pagamento" accept=".pdf,.jpg,.jpeg,.png" class="px-3 py-2 border rounded-lg">
        <button class="px-4 py-2 bg-cyan-700 text-white rounded-lg hover:bg-cyan-800 transition-colors">Enviar Solicitacao</button>
    </form>
</div>

@push('scripts')
<script>
    (function () {
        const typeField = document.getElementById('tipo_consulta');
        const walletWrap = document.getElementById('wallet_pin_wrapper');
        if (!typeField || !walletWrap) {
            return;
        }

        const syncState = () => {
            walletWrap.style.display = typeField.value === 'teleconsulta' ? 'block' : 'none';
        };

        typeField.addEventListener('change', syncState);
        syncState();
    })();
</script>
@endpush
@endsection
