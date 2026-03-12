@extends('layouts.hospital')

@section('title', 'Emergencias')

@section('content')
<h1 class="text-2xl font-black mb-4">Pedidos de Emergencia</h1>

<form method="POST" action="{{ route('hospital.emergencies.store') }}" class="bg-white border border-slate-200 rounded-xl p-4 mb-5 grid md:grid-cols-2 gap-3">
    @csrf
    <select name="blood_type" class="px-3 py-2 border rounded-lg">
        @foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $group)
            <option value="{{ $group }}">{{ $group }}</option>
        @endforeach
    </select>
    <input type="number" min="1" name="quantidade" placeholder="Quantidade" class="px-3 py-2 border rounded-lg">
    <select name="urgencia" class="px-3 py-2 border rounded-lg">
        <option value="normal">Normal</option>
        <option value="urgente">Urgente</option>
        <option value="emergencia">Emergencia</option>
    </select>
    <textarea name="mensagem" rows="2" placeholder="Mensagem" class="px-3 py-2 border rounded-lg md:col-span-2"></textarea>
    <button class="px-4 py-2 bg-slate-900 text-white rounded-lg md:col-span-2">Criar Pedido</button>
</form>

<div class="space-y-3">
    @foreach ($requests as $item)
        <div class="bg-white border border-slate-200 rounded-xl p-4">
            <div class="flex items-center justify-between gap-2">
                <p class="font-bold">{{ $item->blood_type }} - {{ $item->quantidade }} bolsas</p>
                <span class="text-xs px-2 py-1 rounded {{ $item->status === 'ativo' ? 'bg-rose-100 text-rose-700' : 'bg-slate-200 text-slate-700' }}">{{ strtoupper($item->status) }}</span>
            </div>
            <p class="text-sm text-slate-600 mt-1">Urgencia: {{ strtoupper($item->urgencia) }}</p>
            <p class="text-sm text-slate-600">{{ $item->mensagem }}</p>
            @if ($item->status === 'ativo')
                <div class="mt-3 flex gap-2 flex-wrap">
                    <a href="{{ route('hospital.emergencies.match', $item) }}" class="px-3 py-1.5 border rounded-lg text-sm">Executar matching</a>
                    <form method="POST" action="{{ route('hospital.emergencies.close', $item) }}">
                        @csrf
                        <button class="px-3 py-1.5 border rounded-lg text-sm">Encerrar pedido</button>
                    </form>
                </div>
            @endif

            @if ($item->responses && $item->responses->count())
                <div class="mt-4 border-t pt-3">
                    <p class="text-sm font-bold mb-2">Interessados</p>
                    <div class="space-y-2">
                        @foreach ($item->responses as $response)
                            <div class="p-2 rounded-lg bg-slate-50 border border-slate-200">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-sm font-semibold">{{ $response->user->name ?? 'Usuario' }} - {{ $response->user->blood_type ?? '-' }} - Nivel {{ optional($response->user->userLevel)->nivel ?? 'bronze' }}</p>
                                    <span class="text-xs px-2 py-1 rounded bg-slate-200">{{ strtoupper($response->status) }}</span>
                                </div>
                                <div class="mt-2 flex gap-2">
                                    <form method="POST" action="{{ route('hospital.emergency-responses.status', $response) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="confirmado">
                                        <button class="px-2 py-1 text-xs rounded border">Confirmar resposta</button>
                                    </form>
                                    <form method="POST" action="{{ route('hospital.emergency-responses.status', $response) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="cancelado">
                                        <button class="px-2 py-1 text-xs rounded border">Cancelar</button>
                                    </form>
                                    <form method="POST" action="{{ route('hospital.emergency-responses.confirm-donation', $response) }}">
                                        @csrf
                                        <button class="px-2 py-1 text-xs rounded border border-emerald-300 text-emerald-700">Confirmar doacao</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endforeach
</div>

<div class="mt-4">{{ $requests->links() }}</div>
@endsection
