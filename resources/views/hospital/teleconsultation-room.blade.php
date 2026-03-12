@extends('layouts.app')

@section('title', 'Sala de Teleconsulta')

@section('content')
<div class="max-w-6xl mx-auto grid lg:grid-cols-3 gap-4">
    <section class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-5">
        <h1 class="text-2xl font-black mb-2">Sala de Teleconsulta</h1>
        <p class="text-sm text-slate-600">Paciente: {{ $teleconsultation->user->name ?? 'N/A' }}</p>
        <p class="text-sm text-slate-600">Data: {{ $teleconsultation->data?->format('d/m/Y') }} {{ $teleconsultation->hora }}</p>
        <p class="text-sm text-slate-600">Status: {{ strtoupper((string) $teleconsultation->workflow_status) }}</p>

        @if($canShowLink && $sessionUrl)
            <a href="{{ $sessionUrl }}" target="_blank" class="inline-block mt-4 px-4 py-2 bg-cyan-700 text-white rounded-lg hover:bg-cyan-800 transition-colors">Entrar na videochamada</a>
            <div class="mt-4">
                <div class="rounded-2xl overflow-hidden border border-slate-200 bg-black aspect-video">
                    <iframe
                        src="{{ $sessionUrl }}"
                        class="w-full h-full"
                        allow="camera; microphone; fullscreen; display-capture"
                        referrerpolicy="no-referrer"
                        title="Videochamada da Teleconsulta">
                    </iframe>
                </div>
                <p class="mt-2 text-xs text-slate-500">
                    Se o video nao abrir no quadro, use o botao "Entrar na videochamada".
                </p>
            </div>
        @else
            <p class="mt-4 text-amber-700 bg-amber-50 border border-amber-200 rounded-lg p-3">
                Sala indisponivel no momento. Aguarde confirmacao ou novo token.
            </p>
        @endif

        <div class="mt-6">
            <h2 class="text-lg font-bold mb-2">Chat interno da consulta</h2>
            <div class="border border-slate-200 rounded-xl p-3 max-h-72 overflow-y-auto bg-slate-50 space-y-2" id="tele-chat-list">
                @foreach($teleconsultation->messages as $message)
                    <div class="rounded-lg bg-white border border-slate-200 px-3 py-2">
                        <p class="text-xs text-slate-500">{{ $message->user->name ?? 'Usuario' }} • {{ $message->created_at?->format('d/m H:i') }}</p>
                        <p class="text-sm text-slate-800">{{ $message->message }}</p>
                    </div>
                @endforeach
            </div>
            <form method="POST" action="{{ route('hospital.teleconsultations.messages.send', $teleconsultation) }}" class="mt-2 flex gap-2">
                @csrf
                <input type="text" name="message" class="flex-1 px-3 py-2 border rounded-lg" placeholder="Digite uma mensagem..." maxlength="1500" required>
                <button class="px-4 py-2 rounded-lg bg-slate-900 text-white">Enviar</button>
            </form>
        </div>
    </section>

    <aside class="bg-white border border-slate-200 rounded-2xl p-5 space-y-4">
        <h2 class="text-lg font-bold">Painel clinico</h2>
        <div class="text-sm space-y-1 text-slate-700">
            <p>Pagamento: <strong>{{ strtoupper((string) $teleconsultation->payment_status) }}</strong></p>
            <p>Valor: <strong>AOA {{ number_format((float) $teleconsultation->payment_amount, 2, ',', '.') }}</strong></p>
            <p>Provider: <strong>{{ $teleconsultation->video_provider ?: '-' }}</strong></p>
            <p>Token expira: <strong>{{ $teleconsultation->room_token_expires_at?->format('d/m H:i') ?: '-' }}</strong></p>
        </div>

        @if(auth()->user()->isHospitalApproved())
            <form method="POST" action="{{ route('hospital.teleconsultations.summary', $teleconsultation) }}" class="space-y-2">
                @csrf
                <label class="text-sm font-semibold">Resumo medico</label>
                <textarea name="medical_summary" rows="4" class="w-full px-3 py-2 border rounded-lg" placeholder="Resumo da consulta">{{ old('medical_summary', $teleconsultation->medical_summary) }}</textarea>
                <button class="w-full px-3 py-2 rounded-lg bg-emerald-700 text-white">Guardar resumo</button>
            </form>

            <form method="POST" action="{{ route('hospital.teleconsultations.prescription', $teleconsultation) }}" class="space-y-2">
                @csrf
                <label class="text-sm font-semibold">Receita digital</label>
                <textarea name="descricao" rows="3" class="w-full px-3 py-2 border rounded-lg" placeholder="Descricao da receita" required></textarea>
                <input type="date" name="validade_ate" class="w-full px-3 py-2 border rounded-lg">
                <button class="w-full px-3 py-2 rounded-lg bg-cyan-700 text-white">Gerar receita com hash</button>
            </form>
        @endif

        @if($teleconsultation->prescription_hash)
            <a href="{{ route('hospital.teleconsultations.prescription.download', ['teleconsultation' => $teleconsultation->id, 'token' => request('token')]) }}" class="block text-center px-3 py-2 rounded-lg bg-slate-100 text-slate-800 font-semibold">
                Download da receita digital
            </a>
        @endif
    </aside>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const list = document.getElementById('tele-chat-list');
        if (!list) {
            return;
        }

        const endpoint = @json(route('hospital.teleconsultations.messages.index', $teleconsultation));
        const refresh = async () => {
            try {
                const response = await fetch(endpoint, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!response.ok) {
                    return;
                }
                const data = await response.json();
                const messages = Array.isArray(data.messages) ? data.messages : [];
                list.innerHTML = messages.map((item) => {
                    const name = item.user && item.user.name ? item.user.name : 'Usuario';
                    const when = item.created_at ? new Date(item.created_at).toLocaleString() : '';
                    return '<div class="rounded-lg bg-white border border-slate-200 px-3 py-2">'
                        + '<p class="text-xs text-slate-500">' + name + ' • ' + when + '</p>'
                        + '<p class="text-sm text-slate-800">' + (item.message || '') + '</p>'
                        + '</div>';
                }).join('');
            } catch (error) {
                console.error(error);
            }
        };

        setInterval(refresh, 5000);
    })();
</script>
@endpush
