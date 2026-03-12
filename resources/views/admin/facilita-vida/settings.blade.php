@extends('layouts.admin')

@section('title', 'Config FV')
@section('page_title', 'Facilita Vida - Configuracoes')

@section('content')
<form method="POST" action="{{ route('admin.facilita-vida.settings.update') }}" class="bg-white border border-gray-100 rounded-xl p-5 grid md:grid-cols-2 gap-3">
    @csrf
    @method('PUT')
    <input type="number" name="limite_doacao_dias" value="{{ old('limite_doacao_dias', $settings->limite_doacao_dias) }}" class="px-3 py-2 border rounded-lg" placeholder="Limite doacao dias" required>
    <input type="number" name="limite_estoque_baixo" value="{{ old('limite_estoque_baixo', $settings->limite_estoque_baixo) }}" class="px-3 py-2 border rounded-lg" placeholder="Limite estoque baixo" required>
    <input type="number" name="pontos_perfil_completo" value="{{ old('pontos_perfil_completo', $settings->pontos_perfil_completo) }}" class="px-3 py-2 border rounded-lg" required>
    <input type="number" name="pontos_grupo_visivel" value="{{ old('pontos_grupo_visivel', $settings->pontos_grupo_visivel) }}" class="px-3 py-2 border rounded-lg" required>
    <input type="number" name="pontos_responder_emergencia" value="{{ old('pontos_responder_emergencia', $settings->pontos_responder_emergencia) }}" class="px-3 py-2 border rounded-lg" required>
    <input type="number" name="pontos_doacao_confirmada" value="{{ old('pontos_doacao_confirmada', $settings->pontos_doacao_confirmada) }}" class="px-3 py-2 border rounded-lg" required>
    <label class="text-sm flex items-center gap-2"><input type="checkbox" name="ativar_notificacoes" value="1" {{ $settings->ativar_notificacoes ? 'checked' : '' }}> Ativar notificacoes</label>
    <label class="text-sm flex items-center gap-2"><input type="checkbox" name="ativar_teleconsulta" value="1" {{ $settings->ativar_teleconsulta ? 'checked' : '' }}> Ativar teleconsulta</label>
    <button class="md:col-span-2 px-4 py-2 bg-slate-900 text-white rounded-lg">Salvar configuracoes</button>
</form>
@endsection
