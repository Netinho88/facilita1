@extends('layouts.app')

@section('title', 'Receitas Digitais')

@section('content')
<div class="max-w-5xl mx-auto">
    <h1 class="text-2xl font-black mb-4">Receitas Digitais</h1>

    <div class="space-y-3">
        @foreach ($prescriptions as $prescription)
            <div class="bg-white border border-slate-200 rounded-xl p-4 flex items-center justify-between">
                <div>
                    <p class="font-bold">Codigo: {{ $prescription->codigo_unico }}</p>
                    <p class="text-sm text-slate-600">Status: {{ strtoupper($prescription->status) }}</p>
                    <p class="text-sm text-slate-600">Validade: {{ $prescription->validade_ate?->format('d/m/Y') ?? 'N/A' }}</p>
                </div>
                <a href="{{ route('prescriptions.show', $prescription) }}" class="px-3 py-2 bg-slate-900 text-white rounded-lg text-sm">Ver</a>
            </div>
        @endforeach
    </div>

    <div class="mt-4">{{ $prescriptions->links() }}</div>
</div>
@endsection
