@extends('layouts.admin')

@section('title', 'Emergencias FV')
@section('page_title', 'Facilita Vida - Emergencias')

@section('content')
<div class="grid lg:grid-cols-3 gap-4">
    <div class="lg:col-span-2 space-y-3">
        @foreach($emergencies as $em)
            <div class="bg-white border border-gray-100 rounded-xl p-4">
                <p class="font-bold">{{ $em->hospital->nome_oficial ?? 'Hospital' }} - {{ $em->blood_type }} - {{ strtoupper($em->urgencia) }}</p>
                <p class="text-xs text-gray-500">{{ $em->hospital->provincia ?? '-' }} | Status: {{ strtoupper($em->status) }}</p>
                <p class="text-sm text-gray-700 mt-1">{{ $em->mensagem }}</p>
                <p class="text-xs text-gray-500 mt-2">Doadores notificados/respostas: {{ $em->responses->count() }}</p>
                <form method="POST" action="{{ route('admin.facilita-vida.emergencies.close', $em) }}" class="mt-2 flex gap-2">
                    @csrf
                    <input name="confirm_text" class="px-2 py-1 border rounded text-xs" placeholder="Digite CONFIRMAR" required>
                    <button class="px-3 py-1 rounded bg-red-600 text-white text-xs">Encerrar Manualmente</button>
                </form>
            </div>
        @endforeach
        <div class="mt-4">{{ $emergencies->links() }}</div>
    </div>
    <div class="bg-white border border-gray-100 rounded-xl p-4">
        <h3 class="font-bold mb-2">Escassez por Provincia</h3>
        <div class="space-y-2">
            @foreach($activeByProvince as $row)
                <div class="text-sm border border-gray-100 rounded p-2">{{ $row->provincia }}: {{ $row->total }} emergencias ativas</div>
            @endforeach
        </div>
    </div>
</div>
@endsection
