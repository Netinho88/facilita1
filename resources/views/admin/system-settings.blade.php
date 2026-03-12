@extends('layouts.admin')

@section('title', 'System Settings')
@section('page_title', 'Sistema - Frontend Assets')

@section('content')
    <div class="max-w-4xl space-y-5">
        <div class="rounded-xl border border-orange-100 bg-orange-50 px-4 py-3 text-sm text-orange-800">
            Modo hibrido carrega CDN primeiro e aplica fallback local automatico.
        </div>

        <form method="POST" action="{{ route('admin.settings.system.update') }}" class="bg-white border border-gray-100 rounded-xl p-5 grid gap-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Modo de assets</label>
                <select name="frontend_asset_mode" class="w-full px-3 py-2 border rounded-lg">
                    <option value="hybrid" {{ old('frontend_asset_mode', $settings->frontend_asset_mode ?? 'hybrid') === 'hybrid' ? 'selected' : '' }}>
                        Hibrido (CDN + fallback local)
                    </option>
                    <option value="cdn" {{ old('frontend_asset_mode', $settings->frontend_asset_mode ?? 'hybrid') === 'cdn' ? 'selected' : '' }}>
                        CDN prioritario
                    </option>
                    <option value="local" {{ old('frontend_asset_mode', $settings->frontend_asset_mode ?? 'hybrid') === 'local' ? 'selected' : '' }}>
                        Somente local
                    </option>
                </select>
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="use_cdn_assets" value="1" {{ old('use_cdn_assets', $settings->use_cdn_assets ?? true) ? 'checked' : '' }}>
                Permitir uso de CDN quando modo suportar
            </label>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="enable_service_worker" value="1" {{ old('enable_service_worker', $settings->enable_service_worker ?? true) ? 'checked' : '' }}>
                Ativar service worker para cache offline parcial
            </label>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="enable_asset_preload" value="1" {{ old('enable_asset_preload', $settings->enable_asset_preload ?? true) ? 'checked' : '' }}>
                Ativar preload de assets locais criticos
            </label>

            <div class="pt-2">
                <button class="px-4 py-2 bg-slate-900 text-white rounded-lg">Salvar</button>
            </div>
        </form>
    </div>
@endsection
