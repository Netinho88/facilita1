@extends('layouts.app')

@section('title', 'Resultado da Triagem')

@php
    $analysis = $result['analysis'];
    $urgency = $analysis['urgency_level'];
    $confidenceThreshold = $result['confidence_warning_threshold'];
    $urgencyColors = [
        'baixo' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200',
        'moderado' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200',
        'alto' => 'bg-orange-100 text-orange-800 dark:bg-orange-900/40 dark:text-orange-200',
        'emergencia' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-200',
    ];
@endphp

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <section class="rounded-3xl border border-cyan-200 bg-gradient-to-br from-cyan-50 via-teal-50 to-emerald-50 dark:border-cyan-900 dark:from-slate-900 dark:via-cyan-950/40 dark:to-emerald-950/40 p-6 md:p-8">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-xs font-black uppercase tracking-[0.2em] text-cyan-700 dark:text-cyan-200">Triagem concluida</p>
                <h1 class="text-3xl font-black text-slate-900 dark:text-slate-100">Resultado orientativo</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Sessao #{{ $result['session']->id }} | Provider: {{ $result['provider'] }} | Modelo: {{ $result['model_version'] }}</p>
            </div>
            <a href="{{ route('facilita-vida.triage.create') }}" class="px-4 py-2 rounded-xl border border-cyan-300 text-cyan-700 font-bold text-sm hover:bg-cyan-100 dark:border-cyan-700 dark:text-cyan-200 dark:hover:bg-cyan-900/40">
                Nova triagem
            </a>
        </div>

        <div class="mt-5 rounded-2xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-500/60 dark:bg-amber-950/40 dark:text-amber-200">
            {{ $result['legal_notice'] }}
        </div>

        <div class="mt-6 grid md:grid-cols-3 gap-4">
            <article class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-900/40 p-4">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-500 dark:text-slate-300">Risco clinico</p>
                <p class="mt-2 text-3xl font-black text-slate-900 dark:text-slate-100">{{ number_format($analysis['risk_score'], 1) }}</p>
                <p class="text-xs text-slate-500">Escala orientativa 0-10</p>
            </article>
            <article class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-900/40 p-4">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-500 dark:text-slate-300">Urgencia</p>
                <span class="inline-flex mt-2 px-3 py-1 rounded-full text-sm font-black {{ $urgencyColors[$urgency] ?? $urgencyColors['moderado'] }}">
                    {{ strtoupper($urgency) }}
                </span>
                @if($urgency === 'emergencia')
                    <p class="mt-2 text-xs text-red-700 dark:text-red-300 font-semibold">Procure atendimento imediato.</p>
                @endif
            </article>
            <article class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-900/40 p-4">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-500 dark:text-slate-300">Confianca IA</p>
                <p class="mt-2 text-3xl font-black text-slate-900 dark:text-slate-100">{{ number_format($analysis['confidence_score'], 1) }}%</p>
                <p class="text-xs text-slate-500">Especialidade sugerida: {{ $analysis['recommended_specialty'] }}</p>
            </article>
        </div>
    </section>

    @if($analysis['confidence_score'] < $confidenceThreshold)
        <section class="rounded-2xl border border-orange-300 bg-orange-50 px-4 py-3 text-sm text-orange-800 dark:border-orange-700 dark:bg-orange-950/30 dark:text-orange-200">
            Recomendamos avaliacao medica para maior precisao.
        </section>
    @endif

    @if($urgency === 'emergencia')
        <section class="rounded-2xl border border-red-300 bg-red-50 p-4 dark:border-red-700 dark:bg-red-950/30">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-black text-red-700 dark:text-red-200">Atencao: nivel de emergencia orientativo.</p>
                    <p class="text-xs text-red-700/80 dark:text-red-300">Nao aguarde agravamento para procurar suporte presencial.</p>
                </div>
                <a href="tel:112" class="px-4 py-2 rounded-xl bg-red-600 text-white text-sm font-black hover:bg-red-700">
                    Procurar Atendimento Imediato
                </a>
            </div>
        </section>
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white dark:bg-slate-900/40 dark:border-slate-700 p-5">
        <h2 class="text-lg font-black text-slate-900 dark:text-slate-100">Explicacao orientativa</h2>
        <p class="mt-2 text-sm text-slate-700 dark:text-slate-200">{{ $analysis['explanation_text'] }}</p>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white dark:bg-slate-900/40 dark:border-slate-700 p-5">
        <h2 class="text-lg font-black text-slate-900 dark:text-slate-100">Hipoteses provaveis (nao conclusivas)</h2>
        <div class="mt-4 grid md:grid-cols-2 gap-3">
            @foreach($result['session']->probableConditions as $condition)
                <article class="rounded-xl border border-cyan-100 dark:border-cyan-900 p-3 bg-cyan-50/60 dark:bg-cyan-950/20">
                    <p class="font-bold text-slate-800 dark:text-slate-100">{{ $condition->condition_name }}</p>
                    <p class="text-sm text-cyan-700 dark:text-cyan-300">Probabilidade orientativa: {{ number_format($condition->probability, 1) }}%</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white dark:bg-slate-900/40 dark:border-slate-700 p-5">
        <h2 class="text-lg font-black text-slate-900 dark:text-slate-100">Matching hospitalar recomendado</h2>
        <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">Ordenacao ponderada por especialidade, urgencia, emergencia ativa, sangue compativel e avaliacao.</p>
        <div class="mt-4 grid md:grid-cols-2 gap-4">
            @forelse($result['hospitals'] as $hospital)
                <article class="rounded-xl border border-emerald-100 dark:border-emerald-900 p-4 bg-emerald-50/50 dark:bg-emerald-950/20">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-black text-slate-900 dark:text-slate-100">{{ $hospital->nome_oficial }}</p>
                            <p class="text-xs text-slate-600 dark:text-slate-300">{{ $hospital->provincia }} | {{ ucfirst((string) $hospital->tipo) }}</p>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-bold bg-emerald-200 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">
                            Score {{ number_format((float) $hospital->triage_match_score, 1) }}
                        </span>
                    </div>
                    <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">
                        Avaliacao media: {{ number_format((float) $hospital->triage_avg_rating, 1) }}/5
                    </p>
                    @if(!empty($hospital->triage_match_reasons))
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach($hospital->triage_match_reasons as $reason)
                                <span class="px-2 py-1 rounded-full text-[11px] font-semibold bg-cyan-100 text-cyan-800 dark:bg-cyan-900/40 dark:text-cyan-200">{{ $reason }}</span>
                            @endforeach
                        </div>
                    @endif
                    <div class="mt-3">
                        <a href="{{ route('hospital.public', $hospital->id) }}" class="text-sm font-bold text-cyan-700 hover:underline dark:text-cyan-300">Ver hospital</a>
                    </div>
                </article>
            @empty
                <p class="text-sm text-slate-600 dark:text-slate-300">Nenhum hospital disponivel no momento para o perfil informado.</p>
            @endforelse
        </div>
    </section>

    <footer class="text-xs text-slate-500 dark:text-slate-400">
        Este sistema utiliza Inteligencia Artificial para apoio a decisao e nao substitui avaliacao medica presencial.
    </footer>
</div>
@endsection
