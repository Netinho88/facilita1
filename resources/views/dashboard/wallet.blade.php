@extends('layouts.app')

@section('title', 'Carteira Digital')

@section('content')
<div class="max-w-4xl mx-auto space-y-8" x-data="{ securityOpen: false }">
    @if (session('status'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('status') }}
        </div>
    @endif
    @if (session('code_status'))
        <div class="rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-700">
            {{ session('code_status') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
        <div class="flex items-center justify-between">
         <h2 class="text-2xl font-bold text-gray-800">Carteira Digital</h2>
         <button
             type="button"
             class="text-sm text-brand font-medium hover:underline"
             @click="securityOpen = true"
             :aria-expanded="securityOpen"
         >
             Configurações
         </button>
    </div>

    <div class="grid md:grid-cols-2 gap-8">
        <!-- Card Visual -->
        <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-3xl p-8 text-white shadow-xl relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 opacity-10">
                <i data-lucide="wallet" class="w-32 h-32"></i>
            </div>
            
            <div class="relative z-10 flex flex-col justify-between h-48">
                <div class="flex justify-between items-start">
                    <span class="font-mono opacity-70">Saldo Atual</span>
                    <span class="font-bold tracking-widest text-lg">FACILITA</span>
                </div>
                
                <div>
                    <h3 class="text-4xl font-bold mb-2">AOA {{ number_format($wallet->balance_available ?? 0, 2, ',', '.') }}</h3>
                    <div class="flex items-center gap-2 text-sm text-green-400">
                        <i data-lucide="arrow-up-right" class="w-4 h-4"></i> +12% este mês
                    </div>
                </div>

                <div class="flex justify-between items-end">
                    <div class="font-mono text-sm opacity-70">
                        **** **** **** 4289
                    </div>
                    <div class="text-sm">{{ auth()->user()->name ?? 'Usuario' }}</div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <button class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center justify-center gap-3 group">
                <div class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center group-hover:bg-green-100 transition-colors">
                    <i data-lucide="arrow-down-left" class="w-6 h-6 text-green-600"></i>
                </div>
                <span class="font-bold text-gray-800">Depositar</span>
            </button>
             <button class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center justify-center gap-3 group">
                <div class="w-12 h-12 bg-orange-50 rounded-full flex items-center justify-center group-hover:bg-orange-100 transition-colors">
                    <i data-lucide="arrow-up-right" class="w-6 h-6 text-brand"></i>
                </div>
                <span class="font-bold text-gray-800">Transferir</span>
            </button>
             <button class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center justify-center gap-3 group">
                <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                    <i data-lucide="credit-card" class="w-6 h-6 text-blue-600"></i>
                </div>
                <span class="font-bold text-gray-800">Pagar</span>
            </button>
            <button class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center justify-center gap-3 group">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center group-hover:bg-gray-100 transition-colors">
                    <i data-lucide="history" class="w-6 h-6 text-gray-600"></i>
                </div>
                <span class="font-bold text-gray-800">Histórico</span>
            </button>
            <a href="{{ route('orders.purchases') }}" class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center justify-center gap-3 group">
                <div class="w-12 h-12 bg-indigo-50 rounded-full flex items-center justify-center group-hover:bg-indigo-100 transition-colors">
                    <i data-lucide="shopping-bag" class="w-6 h-6 text-indigo-600"></i>
                </div>
                <span class="font-bold text-gray-800 text-center">Minhas compras</span>
            </a>
            <a href="{{ route('orders.sales') }}" class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center justify-center gap-3 group">
                <div class="w-12 h-12 bg-purple-50 rounded-full flex items-center justify-center group-hover:bg-purple-100 transition-colors">
                    <i data-lucide="store" class="w-6 h-6 text-purple-600"></i>
                </div>
                <span class="font-bold text-gray-800 text-center">Minhas vendas</span>
            </a>
        </div>
    </div>

    <div
        class="bg-white rounded-3xl border border-gray-100 p-6"
        x-show="securityOpen"
        x-cloak
        x-transition.opacity
        x-data="walletPinManager({
            hasPin: {{ $wallet->pin_hash ? 'true' : 'false' }},
            csrf: '{{ csrf_token() }}',
            codeUrl: '{{ route('wallet.pin.code') }}',
            updateUrl: '{{ route('wallet.pin') }}'
        })"
        x-init="init()"
    >
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h3 class="font-bold text-lg text-gray-800">Seguran&ccedil;a da Carteira</h3>
                <p class="text-sm text-gray-500">Defina um PIN de 4 a 6 d&iacute;gitos para autorizar compras e doa&ccedil;&otilde;es.</p>
            </div>
            @if ($wallet->pin_hash)
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-green-50 text-green-700 border border-green-100">PIN configurado</span>
            @else
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-orange-50 text-brand border border-orange-100">PIN n&atilde;o definido</span>
            @endif
            @if ($wallet->pin_hash)
                <button
                    type="button"
                    class="text-sm font-semibold text-brand hover:underline"
                    @click.prevent="toggleResetMode()"
                >
                    <span x-text="resetMode ? 'Cancelar modo esqueci o PIN' : 'Esqueci meu PIN'">Esqueci meu PIN</span>
                </button>
            @endif
            <button
                type="button"
                class="ml-auto text-sm font-semibold text-gray-500 hover:text-gray-700"
                @click="securityOpen = false"
            >
                Fechar
            </button>
        </div>
        @if ($wallet->pin_hash)
            <p class="mt-3 text-xs text-gray-500" x-show="resetMode" x-cloak>
                Informe o c&oacute;digo enviado ao seu email e sua senha para definir um novo PIN sem o PIN atual.
            </p>
        @endif
        <div class="mt-4 space-y-2" x-cloak>
            <div
                x-show="asyncStatus"
                class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-700"
                x-text="asyncStatus"
            ></div>
            <div
                x-show="asyncError"
                class="rounded-2xl border border-red-200 bg-red-50 px-4 py-2 text-xs font-semibold text-red-600"
                x-text="asyncError"
            ></div>
        </div>
        <form
            method="POST"
            action="{{ route('wallet.pin.code') }}"
            class="mt-4 flex flex-wrap items-center gap-3"
            @submit.prevent="sendCode"
        >
            @csrf
            <button
                type="submit"
                class="px-4 py-2 rounded-xl border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors disabled:cursor-not-allowed disabled:opacity-70"
                :class="{ 'bg-gray-100': sendingCode }"
                :disabled="sendingCode"
            >
                <span x-text="sendingCode ? 'Enviando...' : 'Enviar código para o email'">Enviar código para o email</span>
            </button>
            <p class="text-xs text-gray-500">O código expira em 10 minutos.</p>
        </form>
        <form
            method="POST"
            action="{{ route('wallet.pin') }}"
            class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-[repeat(3,minmax(0,1fr))_200px]"
            @submit.prevent="submitPin"
        >
            @csrf
            <input type="hidden" name="action" x-model="action" value="{{ $wallet->pin_hash ? 'update' : 'create' }}">

            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-widest">Palavra passe da conta</label>
                <input
                    type="password"
                    name="account_password"
                    x-model="form.account_password"
                    autocomplete="current-password"
                    placeholder="Digite sua senha"
                    class="mt-2 w-full px-4 py-3 rounded-xl border border-gray-200 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-brand"
                    required
                >
                <p class="mt-1 text-xs text-red-600" x-show="errors.account_password" x-text="errors.account_password"></p>
            </div>

            @if ($wallet->pin_hash)
                <div x-show="action === 'update'" x-cloak>
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-widest">PIN atual</label>
                    <input
                        type="password"
                        name="current_pin"
                        x-model="form.current_pin"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        minlength="4"
                        maxlength="6"
                        placeholder="Digite o PIN atual"
                        class="mt-2 w-full px-4 py-3 rounded-xl border border-gray-200 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-brand"
                        :required="action === 'update'"
                    >
                    <p class="mt-1 text-xs text-red-600" x-show="errors.current_pin" x-text="errors.current_pin"></p>
                </div>
            @endif

            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-widest">PIN da carteira</label>
                <input
                    type="password"
                    name="pin"
                    x-model="form.pin"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    minlength="4"
                    maxlength="6"
                    placeholder="Digite 4 a 6 dígitos"
                    class="mt-2 w-full px-4 py-3 rounded-xl border border-gray-200 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-brand"
                    required
                >
                <div class="mt-1 flex items-center justify-between text-[11px] font-semibold text-gray-500">
                    <span>Indicador</span>
                    <span class="font-mono tracking-[0.5em]" x-text="pinPreview(form.pin)">●●●●</span>
                </div>
                <p class="mt-1 text-xs text-red-600" x-show="errors.pin" x-text="errors.pin"></p>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-widest">Confirmar PIN</label>
                <input
                    type="password"
                    name="pin_confirmation"
                    x-model="form.pin_confirmation"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    minlength="4"
                    maxlength="6"
                    placeholder="Repita o PIN"
                    class="mt-2 w-full px-4 py-3 rounded-xl border border-gray-200 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-brand"
                    required
                >
                <p class="mt-1 text-xs text-red-600" x-show="errors.pin_confirmation" x-text="errors.pin_confirmation"></p>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-widest">Código recebido por email</label>
                <input
                    type="text"
                    name="email_code"
                    x-model="form.email_code"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    minlength="6"
                    maxlength="6"
                    placeholder="Digite o código de 6 dígitos"
                    class="mt-2 w-full px-4 py-3 rounded-xl border border-gray-200 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-brand"
                    required
                >
                <p class="mt-1 text-xs text-red-600" x-show="errors.email_code" x-text="errors.email_code"></p>
            </div>

            <button
                type="submit"
                class="h-12 lg:mt-6 px-6 rounded-xl bg-brand text-white text-sm font-bold hover:bg-orange-600 transition-colors disabled:opacity-70 disabled:cursor-not-allowed"
                :disabled="updating"
            >
                <span x-text="updating ? 'Guardando...' : 'Salvar PIN'">Salvar PIN</span>
            </button>
        </form>
    </div>

    <!-- Transactions -->
    <div class="bg-white rounded-3xl border border-gray-100 p-6">
        <h3 class="font-bold text-lg text-gray-800 mb-6">Transações Recentes</h3>
        <div class="space-y-4">
            @forelse($transactions as $tx)
                @php
                    $isCredit = in_array($tx->type, ['admin_deposit', 'transfer_in', 'refund'], true);
                    $icon = $isCredit ? 'arrow-down-left' : 'arrow-up-right';
                    $amountSign = $isCredit ? '+' : '-';
                @endphp
                <div class="flex justify-between items-center p-3 hover:bg-gray-50 rounded-xl transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $isCredit ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-600' }}">
                            <i data-lucide="{{ $icon }}" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="font-bold text-gray-900">{{ $tx->description ?? 'Transacao' }}</div>
                            <div class="text-xs text-gray-500">{{ $tx->created_at?->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                    <div class="font-bold {{ $isCredit ? 'text-green-600' : 'text-gray-900' }}">
                        {{ $amountSign }} AOA {{ number_format($tx->amount, 2, ',', '.') }}
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500">Sem transações registradas ainda.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function walletPinManager(config) {
        return {
            hasPin: !!config.hasPin,
            resetMode: false,
            sendingCode: false,
            updating: false,
            asyncStatus: '',
            asyncError: '',
            errors: {},
            action: config.hasPin ? 'update' : 'create',
            form: {
                current_pin: '',
                account_password: '',
                pin: '',
                pin_confirmation: '',
                email_code: '',
            },
            init() {
                this.updateAction();
            },
            updateAction() {
                this.action = this.hasPin ? (this.resetMode ? 'reset' : 'update') : 'create';
            },
            toggleResetMode() {
                if (!this.hasPin) {
                    return;
                }
                this.resetMode = !this.resetMode;
                this.updateAction();
                this.clearMessages();
                this.errors = {};
                if (this.resetMode) {
                    this.form.current_pin = '';
                }
            },
            clearMessages() {
                this.asyncStatus = '';
                this.asyncError = '';
            },
            pinPreview(value) {
                const length = Math.min((value || '').length, 6);
                return length ? '●'.repeat(length) : '●●●●';
            },
            setErrorsFromResponse(serverErrors = {}) {
                this.errors = Object.entries(serverErrors).reduce((carry, [key, val]) => {
                    carry[key] = Array.isArray(val) ? val[0] : val;
                    return carry;
                }, {});
            },
            extractError(error) {
                if (!error) {
                    return '';
                }
                if (typeof error.message === 'string') {
                    return error.message;
                }
                if (error.errors) {
                    const first = Object.values(error.errors)[0];
                    if (Array.isArray(first) && first.length) {
                        return first[0];
                    }
                }
                return '';
            },
            async sendCode() {
                this.clearMessages();
                this.errors = {};
                this.sendingCode = true;
                try {
                    const response = await fetch(config.codeUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': config.csrf,
                        },
                        body: JSON.stringify({}),
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        throw data;
                    }
                    this.asyncStatus = data.message || 'C\u00f3digo enviado para o seu email.';
                } catch (error) {
                    this.asyncError = this.extractError(error) || 'Nao foi possivel enviar o codigo.';
                } finally {
                    this.sendingCode = false;
                }
            },
            async submitPin() {
                this.clearMessages();
                this.errors = {};
                this.updating = true;
                try {
                    const payload = {
                        action: this.action,
                        pin: this.form.pin,
                        pin_confirmation: this.form.pin_confirmation,
                        email_code: this.form.email_code,
                        account_password: this.form.account_password,
                        current_pin: this.action === 'update' ? this.form.current_pin : null,
                    };
                    const response = await fetch(config.updateUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': config.csrf,
                        },
                        body: JSON.stringify(payload),
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        throw data;
                    }
                    this.asyncStatus = data.message || 'PIN atualizado com sucesso.';
                    this.resetForm();
                    if (this.action === 'create') {
                        this.hasPin = true;
                    }
                    this.resetMode = false;
                    this.updateAction();
                } catch (error) {
                    this.asyncError = this.extractError(error) || 'Nao foi possivel atualizar o PIN.';
                    if (error && error.errors) {
                        this.setErrorsFromResponse(error.errors);
                    }
                } finally {
                    this.updating = false;
                }
            },
            resetForm() {
                this.form.current_pin = '';
                this.form.account_password = '';
                this.form.pin = '';
                this.form.pin_confirmation = '';
                this.form.email_code = '';
            },
        };
    }
</script>
@endpush


