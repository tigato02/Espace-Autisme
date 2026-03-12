<?php

if (!defined('ABSPATH')) {
    exit;
}

use BitApps\PiPro\Deps\BitApps\WPKit\Http\Router\Route;
use BitApps\PiPro\src\Integrations\LearnDashAchievements\helper\LearnDashAchievementsHelper;

Route::group(
    function () {
        Route::get('get_all_learndash_achievements', [LearnDashAchievementsHelper::class, 'getAchievements']);
    }
)->middleware('nonce:admin');
