@extends('layouts.admin')

@section('title', 'Auditoria Geral')
@section('page_title', 'Auditoria Geral')

@section('content')
<div class="max-w-lg">
    @if (session('status'))
        <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h2 class="text-lg font-bold text-gray-900">Desbloquear Auditoria</h2>
        <p class="text-sm text-gray-500 mt-1">Informe o PIN/senha do admin para visualizar os logs globais.</p>

        <form method="POST" action="{{ route('admin.audit.unlock') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">PIN/Senha do admin</label>
                <input
                    type="password"
                    name="admin_password"
                    class="mt-1 block w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-gray-50"
                    required
                >
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-black transition-colors">
                Desbloquear
            </button>
        </form>
    </div>
</div>
@endsection
