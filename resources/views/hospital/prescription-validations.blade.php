@extends('layouts.hospital')

@section('title', 'Historico de Validacoes')

@section('content')
<div class="space-y-5">
    <h1 class="text-2xl font-black">Historico de Validacoes</h1>

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left">Codigo</th>
                        <th class="px-4 py-3 text-left">Farmacia</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Validado por</th>
                        <th class="px-4 py-3 text-left">Data</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($validations as $item)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $item->prescription->codigo_unico ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $item->pharmacy->nome ?? '-' }}</td>
                            <td class="px-4 py-2 uppercase">{{ $item->status }}</td>
                            <td class="px-4 py-2">{{ $item->validatedBy->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $item->data_validacao?->format('d/m/Y H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Sem validacoes registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $validations->links() }}</div>
</div>
@endsection

