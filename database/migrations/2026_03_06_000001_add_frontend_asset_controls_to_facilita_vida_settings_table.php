<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFrontendAssetControlsToFacilitaVidaSettingsTable extends Migration
{
    public function up()
    {
        Schema::table('facilita_vida_settings', function (Blueprint $table) {
            $table->string('frontend_asset_mode', 20)->default('hybrid')->after('ativar_teleconsulta');
            $table->boolean('use_cdn_assets')->default(true)->after('frontend_asset_mode');
            $table->boolean('enable_service_worker')->default(true)->after('use_cdn_assets');
            $table->boolean('enable_asset_preload')->default(true)->after('enable_service_worker');
        });
    }

    public function down()
    {
        Schema::table('facilita_vida_settings', function (Blueprint $table) {
            $table->dropColumn([
                'frontend_asset_mode',
                'use_cdn_assets',
                'enable_service_worker',
                'enable_asset_preload',
            ]);
        });
    }
}
