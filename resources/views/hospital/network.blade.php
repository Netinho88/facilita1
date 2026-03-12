@extends('layouts.hospital')

@section('title', 'Rede de Hospitais')

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/facilita-vida.css')) !!}
    {!! file_get_contents(resource_path('css/facilita-vida-dark.css')) !!}
</style>
@endpush

@section('content')
<div class="fv-health-scope fv-network-page space-y-5">
    <section class="fv-panel">
        <p class="fv-kicker">Conexao Institucional</p>
        <h1 class="fv-title">Rede de Hospitais</h1>
        <p class="fv-subtitle">Hospitais aprovados com informacoes institucionais compartilhadas.</p>
    </section>

    <form class="fv-panel fv-filter-grid">
        <select name="provincia" class="fv-input">
            <option value="">Todas provincias</option>
            @foreach($provinces as $province)
                <option value="{{ $province }}" @selected(($filters['provincia'] ?? '') === $province)>{{ $province }}</option>
            @endforeach
        </select>
        <select name="tipo" class="fv-input">
            <option value="">Todos os tipos</option>
            <option value="publico" @selected(($filters['tipo'] ?? '') === 'publico')>Publico</option>
            <option value="privado" @selected(($filters['tipo'] ?? '') === 'privado')>Privado</option>
            <option value="clinica" @selected(($filters['tipo'] ?? '') === 'clinica')>Clinica</option>
            <option value="banco_sangue" @selected(($filters['tipo'] ?? '') === 'banco_sangue')>Banco de Sangue</option>
        </select>
        <input name="especialidade" value="{{ $filters['especialidade'] ?? '' }}" class="fv-input" placeholder="Especialidade">
        <label class="fv-check">
            <input type="checkbox" name="critico" value="1" {{ !empty($filters['critico']) ? 'checked' : '' }}>
            Somente com sangue critico
        </label>
        <button class="fv-btn-primary" type="submit">Filtrar</button>
    </form>

    <section class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse($hospitals as $item)
            @php
                $stock = $networkService->stockStatusForHospital($item);
                $specialties = $networkService->specialtiesSummary($item, 3);
            @endphp
            <article class="fv-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="fv-card-title">{{ $item->nome_oficial }}</h2>
                        <p class="fv-card-meta">{{ ucfirst(str_replace('_', ' ', $item->tipo)) }} • {{ $item->provincia }} / {{ $item->municipio }}</p>
                    </div>
                    <span class="fv-badge {{ $stock === 'normal' ? 'is-normal' : ($stock === 'baixo' ? 'is-low' : ($stock === 'critico' ? 'is-critical' : 'is-neutral')) }}">
                        {{ $stock === 'normal' ? 'Normal' : ($stock === 'baixo' ? 'Baixo' : ($stock === 'critico' ? 'Critico' : 'Sem dados')) }}
                    </span>
                </div>

                <p class="fv-card-section">Especialidades:
                    @if(count($specialties))
                        {{ implode(', ', $specialties) }}
                    @else
                        Sem registro
                    @endif
                </p>
                <p class="fv-card-section">Emergencia ativa: {{ $item->donationRequests->count() > 0 ? 'Sim' : 'Nao' }}</p>

                <div class="mt-4">
                    <a class="fv-btn-secondary" href="{{ route('hospital.public', $item->id) }}" target="_blank">Ver Perfil</a>
                </div>
            </article>
        @empty
            <article class="fv-panel md:col-span-2 xl:col-span-3">
                <p class="fv-subtitle">Nenhum hospital encontrado com os filtros aplicados.</p>
            </article>
        @endforelse
    </section>

    <div>{{ $hospitals->links() }}</div>
</div>
@endsection

