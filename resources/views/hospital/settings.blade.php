@extends('layouts.hospital')

@section('title', 'Configuracoes')

@section('content')
<h1 class="text-2xl font-black mb-4">Configuracoes do Hospital</h1>

<form method="POST" action="{{ route('hospital.settings.update') }}" enctype="multipart/form-data" class="bg-white border border-slate-200 rounded-xl p-5 grid md:grid-cols-2 gap-3">
    @csrf
    @method('PUT')
    <input name="horario_funcionamento" value="{{ old('horario_funcionamento', $hospital->horario_funcionamento) }}" placeholder="Horario de funcionamento" class="px-3 py-2 border rounded-lg md:col-span-2">
    <label class="inline-flex items-center gap-2"><input type="checkbox" name="atendimento_24h" value="1" @checked(old('atendimento_24h', $hospital->atendimento_24h))> Atendimento 24h</label>
    <label class="inline-flex items-center gap-2"><input type="checkbox" name="aceita_seguro" value="1" @checked(old('aceita_seguro', $hospital->aceita_seguro))> Aceita seguro</label>
    <label class="inline-flex items-center gap-2"><input type="checkbox" name="teleconsulta_ativa" value="1" @checked(old('teleconsulta_ativa', $hospital->teleconsulta_ativa))> Teleconsulta ativa</label>
    <input type="number" step="0.01" min="0" name="teleconsulta_preco" value="{{ old('teleconsulta_preco', $hospital->teleconsulta_preco) }}" placeholder="Preco teleconsulta (AOA)" class="px-3 py-2 border rounded-lg">
    <input type="number" min="10" max="240" name="teleconsulta_duracao_minutos" value="{{ old('teleconsulta_duracao_minutos', $hospital->teleconsulta_duracao_minutos) }}" placeholder="Duracao padrao (min)" class="px-3 py-2 border rounded-lg">
    <input type="text" name="teleconsulta_video_provider" value="{{ old('teleconsulta_video_provider', $hospital->teleconsulta_video_provider) }}" placeholder="Provider video (ex: jitsi)" class="px-3 py-2 border rounded-lg">
    <textarea name="descricao_institucional" rows="4" class="px-3 py-2 border rounded-lg md:col-span-2" placeholder="Descricao institucional">{{ old('descricao_institucional', $hospital->descricao_institucional) }}</textarea>
    <div>
        <label class="text-sm font-medium">Foto de capa</label>
        <input type="file" name="foto_capa" class="mt-1 block w-full px-3 py-2 border rounded-lg">
    </div>
    <div>
        <label class="text-sm font-medium">Logotipo</label>
        <input type="file" name="logotipo" class="mt-1 block w-full px-3 py-2 border rounded-lg">
    </div>
    <button class="px-4 py-2 bg-slate-900 text-white rounded-lg md:col-span-2">Salvar Configuracoes</button>
</form>
@endsection
