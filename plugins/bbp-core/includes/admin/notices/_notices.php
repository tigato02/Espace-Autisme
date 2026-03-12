<?php
require_once __DIR__ . '/asking-for-review.php';
require_once __DIR__ . '/offer.php';
require_once __DIR__ . '/bbPress-required.php';
require_once __DIR__ . '/deactivate-other-forum-plugins.php';
require_once __DIR__ . '/class-remote-notice-client.php';
require_once __DIR__ . '/update-notice.php';
require_once __DIR__ . '/theme-compatibility.php';

// Disable notices when Pro is active
add_action('plugins_loaded', function () {
    if (
        (function_exists('forumax_is_premium') && forumax_is_premium())
        ||
        (function_exists('forumax_is_promax') && forumax_is_promax())
    ) {
        Remote_Notice_Client::disable('Forumax');
        return;
    } else {
        Remote_Notice_Client::enable('Forumax');
    }


    Remote_Notice_Client::init('Forumax', [
        'api_url' => 'https://manage.spider-themes.net/wp-json/html-notice-widget/v1/content/forumax',
    ]);
});
