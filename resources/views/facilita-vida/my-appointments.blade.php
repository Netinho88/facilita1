@extends('layouts.app')

@section('title', 'Minhas Consultas')

@section('content')
<div class="max-w-5xl mx-auto">
    <h1 class="text-2xl font-black mb-4">Minhas Consultas</h1>

    @if (session('status'))
        <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    <div class="space-y-3 mb-8">
        @forelse($appointments as $appointment)
            <div class="bg-white border border-slate-200 rounded-xl p-4">
                <p class="font-bold">{{ $appointment->hospital->nome_oficial ?? 'Hospital' }}</p>
                <p class="text-sm text-slate-600">
                    {{ strtoupper($appointment->tipo_consulta ?? 'presencial') }} |
                    {{ $appointment->data?->format('d/m/Y') }} {{ $appointment->hora }} |
                    {{ $appointment->specialist->nome ?? 'Sem especialista' }}
                </p>
                <p class="text-xs mt-1">Status: <strong>{{ strtoupper($appointment->status) }}</strong></p>

                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ route('appointments.documents', $appointment) }}" class="px-3 py-2 rounded-lg bg-slate-100 text-sm">Documentos</a>
                    @if(($appointment->tipo_consulta ?? 'presencial') === 'teleconsulta' && $appointment->teleconsultation)
                        <a href="{{ route('hospital.teleconsultations.show', ['teleconsultation' => $appointment->teleconsultation->id, 'token' => $appointment->teleconsultation->room_token]) }}" class="px-3 py-2 rounded-lg bg-blue-600 text-white text-sm">Sala Teleconsulta</a>
                    @endif
                </div>

                @if($appointment->status === 'concluido')
                    <form method="POST" action="{{ route('appointments.reviews.store', $appointment) }}" class="mt-3 grid md:grid-cols-3 gap-2">
                        @csrf
                        <select name="rating" class="px-3 py-2 border rounded-lg">
                            <option value="5">5</option>
                            <option value="4">4</option>
                            <option value="3">3</option>
                            <option value="2">2</option>
                            <option value="1">1</option>
                        </select>
                        <input name="comentario" class="px-3 py-2 border rounded-lg md:col-span-2" placeholder="Comentario">
                        <button class="px-3 py-2 bg-slate-900 text-white rounded-lg text-sm md:col-span-3">Enviar avaliacao</button>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-slate-600">Nenhuma consulta registrada.</p>
        @endforelse
    </div>

    <div class="mb-6">
        <h2 class="text-xl font-black mb-3">Historico de Triagens Inteligentes</h2>
        <div class="space-y-3">
            @forelse($triageSessions as $triage)
                <div class="bg-white border border-cyan-200 rounded-xl p-4">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <p class="font-bold text-cyan-800">Triagem #{{ $triage->id }}</p>
                        <p class="text-xs text-slate-500">{{ $triage->created_at?->format('d/m/Y H:i') }}</p>
                    </div>
                    <p class="text-sm text-slate-700 mt-1">
                        Risco: <strong>{{ number_format((float) $triage->risk_score, 1) }}/10</strong> |
                        Urgencia: <strong>{{ strtoupper($triage->urgency_level) }}</strong> |
                        Especialidade: <strong>{{ $triage->recommended_specialty }}</strong>
                    </p>
                    <p class="mt-2 text-sm text-slate-700">
                        {{ $triage->explanation_text ?: 'Com base nas informacoes fornecidas, seus sintomas podem estar associados a condicoes que exigem avaliacao medica.' }}
                    </p>

                    @if($triage->top_recommended_hospital)
                        <div class="mt-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2">
                            <p class="text-sm text-emerald-800">
                                Hospital mais recomendado:
                                <strong>{{ $triage->top_recommended_hospital->nome_oficial }}</strong>
                                ({{ $triage->top_recommended_hospital->provincia }})
                            </p>
                            <a href="{{ route('hospital.public', $triage->top_recommended_hospital->id) }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                                Ver hospital recomendado
                            </a>
                        </div>
                    @endif

                    @if($triage->probableConditions->isNotEmpty())
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach($triage->probableConditions->take(3) as $condition)
                                <span class="px-2 py-1 rounded-full text-xs bg-cyan-50 text-cyan-700 border border-cyan-200">
                                    {{ $condition->condition_name }} ({{ number_format((float) $condition->probability, 0) }}%)
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('facilita-vida.triage.dismiss', $triage) }}" class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 text-red-700 text-xs font-semibold hover:bg-red-50">
                            Eliminar triagem
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-slate-600">Nenhuma triagem registrada.</p>
            @endforelse
        </div>
    </div>

    <div class="mt-4">{{ $appointments->links() }}</div>
</div>
@endsection
