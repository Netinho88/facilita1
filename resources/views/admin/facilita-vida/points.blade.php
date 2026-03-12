@extends('layouts.admin')

@section('title', 'Pontos FV')
@section('page_title', 'Facilita Vida - Pontos Solidarios')

@section('content')
<div class="grid lg:grid-cols-2 gap-4">
    <div class="space-y-3">
        @foreach($users as $u)
            <div class="bg-white border border-gray-100 rounded-xl p-3">
                <p class="font-bold">{{ $u->name }}</p>
                <p class="text-xs text-gray-500">{{ strtoupper(optional($u->userLevel)->nivel ?? 'bronze') }} | {{ optional($u->userLevel)->total_pontos ?? 0 }} pontos</p>
                <form method="POST" action="{{ route('admin.facilita-vida.points.adjust', $u) }}" class="mt-2 grid md:grid-cols-4 gap-2">
                    @csrf
                    <select name="acao" class="px-2 py-1 border rounded text-xs">
                        <option value="ajuste">Ajuste</option>
                        <option value="penalidade">Penalidade</option>
                        <option value="promocao">Promocao</option>
                        <option value="reset">Reset</option>
                    </select>
                    <input type="number" name="delta_pontos" value="0" class="px-2 py-1 border rounded text-xs">
                    <input type="text" name="motivo" class="px-2 py-1 border rounded text-xs" placeholder="Motivo">
                    <div class="flex gap-1">
                        <input type="text" name="confirm_text" class="px-2 py-1 border rounded text-xs" placeholder="CONFIRMAR" required>
                        <button class="px-2 py-1 bg-slate-900 text-white rounded text-xs">Aplicar</button>
                    </div>
                </form>
            </div>
        @endforeach
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
    <div class="bg-white border border-gray-100 rounded-xl p-4">
        <h3 class="font-bold mb-2">Log de Ajustes</h3>
        <div class="space-y-2">
            @foreach($logs as $log)
                <div class="text-sm border border-gray-100 rounded p-2">
                    {{ $log->created_at?->format('d/m/Y H:i') }} - {{ $log->admin->name ?? 'Admin' }}: {{ $log->acao }} em {{ $log->user->name ?? 'Usuario' }} ({{ $log->delta_pontos }})
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
