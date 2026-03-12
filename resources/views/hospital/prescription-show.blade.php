@extends('layouts.app')

@section('title', 'Receita Digital')

@section('content')
<div class="max-w-3xl mx-auto bg-white border border-slate-200 rounded-xl p-5">
    <h1 class="text-2xl font-black mb-2">Receita Digital</h1>
    <p class="text-sm text-slate-600">Codigo unico: <strong>{{ $prescription->codigo_unico }}</strong></p>
    <p class="text-sm text-slate-600">Status: <strong>{{ strtoupper($prescription->status) }}</strong></p>
    <p class="text-sm text-slate-600">Farmacia interna: <strong>{{ $prescription->pharmacy->nome ?? 'Nao vinculada' }}</strong></p>
    <p class="text-sm text-slate-600">QR payload (base): <code>{{ $prescription->qr_payload }}</code></p>

    <div class="mt-4">
        <h2 class="font-bold mb-1">Descricao</h2>
        <p class="text-slate-700 whitespace-pre-line">{{ $prescription->descricao }}</p>
    </div>

    <div class="mt-4">
        <h2 class="font-bold mb-1">Medicamentos</h2>
        @if(!empty($prescription->medicamentos))
            <ul class="list-disc pl-5 text-sm text-slate-700">
                @foreach($prescription->medicamentos as $item)
                    <li>{{ $item['nome'] ?? 'Medicamento' }} - {{ $item['dosagem'] ?? 's/dosagem' }} - {{ $item['frequencia'] ?? 's/frequencia' }}</li>
                @endforeach
            </ul>
        @else
            <p class="text-sm text-slate-600">Sem medicamentos estruturados.</p>
        @endif
    </div>

    <div class="mt-4">
        <h2 class="font-bold mb-1">Historico de Validacao</h2>
        <div class="space-y-2">
            @forelse($prescription->validations as $log)
                <div class="border border-slate-200 rounded-lg p-2 text-sm">
                    {{ strtoupper($log->status) }} - {{ $log->pharmacy->nome ?? 'Farmacia interna' }} - {{ $log->data_validacao?->format('d/m/Y H:i') }}
                </div>
            @empty
                <p class="text-sm text-slate-600">Sem validacoes registradas.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
