<?php

use BitApps\PiPro\Deps\BitApps\WPKit\Http\Router\Route;
use BitApps\PiPro\src\Integrations\TeamsForWoocommerceMemberships\TeamsForWoocommerceMembershipsTrigger;

if (!defined('ABSPATH')) {
    exit;
}

Route::group(
    function () {
        Route::get('teams-for-woocommerce-memberships/teams', [TeamsForWoocommerceMembershipsTrigger::class, 'getAllTeams']);
        Route::get('teams-for-woocommerce-memberships/member-roles', [TeamsForWoocommerceMembershipsTrigger::class, 'getTeamMemberRoles']);
    }
)->middleware('nonce:admin');
