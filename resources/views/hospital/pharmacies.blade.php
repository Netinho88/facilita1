@extends('layouts.hospital')

@section('title', 'Farmacias Internas')

@section('content')
<div class="space-y-5">
    <h1 class="text-2xl font-black">Farmacias Internas</h1>

    <form method="POST" action="{{ route('hospital.pharmacies.store') }}" class="bg-white border border-slate-200 rounded-xl p-4 grid md:grid-cols-4 gap-3">
        @csrf
        <input name="nome" class="px-3 py-2 border border-slate-300 rounded-lg" placeholder="Nome da farmacia" required>
        <input name="responsavel_nome" class="px-3 py-2 border border-slate-300 rounded-lg" placeholder="Responsavel" required>
        <input name="telefone" class="px-3 py-2 border border-slate-300 rounded-lg" placeholder="Telefone" required>
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="hidden" name="ativo" value="0">
            <input type="checkbox" name="ativo" value="1" checked>
            Ativa
        </label>
        <div class="md:col-span-4">
            <button class="px-4 py-2 rounded-lg bg-slate-900 text-white">Adicionar farmacia</button>
        </div>
    </form>

    <div class="space-y-3">
        @foreach($pharmacies as $item)
            <div class="bg-white border border-slate-200 rounded-xl p-4">
                <form method="POST" action="{{ route('hospital.pharmacies.update', $item) }}" class="grid md:grid-cols-4 gap-3">
                    @csrf
                    @method('PUT')
                    <input name="nome" value="{{ $item->nome }}" class="px-3 py-2 border border-slate-300 rounded-lg" required>
                    <input name="responsavel_nome" value="{{ $item->responsavel_nome }}" class="px-3 py-2 border border-slate-300 rounded-lg" required>
                    <input name="telefone" value="{{ $item->telefone }}" class="px-3 py-2 border border-slate-300 rounded-lg" required>
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                        <input type="hidden" name="ativo" value="0">
                        <input type="checkbox" name="ativo" value="1" {{ $item->ativo ? 'checked' : '' }}>
                        Ativa
                    </label>
                    <div class="md:col-span-4">
                        <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm">Salvar</button>
                    </div>
                </form>
                <div class="mt-2">
                    <form method="POST" action="{{ route('hospital.pharmacies.toggle', $item) }}">
                        @csrf
                        <button class="px-4 py-2 rounded-lg border border-slate-300 text-sm">{{ $item->ativo ? 'Desativar' : 'Ativar' }}</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div>{{ $pharmacies->links() }}</div>
</div>
@endsection
