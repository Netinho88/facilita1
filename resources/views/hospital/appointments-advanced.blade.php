@extends('layouts.hospital')

@section('title', 'Agendamentos')

@section('content')
<h1 class="text-2xl font-black mb-4">Agendamentos Avancados</h1>

<div class="space-y-3">
    @foreach ($appointments as $appointment)
        <div class="bg-white border border-slate-200 rounded-xl p-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="font-bold">{{ $appointment->user->name ?? 'Usuario' }}</p>
                    <p class="text-sm text-slate-600">
                        {{ strtoupper($appointment->tipo_consulta ?? 'presencial') }} |
                        {{ $appointment->data?->format('d/m/Y') }} {{ $appointment->hora }} |
                        {{ $appointment->specialist->nome ?? 'Sem especialista' }}
                    </p>
                    <p class="text-sm text-slate-600">{{ $appointment->motivo }}</p>
                    @if($appointment->observacoes)
                        <p class="text-xs text-slate-500 mt-1">Obs: {{ $appointment->observacoes }}</p>
                    @endif
                </div>
                <span class="text-xs px-2 py-1 rounded bg-slate-200 text-slate-700">{{ strtoupper($appointment->status) }}</span>
            </div>

            <form method="POST" action="{{ route('hospital.appointments.status', $appointment) }}" class="mt-3 grid md:grid-cols-5 gap-2">
                @csrf
                @method('PUT')
                <select name="status" class="px-3 py-2 border rounded-lg text-sm">
                    <option value="confirmado">Confirmado</option>
                    <option value="cancelado">Cancelado</option>
                    <option value="concluido">Concluido</option>
                </select>
                <input type="number" step="0.01" name="preco" value="{{ $appointment->preco }}" class="px-3 py-2 border rounded-lg text-sm" placeholder="Preco">
                <input type="text" name="observacoes" value="{{ $appointment->observacoes }}" class="px-3 py-2 border rounded-lg text-sm" placeholder="Observacoes">
                @if(($appointment->tipo_consulta ?? 'presencial') === 'teleconsulta')
                    <input type="url" name="link_sessao" value="{{ $appointment->teleconsultation->link_sessao ?? '' }}" class="px-3 py-2 border rounded-lg text-sm" placeholder="https://link-da-sessao">
                @else
                    <input type="text" disabled class="px-3 py-2 border rounded-lg text-sm bg-slate-100" value="Sem teleconsulta">
                @endif
                <button class="px-3 py-2 bg-slate-900 text-white rounded-lg text-sm">Atualizar</button>
            </form>

            <div class="mt-2 flex flex-wrap gap-2">
                <a href="{{ route('appointments.documents', $appointment) }}" class="px-2 py-1 rounded bg-slate-100 text-xs">Documentos</a>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-4">{{ $appointments->links() }}</div>
@endsection
