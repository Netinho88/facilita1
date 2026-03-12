@extends('layouts.admin')

@section('title', 'Auditoria Geral')
@section('page_title', 'Auditoria Geral')

@section('content')
<div class="space-y-4">
    @if (session('status'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" class="bg-white border border-gray-100 rounded-xl p-4 grid md:grid-cols-5 gap-2">
        <input type="date" name="data_inicio" value="{{ request('data_inicio') }}" class="px-3 py-2 border rounded-lg">
        <input type="date" name="data_fim" value="{{ request('data_fim') }}" class="px-3 py-2 border rounded-lg">
        <input type="text" name="modulo" value="{{ request('modulo') }}" class="px-3 py-2 border rounded-lg" placeholder="Modulo">
        <input type="text" name="acao" value="{{ request('acao') }}" class="px-3 py-2 border rounded-lg" placeholder="Acao">
        <select name="nivel_risco" class="px-3 py-2 border rounded-lg">
            <option value="">Todos riscos</option>
            @foreach(['baixo', 'medio', 'alto', 'critico'] as $risk)
                <option value="{{ $risk }}" {{ request('nivel_risco') === $risk ? 'selected' : '' }}>{{ ucfirst($risk) }}</option>
            @endforeach
        </select>
        <div class="md:col-span-5 flex items-center gap-2">
            <button class="px-4 py-2 bg-slate-900 text-white rounded-lg">Filtrar</button>
            <a href="{{ route('admin.audit.export', request()->query()) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg">Exportar (Download)</a>
        </div>
    </form>

    <div class="space-y-2">
        @forelse($logs as $log)
            <div class="bg-white border border-gray-100 rounded-xl p-3 text-sm">
                <p><strong>{{ $log->created_at?->format('d/m/Y H:i:s') }}</strong> | {{ $log->modulo }} / {{ $log->acao }}</p>
                <p>Usuario: {{ $log->usuario_id ?? 'N/A' }} | Perfil: {{ $log->perfil_usuario ?? 'N/A' }} | Risco: {{ strtoupper($log->nivel_risco) }}</p>
                <p>Entidade: {{ $log->entidade_tipo ?? 'N/A' }} #{{ $log->entidade_id ?? 'N/A' }}</p>
                <p>IP: {{ $log->ip ?? 'N/A' }}</p>
            </div>
        @empty
            <div class="bg-white border border-gray-100 rounded-xl p-3 text-sm text-gray-500">
                Nenhum log encontrado com os filtros atuais.
            </div>
        @endforelse
    </div>

    <div>{{ $logs->links() }}</div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const lockUrl = @json(route('admin.audit.lock'));
        const csrf = @json(csrf_token());
        let sent = false;

        const lockAudit = () => {
            if (sent) return;
            sent = true;
            const formData = new FormData();
            formData.append('_token', csrf);
            navigator.sendBeacon(lockUrl, formData);
        };

        window.addEventListener('pagehide', lockAudit);
    })();
</script>
@endpush
