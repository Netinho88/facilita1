@extends('layouts.hospital')

@section('title', 'Medicamentos')

@section('content')
<div class="space-y-5">
    <h1 class="text-2xl font-black">Medicamentos</h1>

    <form method="POST" action="{{ route('hospital.medications.store') }}" class="bg-white border border-slate-200 rounded-xl p-4 grid md:grid-cols-3 gap-3">
        @csrf
        <select name="hospital_pharmacy_id" class="px-3 py-2 border border-slate-300 rounded-lg" required>
            <option value="">Selecione a farmacia interna</option>
            @foreach($pharmacies as $pharmacy)
                <option value="{{ $pharmacy->id }}">{{ $pharmacy->nome }}</option>
            @endforeach
        </select>
        <input name="nome_medicamento" class="px-3 py-2 border border-slate-300 rounded-lg" placeholder="Nome do medicamento" required>
        <input type="number" min="0" name="quantidade_disponivel" class="px-3 py-2 border border-slate-300 rounded-lg" placeholder="Quantidade" required>
        <input type="number" min="0" step="0.01" name="preco" class="px-3 py-2 border border-slate-300 rounded-lg" placeholder="Preco (opcional)">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="hidden" name="exige_receita" value="0">
            <input type="checkbox" name="exige_receita" value="1" checked>
            Exige receita
        </label>
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="hidden" name="ativo" value="0">
            <input type="checkbox" name="ativo" value="1" checked>
            Ativo
        </label>
        <textarea name="descricao" class="md:col-span-3 px-3 py-2 border border-slate-300 rounded-lg" rows="2" placeholder="Descricao (opcional)"></textarea>
        <div class="md:col-span-3">
            <button class="px-4 py-2 rounded-lg bg-slate-900 text-white">Adicionar medicamento</button>
        </div>
    </form>

    <div class="space-y-3">
        @foreach($medications as $item)
            <div class="bg-white border border-slate-200 rounded-xl p-4">
                <form method="POST" action="{{ route('hospital.medications.update', $item) }}" class="grid md:grid-cols-3 gap-3">
                    @csrf
                    @method('PUT')
                    <input name="nome_medicamento" value="{{ $item->nome_medicamento }}" class="px-3 py-2 border border-slate-300 rounded-lg" required>
                    <input type="number" min="0" name="quantidade_disponivel" value="{{ $item->quantidade_disponivel }}" class="px-3 py-2 border border-slate-300 rounded-lg" required>
                    <input type="number" min="0" step="0.01" name="preco" value="{{ $item->preco }}" class="px-3 py-2 border border-slate-300 rounded-lg">
                    <textarea name="descricao" class="md:col-span-3 px-3 py-2 border border-slate-300 rounded-lg" rows="2">{{ $item->descricao }}</textarea>
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                        <input type="hidden" name="exige_receita" value="0">
                        <input type="checkbox" name="exige_receita" value="1" {{ $item->exige_receita ? 'checked' : '' }}>
                        Exige receita
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                        <input type="hidden" name="ativo" value="0">
                        <input type="checkbox" name="ativo" value="1" {{ $item->ativo ? 'checked' : '' }}>
                        Ativo
                    </label>
                    <p class="text-xs text-slate-500">Farmacia: {{ $item->pharmacy->nome ?? '-' }}</p>
                    <div class="md:col-span-3">
                        <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm">Salvar</button>
                    </div>
                </form>
                <div class="mt-2">
                    <form method="POST" action="{{ route('hospital.medications.toggle', $item) }}">
                        @csrf
                        <button class="px-4 py-2 rounded-lg border border-slate-300 text-sm">{{ $item->ativo ? 'Desativar' : 'Ativar' }}</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div>{{ $medications->links() }}</div>
</div>
@endsection
