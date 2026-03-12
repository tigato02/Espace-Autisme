<?php

if (!defined('ABSPATH')) {
    exit;
}

use BitApps\PiPro\Deps\BitApps\WPKit\Http\Router\Route;
use BitApps\PiPro\src\Integrations\FunnelKitAutomations\helper\FunnelKitAutomationsHelper;

Route::group(
    function () {
        Route::get('funnel-kit-automations/lists', [FunnelKitAutomationsHelper::class, 'getLists']);
        Route::get('funnel-kit-automations/tags', [FunnelKitAutomationsHelper::class, 'getTags']);
    }
)->middleware('nonce:admin');
