@extends('layouts.app')

@section('title', 'Facilita Vida')

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/facilita-vida.css')) !!}
    {!! file_get_contents(resource_path('css/facilita-vida-dark.css')) !!}
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-6 fv-health-scope">
    <section class="fv-hero">
        <p class="fv-kicker">Modulo Saude</p>
        <h1 class="fv-title">Facilita Vida</h1>
        <p class="fv-subtitle">
            Rede de atendimento com hospitais aprovados, consultas e suporte emergencial.
        </p>
    </section>

    <section class="grid md:grid-cols-3 gap-4">
        <a href="{{ route('facilita-vida.ranking') }}" class="fv-card-link">
            <h2 class="fv-card-title">Ranking Provincial</h2>
            <p class="fv-card-meta">Veja os doadores com maior impacto por provincia.</p>
        </a>
        <a href="{{ route('facilita-vida.my-appointments') }}" class="fv-card-link">
            <h2 class="fv-card-title">Minhas Consultas</h2>
            <p class="fv-card-meta">Acompanhe consultas presenciais e teleconsultas.</p>
        </a>
        @if($canAccessTriage)
            <a href="{{ route('facilita-vida.triage.create') }}" class="fv-card-link">
                <h2 class="fv-card-title">Triagem Inteligente</h2>
                <p class="fv-card-meta">Sistema de apoio a decisao clinica com orientacao de risco.</p>
            </a>
        @else
            <article class="fv-card-link opacity-80 cursor-not-allowed" title="Disponivel apenas para perfis de paciente/usuario">
                <h2 class="fv-card-title">Triagem Inteligente</h2>
                <p class="fv-card-meta">Disponivel apenas para perfis de paciente/usuario.</p>
            </article>
        @endif
    </section>

    <section class="fv-panel">
        <div class="flex items-center justify-between gap-3 flex-wrap">
            <div>
                <h2 class="fv-title-sm">Hospitais e Clinicas</h2>
                <p class="fv-subtitle">Instituicoes aprovadas na rede Facilita Vida.</p>
            </div>
        </div>

        <form class="fv-filter-grid mt-4">
            <select name="provincia" class="fv-input">
                <option value="">Todas provincias</option>
                @foreach($provinces as $province)
                    <option value="{{ $province }}" @selected(($filters['provincia'] ?? '') === $province)>{{ $province }}</option>
                @endforeach
            </select>
            <select name="tipo" class="fv-input">
                <option value="">Publico e Privado</option>
                <option value="publico" @selected(($filters['tipo'] ?? '') === 'publico')>Publico</option>
                <option value="privado" @selected(($filters['tipo'] ?? '') === 'privado')>Privado</option>
            </select>
            <label class="fv-check">
                <input type="checkbox" name="banco_sangue" value="1" {{ !empty($filters['banco_sangue']) ? 'checked' : '' }}>
                Tem banco de sangue
            </label>
            <label class="fv-check">
                <input type="checkbox" name="atendimento_24h" value="1" {{ !empty($filters['atendimento_24h']) ? 'checked' : '' }}>
                Atendimento 24h
            </label>
            <button class="fv-btn-primary" type="submit">Aplicar filtros</button>
        </form>

        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4 mt-5">
            @forelse($hospitals as $hospital)
                @php
                    $stock = $networkService->stockStatusForHospital($hospital);
                    $specialties = $networkService->specialtiesSummary($hospital, 3);
                @endphp
                <article class="fv-card">
                    <div class="flex items-center gap-3">
                        <div class="fv-icon-wrap">
                            <i data-lucide="hospital" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="fv-card-title">{{ $hospital->nome_oficial }}</h3>
                            <p class="fv-card-meta">{{ ucfirst(str_replace('_', ' ', $hospital->tipo)) }}</p>
                        </div>
                    </div>
                    <p class="fv-card-section mt-3">{{ $hospital->provincia }} • {{ $hospital->municipio }}</p>
                    <p class="fv-card-section">Atendimento 24h: {{ $hospital->atendimento_24h ? 'Sim' : 'Nao' }}</p>
                    <p class="fv-card-section">
                        Especialidades:
                        {{ count($specialties) ? implode(', ', $specialties) : 'Sem registro' }}
                    </p>
                    <span class="fv-badge {{ $stock === 'normal' ? 'is-normal' : ($stock === 'baixo' ? 'is-low' : ($stock === 'critico' ? 'is-critical' : 'is-neutral')) }}">
                        Sangue: {{ $stock === 'normal' ? 'Normal' : ($stock === 'baixo' ? 'Baixo' : ($stock === 'critico' ? 'Critico' : 'Sem dados')) }}
                    </span>
                    <div class="mt-4">
                        <a class="fv-btn-secondary" href="{{ route('hospital.public', $hospital->id) }}">Ver Hospital</a>
                    </div>
                </article>
            @empty
                <article class="fv-card md:col-span-2 xl:col-span-3">
                    <p class="fv-card-meta">Nenhum hospital encontrado com os filtros atuais.</p>
                </article>
            @endforelse
        </div>

        <div class="mt-4">{{ $hospitals->links() }}</div>
    </section>
</div>
@endsection
