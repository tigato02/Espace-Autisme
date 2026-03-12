<?php

if (!defined('ABSPATH')) {
    exit;
}

use BitApps\PiPro\Deps\BitApps\WPKit\Http\Router\Route;
use BitApps\PiPro\src\Integrations\Forminator\ForminatorTrigger;

Route::group(
    function () {
        Route::get('forminator/get-forms', [ForminatorTrigger::class, 'getForms']);
        Route::get('forminator/get-polls', [ForminatorTrigger::class, 'getPolls']);
        Route::get('forminator/get-quizzes', [ForminatorTrigger::class, 'getQuizzes']);
    }
)->middleware('nonce:admin');
