@extends('layouts.admin')

@section('title', 'Auditoria FV')
@section('page_title', 'Facilita Vida - Auditoria')

@section('content')
<form method="GET" class="bg-white border border-gray-100 rounded-xl p-4 grid md:grid-cols-4 gap-2 mb-4">
    <input type="date" name="data_inicio" value="{{ request('data_inicio') }}" class="px-3 py-2 border rounded-lg">
    <input type="date" name="data_fim" value="{{ request('data_fim') }}" class="px-3 py-2 border rounded-lg">
    <select name="hospital_id" class="px-3 py-2 border rounded-lg">
        <option value="">Todos hospitais</option>
        @foreach($hospitals as $h)
            <option value="{{ $h->id }}" {{ (string)request('hospital_id') === (string)$h->id ? 'selected' : '' }}>{{ $h->nome_oficial }}</option>
        @endforeach
    </select>
    <input type="text" name="tipo_acao" value="{{ request('tipo_acao') }}" class="px-3 py-2 border rounded-lg" placeholder="Tipo de acao">
    <button class="md:col-span-4 px-4 py-2 bg-slate-900 text-white rounded-lg">Filtrar</button>
</form>

<div class="space-y-2">
    @foreach($logs as $log)
        <div class="bg-white border border-gray-100 rounded-xl p-3 text-sm">
            <p><strong>{{ $log->created_at?->format('d/m/Y H:i') }}</strong> | {{ $log->modulo }} / {{ $log->acao }}</p>
            <p>Admin: {{ $log->admin->name ?? 'N/A' }}</p>
            <p>{{ $log->descricao }}</p>
        </div>
    @endforeach
</div>

<div class="mt-4">{{ $logs->links() }}</div>

<div class="mt-6 bg-white border border-gray-100 rounded-xl p-4">
    <h3 class="font-bold mb-2">Logs Operacionais Nacionais</h3>
    <div class="space-y-2">
        @foreach($hospitalLogs as $log)
            <div class="text-sm border border-gray-100 rounded p-2">
                <p><strong>{{ $log->created_at?->format('d/m/Y H:i') }}</strong> | {{ $log->hospital->nome_oficial ?? 'Hospital' }} | {{ $log->acao }}</p>
                <p>{{ $log->descricao }}</p>
                @if($log->relatedUser)<p class="text-xs text-gray-500">Usuario relacionado: {{ $log->relatedUser->name }}</p>@endif
            </div>
        @endforeach
    </div>
</div>
@endsection
