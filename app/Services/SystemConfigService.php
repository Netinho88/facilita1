<?php

namespace App\Services;

use App\Models\FacilitaVida\FacilitaVidaSetting;

class SystemConfigService
{
    public function settings(): FacilitaVidaSetting
    {
        return FacilitaVidaSetting::query()->firstOrCreate([]);
    }

    public function update(array $payload): FacilitaVidaSetting
    {
        $settings = $this->settings();
        $settings->update($payload);
        return $settings->fresh();
    }
}
