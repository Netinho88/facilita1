@extends('layouts.hospital')

@section('title', 'Teleconsultas')

@section('content')
<h1 class="text-2xl font-black mb-4">Teleconsultas</h1>

<form method="POST" action="{{ route('hospital.teleconsultations.store') }}" class="bg-white border border-slate-200 rounded-2xl p-4 mb-5 grid md:grid-cols-3 gap-3">
    @csrf
    <select name="appointment_id" class="px-3 py-2 border rounded-lg md:col-span-2" required>
        <option value="">Selecione um agendamento de teleconsulta</option>
        @foreach($teleconsultationAppointments as $appointment)
            <option value="{{ $appointment->id }}">
                #{{ $appointment->id }} | {{ $appointment->data?->format('d/m/Y') }} {{ substr((string) $appointment->hora, 0, 5) }}
                | {{ $appointment->user->name ?? 'Paciente' }}
                | {{ $appointment->specialist->nome ?? 'Sem especialista' }}
                | {{ strtoupper((string) $appointment->status) }}
            </option>
        @endforeach
    </select>
    <input type="url" name="link_sessao" placeholder="Link externo (opcional)" class="px-3 py-2 border rounded-lg md:col-span-2">
    <button class="px-4 py-2 bg-cyan-700 text-white rounded-lg hover:bg-cyan-800 transition-colors">Criar/Vincular Teleconsulta</button>
</form>
@if($teleconsultationAppointments->isEmpty())
    <p class="mb-5 text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-4 py-3">
        Nenhum agendamento de teleconsulta elegivel encontrado para este hospital.
    </p>
@endif

<div class="space-y-4">
    @foreach ($teleconsultations as $item)
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="font-bold">{{ $item->user->name ?? 'Usuario' }}</p>
                    <p class="text-sm text-slate-600">Agendamento #{{ $item->appointment_id }} | {{ $item->data?->format('d/m/Y') }} {{ $item->hora }} | {{ $item->specialist->nome ?? 'Sem especialista' }}</p>
                    @if($item->video_session_url || $item->link_sessao)
                        <a href="{{ route('hospital.teleconsultations.show', ['teleconsultation' => $item->id, 'token' => $item->room_token]) }}" class="text-sm text-cyan-700 font-semibold hover:underline">Abrir sala protegida</a>
                    @endif
                </div>
                <span class="text-xs px-2 py-1 rounded bg-slate-200 text-slate-700">{{ strtoupper((string) $item->workflow_status) }}</span>
            </div>
            <div class="mt-2 grid md:grid-cols-4 gap-2 text-xs text-slate-600">
                <p>Pagamento: <strong>{{ strtoupper((string) $item->payment_status) }}</strong></p>
                <p>Valor: <strong>AOA {{ number_format((float) $item->payment_amount, 2, ',', '.') }}</strong></p>
                <p>Provider: <strong>{{ $item->video_provider ?: '-' }}</strong></p>
                <p>Expira sala: <strong>{{ $item->room_expires_at?->format('d/m/Y H:i') ?: '-' }}</strong></p>
            </div>
            <div class="mt-1 grid md:grid-cols-2 gap-2 text-xs text-slate-500">
                <p>Logs de acesso: {{ (int) $item->access_logs_count }}</p>
                <p>Mensagens internas: {{ (int) $item->messages_count }}</p>
            </div>

            <form method="POST" action="{{ route('hospital.teleconsultations.update', $item) }}" class="mt-3 grid md:grid-cols-3 gap-2">
                @csrf
                @method('PUT')
                <select name="workflow_status" class="px-3 py-2 border rounded-lg text-sm">
                    <option value="agendada" @selected($item->workflow_status === 'agendada')>Agendada</option>
                    <option value="confirmada" @selected($item->workflow_status === 'confirmada')>Confirmada</option>
                    <option value="em_andamento" @selected($item->workflow_status === 'em_andamento')>Em andamento</option>
                    <option value="concluida" @selected($item->workflow_status === 'concluida')>Concluida</option>
                    <option value="cancelada" @selected($item->workflow_status === 'cancelada')>Cancelada</option>
                </select>
                <input type="url" name="link_sessao" value="{{ $item->video_session_url ?: $item->link_sessao }}" class="px-3 py-2 border rounded-lg text-sm" placeholder="https://...">
                <button class="px-3 py-2 bg-slate-900 text-white rounded-lg text-sm">Atualizar</button>
            </form>
            <div class="mt-2 flex flex-wrap gap-2">
                <form method="POST" action="{{ route('hospital.teleconsultations.start', $item) }}">@csrf<button class="px-3 py-2 bg-emerald-600 text-white rounded-lg text-xs">Iniciar</button></form>
                <form method="POST" action="{{ route('hospital.teleconsultations.end', $item) }}">@csrf<button class="px-3 py-2 bg-amber-600 text-white rounded-lg text-xs">Encerrar</button></form>
                <a href="{{ route('hospital.teleconsultations.show', ['teleconsultation' => $item->id, 'token' => $item->room_token]) }}" class="px-3 py-2 bg-cyan-100 text-cyan-800 rounded-lg text-xs font-semibold">Sala e Chat</a>
                @if($item->prescription_hash)
                    <a href="{{ route('hospital.teleconsultations.prescription.download', ['teleconsultation' => $item->id, 'token' => $item->room_token]) }}" class="px-3 py-2 bg-slate-100 text-slate-800 rounded-lg text-xs font-semibold">Download receita</a>
                @endif
            </div>
        </div>
    @endforeach
</div>

<div class="mt-4">{{ $teleconsultations->links() }}</div>
@endsection
