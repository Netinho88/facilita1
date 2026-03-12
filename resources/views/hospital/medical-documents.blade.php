@extends('layouts.app')

@section('title', 'Documentos Medicos')

@section('content')
<h1 class="text-2xl font-black mb-4">Documentos da Consulta #{{ $appointment->id }}</h1>

<form method="POST" action="{{ route('appointments.documents.store', $appointment) }}" enctype="multipart/form-data" class="bg-white border border-slate-200 rounded-xl p-4 mb-4 grid md:grid-cols-3 gap-2">
    @csrf
    <select name="tipo" class="px-3 py-2 border rounded-lg">
        <option value="exame">Exame</option>
        <option value="receita">Receita</option>
        <option value="laudo">Laudo</option>
    </select>
    <input type="file" name="arquivo" required class="px-3 py-2 border rounded-lg">
    <button class="px-3 py-2 bg-slate-900 text-white rounded-lg">Enviar</button>
</form>

<div class="space-y-2">
    @forelse ($documents as $doc)
        <div class="bg-white border border-slate-200 rounded-lg p-3 flex items-center justify-between">
            <div>
                <p class="font-semibold">{{ strtoupper($doc->tipo) }}</p>
                <p class="text-xs text-slate-500">Enviado por: {{ $doc->enviado_por }} em {{ $doc->created_at?->format('d/m/Y H:i') }}</p>
            </div>
            <a href="{{ route('medical-documents.download', $doc) }}" class="text-sm text-blue-600">Baixar</a>
        </div>
    @empty
        <p class="text-slate-600">Nenhum documento anexado.</p>
    @endforelse
</div>
@endsection
