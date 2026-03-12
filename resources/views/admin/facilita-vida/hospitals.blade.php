@extends('layouts.admin')

@section('title', 'Hospitais FV')
@section('page_title', 'Facilita Vida - Hospitais')

@section('content')
<div class="space-y-3">
    @foreach($hospitals as $hospital)
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="font-bold">{{ $hospital->nome_oficial }}</p>
                    <p class="text-xs text-gray-500">{{ $hospital->user->name ?? '-' }} | {{ $hospital->provincia }} / {{ $hospital->municipio }}</p>
                    <p class="text-xs text-gray-500">Status: {{ strtoupper($hospital->status) }}</p>
                    @if($hospital->motivo_suspensao)
                        <p class="text-xs text-red-600">Motivo suspensao: {{ $hospital->motivo_suspensao }}</p>
                    @endif
                </div>
                <a href="{{ route('admin.facilita-vida.hospitals.show', $hospital) }}" class="px-3 py-2 rounded-lg bg-slate-100 text-sm">Detalhes</a>
            </div>
            <div class="mt-3 flex flex-wrap gap-2">
                <form method="POST" action="{{ route('admin.facilita-vida.hospitals.approve', $hospital) }}">@csrf<button class="px-3 py-2 rounded bg-emerald-600 text-white text-xs">Aprovar</button></form>
                <form method="POST" action="{{ route('admin.facilita-vida.hospitals.reject', $hospital) }}">@csrf<button class="px-3 py-2 rounded bg-red-600 text-white text-xs">Rejeitar</button></form>
                <form method="POST" action="{{ route('admin.facilita-vida.hospitals.reactivate', $hospital) }}" class="flex gap-1">@csrf<input type="hidden" name="confirm_text" value="CONFIRMAR"><button class="px-3 py-2 rounded bg-blue-600 text-white text-xs">Reativar</button></form>
            </div>
            <form method="POST" action="{{ route('admin.facilita-vida.hospitals.suspend', $hospital) }}" class="mt-2 grid md:grid-cols-4 gap-2">
                @csrf
                <input name="motivo_suspensao" class="px-2 py-1 border rounded text-xs" placeholder="Motivo suspensao" required>
                <input name="dias" type="number" min="1" class="px-2 py-1 border rounded text-xs" placeholder="Dias">
                <label class="text-xs flex items-center gap-1"><input type="checkbox" name="permanente" value="1"> Permanente</label>
                <div class="flex gap-2">
                    <input name="confirm_text" class="px-2 py-1 border rounded text-xs" placeholder="Digite CONFIRMAR" required>
                    <button class="px-3 py-1 rounded bg-amber-600 text-white text-xs">Suspender</button>
                </div>
            </form>
        </div>
    @endforeach
</div>
<div class="mt-4">{{ $hospitals->links() }}</div>
@endsection
