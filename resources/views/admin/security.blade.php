@extends('layouts.admin')

@section('title', 'Seguranca')
@section('page_title', 'Seguranca Administrativa')

@section('content')
<div class="space-y-6 max-w-4xl">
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

    <section class="bg-white rounded-2xl border border-gray-100 p-5 space-y-4">
        <h2 class="text-lg font-bold text-gray-900">Chave do Administrador</h2>
        <p class="text-sm text-gray-600">
            Status: <strong>{{ $hasAdminKey ? 'Definida' : 'Nao definida' }}</strong>.
            A chave exige 10 caracteres com maiusculas, minusculas e numeros.
        </p>

        <form method="POST" action="{{ route('admin.security.admin-key.send-otp') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-lg border border-gray-200 text-sm font-semibold">
                Enviar OTP para alterar chave
            </button>
        </form>

        <form method="POST" action="{{ route('admin.security.admin-key.update') }}" class="grid md:grid-cols-2 gap-3">
            @csrf
            <input type="text" name="otp_code" placeholder="Codigo OTP (6 digitos)" class="px-3 py-2 rounded-lg border border-gray-200" required>
            <input type="text" name="admin_key" placeholder="Nova chave (10 caracteres)" class="px-3 py-2 rounded-lg border border-gray-200" required>
            <input type="text" name="admin_key_confirmation" placeholder="Confirmar chave" class="px-3 py-2 rounded-lg border border-gray-200 md:col-span-2" required>
            <div class="md:col-span-2">
                <button type="submit" class="px-4 py-2 rounded-lg bg-brand text-white text-sm font-bold">Salvar Chave</button>
            </div>
        </form>
    </section>

    <section class="bg-white rounded-2xl border border-gray-100 p-5 space-y-4">
        <h2 class="text-lg font-bold text-gray-900">Validacao para Carga de Carteira</h2>
        <p class="text-sm text-gray-600">
            Para carregar carteira, o admin deve informar:
            <strong>Chave do Administrador</strong>, <strong>Codigo enviado por email</strong> e <strong>Senha da conta admin</strong>.
        </p>
        <form method="POST" action="{{ route('admin.wallets.send-2fa-code') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-lg border border-gray-200 text-sm font-semibold">
                Enviar codigo de seguranca por email
            </button>
        </form>
    </section>
</div>
@endsection
