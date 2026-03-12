@extends('layouts.admin')

@section('title', 'Facilita Vida')
@section('page_title', 'Facilita Vida - Nacional')

@section('content')
<div class="space-y-6">
    <div class="grid md:grid-cols-5 gap-3">
        <a href="{{ route('admin.facilita-vida.hospitals.index') }}" class="bg-white border border-gray-100 rounded-xl p-4 text-sm font-semibold">Gestao Hospitais</a>
        <a href="{{ route('admin.facilita-vida.emergencies.index') }}" class="bg-white border border-gray-100 rounded-xl p-4 text-sm font-semibold">Emergencias</a>
        <a href="{{ route('admin.facilita-vida.audit.index') }}" class="bg-white border border-gray-100 rounded-xl p-4 text-sm font-semibold">Auditoria</a>
        <a href="{{ route('admin.facilita-vida.settings.edit') }}" class="bg-white border border-gray-100 rounded-xl p-4 text-sm font-semibold">Configuracoes</a>
    </div>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.facilita-vida.reports.provinces.csv') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold">Exportar CSV (Provincias)</a>
        <a href="{{ route('admin.facilita-vida.reports.provinces.pdf') }}" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold">Exportar PDF (Provincias)</a>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-3">
        <div class="bg-white border border-gray-100 rounded-xl p-4"><p class="text-xs text-gray-500">Hospitais cadastrados</p><p class="text-2xl font-black">{{ $indicators['total_hospitals'] }}</p></div>
        <div class="bg-white border border-gray-100 rounded-xl p-4"><p class="text-xs text-gray-500">Hospitais aprovados</p><p class="text-2xl font-black">{{ $indicators['approved_hospitals'] }}</p></div>
        <div class="bg-white border border-gray-100 rounded-xl p-4"><p class="text-xs text-gray-500">Hospitais pendentes</p><p class="text-2xl font-black">{{ $indicators['pending_hospitals'] }}</p></div>
        <div class="bg-white border border-gray-100 rounded-xl p-4"><p class="text-xs text-gray-500">Farmacias</p><p class="text-2xl font-black">{{ $indicators['total_pharmacies'] }}</p></div>
        <div class="bg-white border border-gray-100 rounded-xl p-4"><p class="text-xs text-gray-500">Doadores ativos</p><p class="text-2xl font-black">{{ $indicators['active_donors'] }}</p></div>
        <div class="bg-white border border-gray-100 rounded-xl p-4"><p class="text-xs text-gray-500">Emergencias ativas</p><p class="text-2xl font-black">{{ $indicators['active_emergencies'] }}</p></div>
        <div class="bg-white border border-gray-100 rounded-xl p-4"><p class="text-xs text-gray-500">Consultas concluidas</p><p class="text-2xl font-black">{{ $indicators['completed_appointments'] }}</p></div>
        <div class="bg-white border border-gray-100 rounded-xl p-4"><p class="text-xs text-gray-500">Teleconsultas concluidas</p><p class="text-2xl font-black">{{ $indicators['completed_teleconsultations'] }}</p></div>
        <div class="bg-white border border-gray-100 rounded-xl p-4"><p class="text-xs text-gray-500">Receitas emitidas</p><p class="text-2xl font-black">{{ $indicators['issued_prescriptions'] }}</p></div>
        <div class="bg-white border border-gray-100 rounded-xl p-4"><p class="text-xs text-gray-500">Doacoes confirmadas</p><p class="text-2xl font-black">{{ $indicators['confirmed_donations'] }}</p></div>
    </div>

    <div class="grid lg:grid-cols-2 gap-4">
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <h3 class="font-bold mb-2">Top 5 Hospitais Mais Ativos</h3>
            <div class="space-y-2">
                @foreach($topHospitals as $h)
                    <div class="text-sm border border-gray-100 rounded-lg p-2">
                        {{ $h->nome_oficial }} ({{ $h->provincia }}) -
                        {{ $h->appointments_count + $h->teleconsultations_count + $h->donation_requests_count }} atividades
                    </div>
                @endforeach
            </div>
        </div>
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <h3 class="font-bold mb-2">Top 10 Doadores</h3>
            <div class="space-y-2">
                @foreach($topDonors as $d)
                    <div class="text-sm border border-gray-100 rounded-lg p-2">
                        {{ $d->user->name ?? 'N/A' }} - {{ strtoupper($d->nivel) }} - {{ $d->total_pontos }} pontos
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-100 rounded-xl p-4">
        <h3 class="font-bold mb-2">Mapa por Provincia (estrutura)</h3>
        <div class="grid md:grid-cols-3 gap-2">
            @foreach($provinceSummary as $row)
                <div class="border border-gray-100 rounded-lg p-3 text-sm">
                    <p class="font-semibold">{{ $row['provincia'] }}</p>
                    <p>Doadores: {{ $row['doadores'] }}</p>
                    <p>Emergencias ativas: {{ $row['emergencias_ativas'] }}</p>
                    <p>Estoque medio: {{ $row['estoque_medio'] }}</p>
                    <p>Taxa resposta: {{ $row['taxa_resposta'] }}%</p>
                    <p>Tempo medio confirmacao: {{ $row['tempo_medio_confirmacao_min'] }} min</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-4">
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <h3 class="font-bold mb-2">Doadores e Emergencias por Provincia</h3>
            <div class="relative h-80" data-lazy-module="charts">
                <canvas id="provinceDonorEmergencyChart"></canvas>
            </div>
        </div>
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <h3 class="font-bold mb-2">Indicadores Provinciais</h3>
            <div class="relative h-80" data-lazy-module="charts">
                <canvas id="provinceIndicatorsChart"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('components.frontend-assets', ['core' => false, 'includeChartJs' => true])
<script>
    (function () {
        const data = @json($provinceSummary);
        const labels = data.map(item => item.provincia);
        const donors = data.map(item => Number(item.doadores || 0));
        const emergencies = data.map(item => Number(item.emergencias_ativas || 0));
        const responseRate = data.map(item => Number(item.taxa_resposta || 0));
        const stockAvg = data.map(item => Number(item.estoque_medio || 0));

        const chart1El = document.getElementById('provinceDonorEmergencyChart');
        const chart2El = document.getElementById('provinceIndicatorsChart');
        if (!chart1El || !chart2El || typeof Chart === 'undefined') return;

        new Chart(chart1El, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Doadores Ativos',
                        data: donors,
                        backgroundColor: 'rgba(16, 185, 129, 0.75)',
                        borderColor: 'rgba(16, 185, 129, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Emergencias Ativas',
                        data: emergencies,
                        backgroundColor: 'rgba(239, 68, 68, 0.75)',
                        borderColor: 'rgba(239, 68, 68, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top' } },
                scales: { y: { beginAtZero: true } }
            }
        });

        new Chart(chart2El, {
            data: {
                labels,
                datasets: [
                    {
                        type: 'line',
                        label: 'Taxa de Resposta (%)',
                        data: responseRate,
                        borderColor: 'rgba(59, 130, 246, 1)',
                        backgroundColor: 'rgba(59, 130, 246, 0.2)',
                        tension: 0.3,
                        yAxisID: 'y'
                    },
                    {
                        type: 'bar',
                        label: 'Estoque Medio',
                        data: stockAvg,
                        backgroundColor: 'rgba(245, 158, 11, 0.6)',
                        borderColor: 'rgba(245, 158, 11, 1)',
                        borderWidth: 1,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top' } },
                scales: {
                    y: { type: 'linear', position: 'left', beginAtZero: true, title: { display: true, text: 'Taxa (%)' } },
                    y1: { type: 'linear', position: 'right', beginAtZero: true, grid: { drawOnChartArea: false }, title: { display: true, text: 'Estoque' } }
                }
            }
        });
    })();
</script>
@endpush
