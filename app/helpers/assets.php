<?php

use App\Models\FacilitaVida\FacilitaVidaSetting;

if (!function_exists('facilita_settings')) {
    function facilita_settings(): ?FacilitaVidaSetting
    {
        try {
            return cache()->remember('facilita:settings:frontend-assets', 60, static function () {
                return FacilitaVidaSetting::query()->first();
            });
        } catch (Throwable $e) {
            return null;
        }
    }
}

if (!function_exists('frontend_asset_mode')) {
    function frontend_asset_mode(): string
    {
        $envMode = (string) env('FRONTEND_ASSET_MODE', 'hybrid');
        $fallback = in_array($envMode, ['cdn', 'hybrid', 'local'], true) ? $envMode : 'hybrid';
        $settings = facilita_settings();
        $fromDb = $settings?->frontend_asset_mode;

        if (is_string($fromDb) && in_array($fromDb, ['cdn', 'hybrid', 'local'], true)) {
            return $fromDb;
        }

        if (!filter_var(env('USE_CDN', true), FILTER_VALIDATE_BOOL)) {
            return 'local';
        }

        return $fallback;
    }
}

if (!function_exists('use_cdn_assets')) {
    function use_cdn_assets(): bool
    {
        $useCdn = filter_var(env('USE_CDN', true), FILTER_VALIDATE_BOOL);
        $settings = facilita_settings();
        $dbAllowsCdn = $settings?->use_cdn_assets;
        $dbAllowsCdn = is_bool($dbAllowsCdn) ? $dbAllowsCdn : true;

        return $useCdn && $dbAllowsCdn && frontend_asset_mode() !== 'local';
    }
}

if (!function_exists('frontend_asset_preload_enabled')) {
    function frontend_asset_preload_enabled(): bool
    {
        $envEnabled = filter_var(env('ENABLE_ASSET_PRELOAD', true), FILTER_VALIDATE_BOOL);
        $settings = facilita_settings();
        $dbEnabled = $settings?->enable_asset_preload;
        $dbEnabled = is_bool($dbEnabled) ? $dbEnabled : true;

        return $envEnabled && $dbEnabled;
    }
}

if (!function_exists('frontend_service_worker_enabled')) {
    function frontend_service_worker_enabled(): bool
    {
        $envEnabled = filter_var(env('ENABLE_SERVICE_WORKER', true), FILTER_VALIDATE_BOOL);
        $settings = facilita_settings();
        $dbEnabled = $settings?->enable_service_worker;
        $dbEnabled = is_bool($dbEnabled) ? $dbEnabled : true;

        return $envEnabled && $dbEnabled;
    }
}

if (!function_exists('asset_versioned')) {
    function asset_versioned(string $path): string
    {
        $normalized = '/'.ltrim($path, '/');
        $manifestPath = public_path('mix-manifest.json');

        if (is_file($manifestPath)) {
            $manifest = json_decode((string) file_get_contents($manifestPath), true);
            if (is_array($manifest) && isset($manifest[$normalized])) {
                return asset(ltrim($manifest[$normalized], '/'));
            }
        }

        return asset(ltrim($path, '/'));
    }
}

if (!function_exists('asset_cdn')) {
    function asset_cdn(string $cdn, string $local): string
    {
        if (use_cdn_assets()) {
            return $cdn;
        }

        return asset_versioned($local);
    }
}
