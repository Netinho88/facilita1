@extends('layouts.hospital')

@section('title', 'Receitas Pendentes')

@section('content')
<div class="space-y-5">
    <h1 class="text-2xl font-black">Receitas Pendentes</h1>

    <form method="POST" action="{{ route('hospital.prescriptions.validate') }}" class="bg-white border border-slate-200 rounded-xl p-4 flex gap-2">
        @csrf
        <input name="codigo_unico" class="flex-1 px-3 py-2 border border-slate-300 rounded-lg" placeholder="Codigo unico da receita" required>
        <button class="px-4 py-2 rounded-lg bg-slate-900 text-white">Validar</button>
    </form>

    <div class="space-y-3">
        @foreach($prescriptions as $prescription)
            <div class="bg-white border border-slate-200 rounded-xl p-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="font-bold">{{ $prescription->codigo_unico }}</p>
                    <p class="text-sm text-slate-600">Paciente: {{ $prescription->user->name ?? '-' }}</p>
                    <p class="text-sm text-slate-600">Farmacia: {{ $prescription->pharmacy->nome ?? 'Nao vinculada' }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('prescriptions.show', $prescription) }}" class="px-3 py-2 rounded-lg border border-slate-300 text-sm">Detalhes</a>
                    <form method="POST" action="{{ route('hospital.prescriptions.use', $prescription) }}">
                        @csrf
                        <button class="px-3 py-2 rounded-lg bg-emerald-600 text-white text-sm">Marcar utilizada</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div>{{ $prescriptions->links() }}</div>
</div>
@endsection

