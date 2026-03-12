<div class="max-w-6xl mx-auto space-y-6 fv-health-scope" x-data="{ tab: 'especialistas' }">
    <section id="hospital-overview" class="fv-panel overflow-hidden">
        <div class="h-48 rounded-2xl bg-slate-200" @if($hospital->foto_capa) style="background-image:url('{{ asset('storage/'.$hospital->foto_capa) }}'); background-size:cover; background-position:center;" @endif></div>
        <div class="-mt-10 px-5 pb-5">
            <div class="flex flex-col md:flex-row md:items-end gap-4">
                <div class="w-20 h-20 rounded-full border-4 border-white bg-white shadow-lg overflow-hidden flex items-center justify-center">
                    @if ($hospital->logotipo)
                        <img src="{{ asset('storage/'.$hospital->logotipo) }}" class="w-full h-full object-cover" alt="Logo">
                    @else
                        <i data-lucide="hospital" class="w-9 h-9 text-[#0a4d8c]"></i>
                    @endif
                </div>
                <div class="flex-1">
                    <h1 class="fv-title-sm">{{ $hospital->nome_oficial }}</h1>
                    <p class="fv-card-meta">{{ ucfirst(str_replace('_', ' ', $hospital->tipo)) }} &middot; {{ $hospital->provincia }}, {{ $hospital->municipio }}</p>
                </div>
                @php
                    $publicStock = 'indefinido';
                    if (($stockLevels->critico ?? 0) > 0) { $publicStock = 'critico'; }
                    elseif (($stockLevels->baixo ?? 0) > 0) { $publicStock = 'baixo'; }
                    elseif (($stockLevels->normal ?? 0) > 0) { $publicStock = 'normal'; }
                @endphp
                <span class="fv-badge {{ $publicStock === 'normal' ? 'is-normal' : ($publicStock === 'baixo' ? 'is-low' : ($publicStock === 'critico' ? 'is-critical' : 'is-neutral')) }}">
                    Sangue: {{ $publicStock === 'normal' ? 'Normal' : ($publicStock === 'baixo' ? 'Baixo' : ($publicStock === 'critico' ? 'Critico' : 'Sem dados')) }}
                </span>
            </div>

            <div class="grid md:grid-cols-4 gap-3 mt-4">
                <div class="fv-card">
                    <p class="fv-card-meta">Horario</p>
                    <p class="fv-card-section">{{ $hospital->horario_funcionamento ?: 'Nao informado' }}</p>
                </div>
                <div class="fv-card">
                    <p class="fv-card-meta">Atendimento 24h</p>
                    <p class="fv-card-section">{{ $hospital->atendimento_24h ? 'Sim' : 'Nao' }}</p>
                </div>
                <div class="fv-card">
                    <p class="fv-card-meta">Aceita seguro</p>
                    <p class="fv-card-section">{{ $hospital->aceita_seguro ? 'Sim' : 'Nao' }}</p>
                </div>
                <div class="fv-card">
                    <p class="fv-card-meta">Teleconsulta</p>
                    <p class="fv-card-section">
                        {{ $hospital->teleconsulta_ativa ? 'Ativa' : 'Inativa' }}
                        @if($hospital->teleconsulta_ativa && in_array((string) $hospital->tipo, ['privado', 'clinica'], true))
                            &middot; AOA {{ number_format((float) $hospital->teleconsulta_preco, 2, ',', '.') }}
                        @endif
                    </p>
                </div>
                <div class="fv-card">
                    <p class="fv-card-meta">Emergencia ativa</p>
                    <p class="fv-card-section">{{ $activeRequests->count() > 0 ? 'Sim' : 'Nao' }}</p>
                </div>
            </div>

            <p class="fv-card-section mt-4">{{ $hospital->descricao_institucional ?: 'Sem descricao institucional.' }}</p>
        </div>
    </section>

    <section class="fv-panel" id="hospital-servicos">
        <div class="flex flex-wrap gap-2">
            <button type="button" class="fv-btn-secondary" :class="{ 'fv-btn-primary': tab==='especialistas' }" @click="tab='especialistas'">Especialistas</button>
            <button type="button" class="fv-btn-secondary" :class="{ 'fv-btn-primary': tab==='sangue' }" @click="tab='sangue'">Banco de Sangue</button>
            <button type="button" class="fv-btn-secondary" :class="{ 'fv-btn-primary': tab==='agendamentos' }" @click="tab='agendamentos'">Agendamentos</button>
            <button type="button" class="fv-btn-secondary" :class="{ 'fv-btn-primary': tab==='avaliacoes' }" @click="tab='avaliacoes'">Avaliacoes</button>
        </div>

        <div id="hospital-specialists" class="mt-5" x-show="tab==='especialistas'">
            <div class="grid md:grid-cols-2 gap-3">
                @forelse ($specialists as $specialist)
                    <article class="fv-card">
                        <p class="fv-card-title">{{ $specialist->nome }}</p>
                        <p class="fv-card-meta">{{ $specialist->especialidade }}</p>
                        <p class="fv-card-section mt-1">Disponibilidade: {{ implode(', ', $specialist->dias_disponiveis ?? []) ?: '-' }}</p>
                        <p class="fv-card-section">{{ $specialist->horario_inicio }} - {{ $specialist->horario_fim }}</p>
                    </article>
                @empty
                    <p class="fv-card-meta">Sem especialistas ativos.</p>
                @endforelse
            </div>
        </div>

        <div id="hospital-blood" class="mt-5" x-show="tab==='sangue'" x-cloak>
            <div class="space-y-2">
                @foreach ($bloodStocks as $stock)
                    <div class="fv-card flex items-center justify-between">
                        <span class="font-semibold">{{ $stock->blood_type }}</span>
                        <span class="fv-badge {{ $stock->status === 'normal' ? 'is-normal' : ($stock->status === 'baixo' ? 'is-low' : 'is-critical') }}">
                            {{ $stock->status === 'normal' ? 'Normal' : ($stock->status === 'baixo' ? 'Baixo' : 'Critico') }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <div id="hospital-agendamentos" class="mt-5" x-show="tab==='agendamentos'" x-cloak>
            @auth
                <a href="{{ route('hospital.appointments.create', $hospital->id) }}" class="fv-btn-primary">Agendar consulta</a>
            @else
                <p class="fv-card-meta">Faca login para solicitar agendamento.</p>
            @endauth
        </div>

        <div id="hospital-avaliacoes" class="mt-5" x-show="tab==='avaliacoes'" x-cloak>
            <p class="fv-card-meta">Estrutura preparada para avaliacoes futuras.</p>
        </div>
    </section>

    <section class="fv-panel" id="hospital-location">
        <h2 class="fv-title-sm mb-3">Localizacao</h2>
        <div id="hospital-map" class="h-72 rounded-xl border border-[#dce8f5]" data-lazy-module="maps"></div>
    </section>

    @if($activeRequests->count() > 0)
        <section class="fv-panel" id="hospital-emergencias">
            <h2 class="fv-title-sm mb-3">Emergencias Ativas</h2>
            <div class="space-y-3">
                @foreach ($activeRequests as $requestItem)
                    <div class="fv-card">
                        <p class="font-semibold">Tipo {{ $requestItem->blood_type }} &middot; {{ strtoupper($requestItem->urgencia) }}</p>
                        <p class="fv-card-section mt-1">{{ $requestItem->mensagem }}</p>
                        @auth
                            <form method="POST" action="{{ route('facilita-vida.emergencies.response', $requestItem) }}" class="mt-3">
                                @csrf
                                <button class="fv-btn-primary" type="submit">Posso ajudar</button>
                            </form>
                        @endauth
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
