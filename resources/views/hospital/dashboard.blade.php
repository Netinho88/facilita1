@extends('layouts.hospital')

@section('title', 'Visao Geral')

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/facilita-vida.css')) !!}
    {!! file_get_contents(resource_path('css/facilita-vida-dark.css')) !!}
</style>
@endpush

@section('content')
<div class="fv-health-scope space-y-5">
    <section class="fv-panel">
        <p class="fv-kicker">Painel Hospitalar</p>
        <h1 class="fv-title">Visao Geral do Hospital</h1>
        <p class="fv-subtitle">{{ $hospital->nome_oficial }} • {{ $hospital->provincia }} / {{ $hospital->municipio }}</p>
    </section>

    <section class="grid md:grid-cols-2 xl:grid-cols-4 gap-4">
        <article class="fv-card">
            <p class="fv-card-meta">Especialistas</p>
            <p class="text-3xl font-black mt-1 text-[#0a4d8c]">{{ $hospital->specialists_count }}</p>
        </article>
        <article class="fv-card">
            <p class="fv-card-meta">Emergencias Ativas</p>
            <p class="text-3xl font-black mt-1 text-[#0f9d58]">{{ $activeEmergencies }}</p>
        </article>
        <article class="fv-card">
            <p class="fv-card-meta">Estoques Criticos</p>
            <p class="text-3xl font-black mt-1 text-[#c24c4c]">{{ $criticalStocks }}</p>
        </article>
        <article class="fv-card">
            <p class="fv-card-meta">Consultas Futuras</p>
            <p class="text-3xl font-black mt-1 text-[#0a4d8c]">{{ $upcomingAppointments }}</p>
        </article>
    </section>

    <section class="grid xl:grid-cols-2 gap-4">
        <article class="fv-card">
            <h2 class="fv-title-sm">Indicadores Rapidos</h2>
            <p class="fv-subtitle mt-1">Estrutura base de graficos do hospital.</p>
            <div class="mt-4 h-64" data-lazy-module="charts">
                <canvas id="hospitalOverviewChart"></canvas>
            </div>
        </article>
        <article class="fv-card">
            <h2 class="fv-title-sm">Status Operacional</h2>
            <div class="mt-4 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="fv-card-meta">Especialistas ativos</span>
                    <span class="fv-badge is-normal">{{ $hospital->specialists_count }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="fv-card-meta">Pedidos de emergencia</span>
                    <span class="fv-badge {{ $activeEmergencies > 0 ? 'is-low' : 'is-normal' }}">{{ $activeEmergencies }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="fv-card-meta">Sangue critico</span>
                    <span class="fv-badge {{ $criticalStocks > 0 ? 'is-critical' : 'is-normal' }}">{{ $criticalStocks }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="fv-card-meta">Consultas proximas</span>
                    <span class="fv-badge is-neutral">{{ $upcomingAppointments }}</span>
                </div>
            </div>
        </article>
    </section>
</div>
@endsection

@push('scripts')
@include('components.frontend-assets', ['core' => false, 'includeChartJs' => true])
<script>
    (function () {
        const canvas = document.getElementById('hospitalOverviewChart');
        if (!canvas || typeof Chart === 'undefined') return;

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: ['Especialistas', 'Emergencias', 'Sangue Critico', 'Consultas Futuras'],
                datasets: [{
                    label: 'Quantidade',
                    data: [
                        {{ (int) $hospital->specialists_count }},
                        {{ (int) $activeEmergencies }},
                        {{ (int) $criticalStocks }},
                        {{ (int) $upcomingAppointments }}
                    ],
                    backgroundColor: ['#0a4d8c', '#0f9d58', '#e08a00', '#5a89b7'],
                    borderRadius: 10
                }]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    })();
</script>
@endpush
