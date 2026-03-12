<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SystemConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SystemSettingsController extends Controller
{
    public function __construct(private SystemConfigService $configService)
    {
    }

    public function edit(): View
    {
        return view('admin.system-settings', [
            'settings' => $this->configService->settings(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'frontend_asset_mode' => ['required', 'in:cdn,hybrid,local'],
            'use_cdn_assets' => ['nullable', 'boolean'],
            'enable_service_worker' => ['nullable', 'boolean'],
            'enable_asset_preload' => ['nullable', 'boolean'],
        ]);

        $validated['use_cdn_assets'] = $request->boolean('use_cdn_assets');
        $validated['enable_service_worker'] = $request->boolean('enable_service_worker');
        $validated['enable_asset_preload'] = $request->boolean('enable_asset_preload');

        $this->configService->update($validated);
        cache()->forget('facilita:settings:frontend-assets');

        return back()->with('status', 'Configuracoes de frontend atualizadas.');
    }
}
