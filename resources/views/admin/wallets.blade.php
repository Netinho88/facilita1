@extends('layouts.admin')

@section('title', 'Carteiras')
@section('page_title', 'Carteiras')

@section('content')
<div class="space-y-6">
    @if (session('status'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm dark:bg-slate-900 dark:border-slate-800">
        <form method="GET" action="{{ route('admin.wallets') }}" class="flex flex-col md:flex-row md:items-center gap-3">
            <input type="text" name="q" value="{{ $q }}" placeholder="Buscar por nome ou email..." class="w-full md:w-80 px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-sm text-gray-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-brand text-white text-sm font-semibold hover:bg-orange-600">
                Buscar
            </button>
        </form>
        <div class="mt-3 flex flex-wrap items-center gap-2 text-sm">
            <span class="text-gray-600 dark:text-slate-300">Seguranca: <strong>Chave Admin + Codigo email + Senha admin</strong></span>
            @if (!$hasAdminKey)
                <span class="text-red-600 font-semibold">Defina a Chave do Administrador em Seguranca antes de carregar carteiras.</span>
            @endif
            <form method="POST" action="{{ route('admin.wallets.send-2fa-code') }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg border border-blue-200 text-blue-700 text-xs font-semibold hover:bg-blue-50">
                    Enviar codigo email
                </button>
            </form>
        </div>
    </section>

    <section class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm dark:bg-slate-900 dark:border-slate-800">
        <div class="p-5 border-b border-gray-100 dark:border-slate-800">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Depositos em Carteira</h2>
            <p class="text-sm text-gray-500 dark:text-slate-400">Atualize o saldo dos usuarios manualmente.</p>
        </div>
        <div class="overflow-x-auto hidden md:block">
            <table class="w-full text-sm table-fixed">
                <thead class="bg-gray-50 text-gray-500 dark:bg-slate-800 dark:text-slate-300">
                    <tr>
                        <th class="text-left px-5 py-3 font-semibold w-2/12">Usuario</th>
                        <th class="text-left px-5 py-3 font-semibold w-3/12">Email</th>
                        <th class="text-left px-5 py-3 font-semibold w-2/12">Saldo Disponivel</th>
                        <th class="text-left px-5 py-3 font-semibold w-2/12">Saldo Bloqueado</th>
                        <th class="text-left px-5 py-3 font-semibold w-2/12">PIN</th>
                        <th class="text-left px-5 py-3 font-semibold w-3/12">Deposito</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-800">
                    @forelse ($users as $user)
                        @php
                            $wallet = $user->wallet;
                        @endphp
                        <tr>
                            <td class="px-5 py-4 font-semibold text-gray-900 dark:text-white truncate">{{ $user->name }}</td>
                            <td class="px-5 py-4 text-gray-500 dark:text-slate-400 truncate">{{ $user->email }}</td>
                            <td class="px-5 py-4 text-gray-700 dark:text-slate-200">AOA {{ number_format($wallet?->balance_available ?? 0, 2, ',', '.') }}</td>
                            <td class="px-5 py-4 text-gray-700 dark:text-slate-200">AOA {{ number_format($wallet?->balance_blocked ?? 0, 2, ',', '.') }}</td>
                            <td class="px-5 py-4">
                                @if ($wallet?->pin_hash)
                                    <div class="flex flex-col gap-2">
                                        <span class="inline-flex items-center gap-2 text-xs font-semibold text-green-700 bg-green-50 border border-green-100 px-3 py-1 rounded-full">
                                            PIN definido
                                        </span>
                                        <form method="POST" action="{{ route('admin.wallets.resetPin', $user) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-orange-200 text-brand hover:bg-orange-50">
                                                Resetar PIN
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600 bg-gray-100 border border-gray-200 px-3 py-1 rounded-full">
                                        Sem PIN
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <button
                                    type="button"
                                    class="open-security-modal px-3 py-2 rounded-lg bg-brand text-white text-xs font-bold hover:bg-orange-600"
                                    data-user-id="{{ $user->id }}"
                                    data-user-name="{{ $user->name }}"
                                    data-user-email="{{ $user->email }}"
                                >
                                    Carregar
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-6 text-center text-gray-500 dark:text-slate-400">
                                Nenhum usuario encontrado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="md:hidden p-4 space-y-3">
            @forelse ($users as $user)
                @php
                    $wallet = $user->wallet;
                @endphp
                <div class="rounded-xl border border-gray-100 p-4 bg-white">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $user->email }}</p>
                        </div>
                        @if ($wallet?->pin_hash)
                            <form method="POST" action="{{ route('admin.wallets.resetPin', $user) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-orange-200 text-brand hover:bg-orange-50">
                                    Resetar PIN
                                </button>
                            </form>
                        @endif
                    </div>
                    <div class="mt-3 text-xs text-gray-600 space-y-1">
                        <p>Saldo: AOA {{ number_format($wallet?->balance_available ?? 0, 2, ',', '.') }}</p>
                        <p>Bloqueado: AOA {{ number_format($wallet?->balance_blocked ?? 0, 2, ',', '.') }}</p>
                        <p>PIN: {{ $wallet?->pin_hash ? 'Definido' : 'Sem PIN' }}</p>
                    </div>
                    <button
                        type="button"
                        class="open-security-modal mt-3 px-3 py-2 rounded-lg bg-brand text-white text-xs font-bold w-full"
                        data-user-id="{{ $user->id }}"
                        data-user-name="{{ $user->name }}"
                        data-user-email="{{ $user->email }}"
                    >
                        Carregar
                    </button>
                </div>
            @empty
                <div class="text-center text-sm text-gray-500">Nenhum usuario encontrado.</div>
            @endforelse
        </div>
        <div class="p-5 border-t border-gray-100 dark:border-slate-800">
            {{ $users->links() }}
        </div>
    </section>
</div>

<div id="securityDepositModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50 modal-close"></div>
    <div class="relative z-10 min-h-full flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white p-5 shadow-xl dark:border-slate-700 dark:bg-slate-900">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Validacao de Seguranca</h3>
                    <p class="text-sm text-gray-500 dark:text-slate-400">Informe chave do administrador e codigo 2FA para concluir.</p>
                </div>
                <button type="button" class="modal-close rounded-lg px-2 py-1 text-gray-500 hover:bg-gray-100 dark:text-slate-300 dark:hover:bg-slate-800">X</button>
            </div>

            <form method="POST" action="{{ route('admin.wallets.deposit') }}" class="mt-4 space-y-3">
                @csrf
                <input type="hidden" id="modal_user_id" name="user_id" value="{{ old('user_id') }}">

                <div class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    <p class="font-semibold text-gray-900 dark:text-white" id="modal_user_name">{{ old('user_id') ? ('Usuario #'.old('user_id')) : '-' }}</p>
                    <p class="text-gray-500 dark:text-slate-400" id="modal_user_email"></p>
                </div>

                <div>
                    <label for="modal_amount" class="block text-xs font-semibold text-gray-600 dark:text-slate-300">Valor</label>
                    <input id="modal_amount" type="number" step="0.01" min="1" name="amount" value="{{ old('amount') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-gray-200 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                </div>

                <div>
                    <label for="modal_motivo" class="block text-xs font-semibold text-gray-600 dark:text-slate-300">Motivo</label>
                    <input id="modal_motivo" type="text" name="motivo" value="{{ old('motivo') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-gray-200 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                </div>

                <div>
                    <label for="modal_admin_key" class="block text-xs font-semibold text-gray-600 dark:text-slate-300">Chave do Administrador</label>
                    <input id="modal_admin_key" type="password" name="admin_key" minlength="10" maxlength="10" required class="mt-1 w-full px-3 py-2 rounded-lg border border-gray-200 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" placeholder="10 caracteres">
                </div>

                <div>
                    <label for="modal_two_factor_code" class="block text-xs font-semibold text-gray-600 dark:text-slate-300">Codigo recebido por email</label>
                    <input id="modal_two_factor_code" type="text" name="two_factor_code" maxlength="6" required class="mt-1 w-full px-3 py-2 rounded-lg border border-gray-200 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                </div>

                <div>
                    <label for="modal_admin_password" class="block text-xs font-semibold text-gray-600 dark:text-slate-300">Senha da conta Admin</label>
                    <input id="modal_admin_password" type="password" name="admin_password" required class="mt-1 w-full px-3 py-2 rounded-lg border border-gray-200 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" class="modal-close px-3 py-2 rounded-lg border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">Cancelar</button>
                    <button type="submit" class="px-3 py-2 rounded-lg bg-brand text-white text-sm font-bold hover:bg-orange-600">Confirmar Carga</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('securityDepositModal');
        const userIdInput = document.getElementById('modal_user_id');
        const userName = document.getElementById('modal_user_name');
        const userEmail = document.getElementById('modal_user_email');
        const openButtons = document.querySelectorAll('.open-security-modal');
        const closeButtons = document.querySelectorAll('.modal-close');
        const oldUserId = @json(old('user_id'));

        function openModal(data) {
            if (data?.userId) {
                userIdInput.value = data.userId;
                userName.textContent = data.userName || ('Usuario #' + data.userId);
                userEmail.textContent = data.userEmail || '';
            }
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        openButtons.forEach((button) => {
            button.addEventListener('click', () => {
                openModal({
                    userId: button.dataset.userId,
                    userName: button.dataset.userName,
                    userEmail: button.dataset.userEmail
                });
            });
        });

        closeButtons.forEach((button) => {
            button.addEventListener('click', closeModal);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        if (oldUserId) {
            openModal({ userId: oldUserId });
        }
    })();
</script>
@endpush
