@extends('layouts.admin')

@section('title', 'Hospital Detalhe')
@section('page_title', 'Facilita Vida - Hospital')

@section('content')
<div class="space-y-4">
    <div class="bg-white border border-gray-100 rounded-xl p-4">
        <h2 class="text-xl font-black">{{ $hospital->nome_oficial }}</h2>
        <p class="text-sm text-gray-600">{{ $hospital->tipo }} | {{ $hospital->provincia }} / {{ $hospital->municipio }}</p>
        <p class="text-sm text-gray-600">Licenca: {{ $hospital->licenca_path }}</p>
    </div>

    <div class="bg-white border border-gray-100 rounded-xl p-4">
        <h3 class="font-bold mb-2">Historico de Atividade</h3>
        <div class="space-y-2">
            @foreach($hospital->activityLogs as $log)
                <div class="text-sm border border-gray-100 rounded-lg p-2">
                    <strong>{{ $log->acao }}</strong> - {{ $log->descricao }} ({{ $log->created_at?->format('d/m/Y H:i') }})
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
