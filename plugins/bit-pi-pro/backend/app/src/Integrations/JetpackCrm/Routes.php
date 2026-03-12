<?php

if (!defined('ABSPATH')) {
    exit;
}

use BitApps\PiPro\Deps\BitApps\WPKit\Http\Router\Route;
use BitApps\PiPro\src\Integrations\JetpackCrm\helper\JetpackCrmHelper;

Route::group(
    function () {
        Route::get('jetpackCrm/tags', [JetpackCrmHelper::class, 'getTags']);
        Route::get('jetpackCrm/fields/contact/custom', [JetpackCrmHelper::class, 'getContactCustomFields']);
    }
)->middleware('nonce:admin');
