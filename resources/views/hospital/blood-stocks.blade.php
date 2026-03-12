@extends('layouts.hospital')

@section('title', 'Estoque de Sangue')

@section('content')
<h1 class="text-2xl font-black mb-4">Estoque de Sangue</h1>

<div class="grid md:grid-cols-2 gap-3">
    @foreach ($types as $type)
        @php $stock = $stocks->get($type); @endphp
        <form method="POST" action="{{ route('hospital.blood-stocks.upsert') }}" class="bg-white border border-slate-200 rounded-xl p-4 grid grid-cols-1 gap-2">
            @csrf
            <input type="hidden" name="blood_type" value="{{ $type }}">
            <p class="font-bold">Tipo {{ $type }}</p>
            <input type="number" min="0" name="quantidade" value="{{ $stock->quantidade ?? 0 }}" class="px-3 py-2 border rounded-lg" placeholder="Quantidade">
            <select name="status_manual" class="px-3 py-2 border rounded-lg">
                <option value="">Status automatico</option>
                <option value="normal" @selected(($stock->status ?? '') === 'normal')>Normal</option>
                <option value="baixo" @selected(($stock->status ?? '') === 'baixo')>Baixo</option>
                <option value="critico" @selected(($stock->status ?? '') === 'critico')>Critico</option>
            </select>
            <button class="px-4 py-2 bg-slate-900 text-white rounded-lg text-sm">Salvar</button>
        </form>
    @endforeach
</div>
@endsection
