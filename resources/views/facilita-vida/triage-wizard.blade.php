@extends('layouts.app')

@section('title', 'Triagem Inteligente')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap');

    .triage-wrap { font-family: 'Manrope', sans-serif; }
    .triage-surface {
        background: radial-gradient(circle at top right, rgba(16, 185, 129, 0.20), transparent 35%),
                    linear-gradient(140deg, #e6f8ff 0%, #effaf4 100%);
        border: 1px solid #bde4ee;
    }
    .dark .triage-surface {
        background: radial-gradient(circle at top right, rgba(16, 185, 129, 0.20), transparent 35%),
                    linear-gradient(140deg, #102337 0%, #0f2b2b 100%);
        border-color: #1f5f73;
    }
    .triage-option { transition: all .2s ease; }
    .triage-option:hover { transform: translateY(-1px); }
</style>
@endpush

@section('content')
<div class="max-w-5xl mx-auto triage-wrap">
    <section class="triage-surface rounded-3xl p-6 md:p-8 shadow-lg">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-xs font-extrabold tracking-[0.2em] uppercase text-cyan-700 dark:text-cyan-200">Apoio a decisao clinica</p>
                <h1 class="text-3xl font-extrabold text-slate-900 dark:text-slate-100">Triagem Inteligente</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Fluxo orientativo com priorizacao de risco e sugestao de especialidade.</p>
            </div>
            <a href="{{ route('facilita-vida.index') }}" class="px-4 py-2 rounded-xl border border-cyan-200 text-cyan-700 text-sm font-bold hover:bg-cyan-50 dark:border-cyan-700 dark:text-cyan-200 dark:hover:bg-cyan-950/50">
                Voltar ao modulo
            </a>
        </div>

        <div class="mt-5 rounded-2xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-500/60 dark:bg-amber-950/40 dark:text-amber-200">
            {{ $legalNotice }}
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-2xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-700 dark:bg-red-950/30 dark:text-red-200">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('facilita-vida.triage.store') }}" class="mt-6" x-data="{ step: 1, maxStep: 4, processing: false, progress: 12 }" @submit="processing = true; progress = 18; const timer = setInterval(() => { if (progress < 92) progress += 6; }, 450); setTimeout(() => clearInterval(timer), 10000);">
            @csrf
            <input type="hidden" name="wizard_started_at" value="{{ $startedAt }}">
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">

            <div class="mb-6">
                <div class="h-2 bg-cyan-100 dark:bg-cyan-950 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-cyan-500 to-emerald-500 transition-all" :style="`width: ${(step / maxStep) * 100}%`"></div>
                </div>
                <p class="mt-2 text-xs font-semibold text-slate-500 dark:text-slate-300">Etapa <span x-text="step"></span> de <span x-text="maxStep"></span></p>
            </div>

            <div x-show="step === 1" x-cloak class="space-y-4">
                <h2 class="text-xl font-extrabold text-slate-900 dark:text-slate-100">Consentimento e dados basicos</h2>
                <label class="flex items-start gap-3 p-4 rounded-2xl border border-cyan-200 bg-white/80 dark:bg-slate-900/40 dark:border-cyan-800">
                    <input type="checkbox" name="consent_accepted" value="1" class="mt-1 rounded border-cyan-300 text-cyan-600">
                    <span class="text-sm text-slate-700 dark:text-slate-200">
                        Confirmo que compreendo o uso orientativo desta triagem e aceito prosseguir.
                    </span>
                </label>

                <div class="grid md:grid-cols-2 gap-4">
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">Idade</span>
                        <input type="number" name="idade" min="1" max="120" required value="{{ old('idade') }}" class="mt-1 w-full rounded-xl border border-cyan-200 dark:border-cyan-800">
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">Sexo</span>
                        <select name="sexo" required class="mt-1 w-full rounded-xl border border-cyan-200 dark:border-cyan-800">
                            <option value="">Selecione</option>
                            @foreach($wizard['sex_options'] as $sex)
                                <option value="{{ $sex }}" @selected(old('sexo') === $sex)>{{ ucfirst($sex) }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">Provincia/localizacao</span>
                        <input type="text" name="localizacao" required value="{{ old('localizacao', auth()->user()->provincia) }}" class="mt-1 w-full rounded-xl border border-cyan-200 dark:border-cyan-800">
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">Municipio</span>
                        <input type="text" name="municipio" required value="{{ old('municipio') }}" class="mt-1 w-full rounded-xl border border-cyan-200 dark:border-cyan-800">
                    </label>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">Tipo sanguineo (opcional)</span>
                        <select name="blood_type" class="mt-1 w-full rounded-xl border border-cyan-200 dark:border-cyan-800">
                            <option value="">Nao informar</option>
                            @foreach($wizard['blood_types'] as $bloodType)
                                <option value="{{ $bloodType }}" @selected(old('blood_type') === $bloodType)>{{ $bloodType }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
            </div>

            <div x-show="step === 2" x-cloak class="space-y-4">
                <h2 class="text-xl font-extrabold text-slate-900 dark:text-slate-100">Sintomas principais</h2>
                <p class="text-sm text-slate-600 dark:text-slate-300">Selecione os sintomas predominantes neste momento.</p>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($wizard['main_symptoms'] as $key => $label)
                        <label class="triage-option flex items-center gap-3 p-3 rounded-xl border border-cyan-200 bg-white/80 dark:bg-slate-900/40 dark:border-cyan-800">
                            <input type="checkbox" name="main_symptoms[]" value="{{ $key }}" @checked(in_array($key, old('main_symptoms', []), true))>
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div x-show="step === 3" x-cloak class="space-y-4">
                <h2 class="text-xl font-extrabold text-slate-900 dark:text-slate-100">Red flags e fatores de risco</h2>
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="rounded-2xl border border-red-200 bg-red-50/80 p-4 dark:border-red-800 dark:bg-red-950/30">
                        <p class="text-sm font-extrabold text-red-700 dark:text-red-300">Sinais de alerta</p>
                        <div class="mt-3 space-y-2">
                            @foreach($wizard['red_flags'] as $key => $label)
                                <label class="flex items-center gap-2 text-sm text-red-800 dark:text-red-200">
                                    <input type="checkbox" name="red_flags[]" value="{{ $key }}" @checked(in_array($key, old('red_flags', []), true))>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-4 dark:border-emerald-800 dark:bg-emerald-950/30">
                        <p class="text-sm font-extrabold text-emerald-700 dark:text-emerald-300">Fatores de risco</p>
                        <div class="mt-3 space-y-2">
                            @foreach($wizard['risk_factors'] as $key => $label)
                                <label class="flex items-center gap-2 text-sm text-emerald-800 dark:text-emerald-200">
                                    <input type="checkbox" name="risk_factors[]" value="{{ $key }}" @checked(in_array($key, old('risk_factors', []), true))>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="step === 4" x-cloak class="space-y-4">
                <h2 class="text-xl font-extrabold text-slate-900 dark:text-slate-100">Evolucao clinica</h2>
                <div class="grid md:grid-cols-2 gap-4">
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">Dias de evolucao dos sintomas</span>
                        <input type="number" name="evolution_days" min="0" max="365" required value="{{ old('evolution_days', 1) }}" class="mt-1 w-full rounded-xl border border-cyan-200 dark:border-cyan-800">
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">Intensidade atual (1 a 10)</span>
                        <input type="number" name="intensity" min="1" max="10" required value="{{ old('intensity', 5) }}" class="mt-1 w-full rounded-xl border border-cyan-200 dark:border-cyan-800">
                    </label>
                </div>
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 dark:text-slate-200">
                    <input type="checkbox" name="is_pregnant" value="1" @checked(old('is_pregnant'))>
                    Paciente em gestacao
                </label>

                <div class="space-y-2">
                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Doencas pre-existentes (opcional)</p>
                    <div class="grid md:grid-cols-2 gap-2">
                        @foreach($wizard['pre_existing_conditions'] as $key => $label)
                            <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-200">
                                <input type="checkbox" name="doencas_pre_existentes[]" value="{{ $key }}" @checked(in_array($key, old('doencas_pre_existentes', []), true))>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <label class="block">
                    <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">Medicamentos em uso (separe por virgula)</span>
                    <input type="text" name="medicamentos_em_uso_raw" value="{{ old('medicamentos_em_uso_raw') }}" placeholder="Ex: losartana, metformina" class="mt-1 w-full rounded-xl border border-cyan-200 dark:border-cyan-800">
                </label>

                <label class="block">
                    <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">Descreva com mais detalhes o que voce esta sentindo</span>
                    <textarea name="descricao_livre" minlength="20" maxlength="1000" required rows="5" class="mt-1 w-full rounded-xl border border-cyan-200 dark:border-cyan-800">{{ old('descricao_livre') }}</textarea>
                    <span class="text-xs text-slate-500">Minimo 20 e maximo 1000 caracteres.</span>
                </label>
            </div>

            <div class="mt-8 flex items-center justify-between gap-3">
                <button type="button" x-show="step > 1" @click="step = Math.max(1, step - 1)" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-bold dark:border-slate-600 dark:text-slate-200">
                    Etapa anterior
                </button>
                <div class="ml-auto flex items-center gap-3">
                    <button type="button" x-show="step < maxStep" @click="step = Math.min(maxStep, step + 1)" class="px-5 py-2.5 rounded-xl bg-cyan-600 text-white text-sm font-bold hover:bg-cyan-700">
                        Proxima etapa
                    </button>
                    <button type="submit" x-show="step === maxStep" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700">
                        Gerar triagem orientativa
                    </button>
                </div>
            </div>

            <div x-show="processing" x-cloak class="fixed inset-0 z-[120] bg-white/95 dark:bg-slate-950/95 backdrop-blur-sm flex items-center justify-center p-4">
                <div class="w-full max-w-md rounded-2xl border border-cyan-200 dark:border-cyan-900 bg-white dark:bg-slate-900 p-6 shadow-xl">
                    <p class="text-lg font-black text-slate-900 dark:text-slate-100">Analisando suas informacoes com nosso sistema inteligente...</p>
                    <div class="mt-4 h-2 rounded-full bg-cyan-100 dark:bg-cyan-950 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-cyan-500 to-emerald-500 transition-all duration-300" :style="`width:${progress}%`"></div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>
@endsection
