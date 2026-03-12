<?php

namespace BitApps\PiPro\src\Integrations\BitSocial;

// Prevent direct script access
if (!\defined('ABSPATH')) {
    exit;
}

use BitApps\Pi\Services\FlowService;
use BitApps\Pi\src\Integrations\IntegrationHelper;

final class BitSocialTrigger
{
    public static function facebookPostPublish($postData, $response)
    {
        return self::execute('facebookPostPublish', $postData, $response);
    }

    public static function linkedinPostPublish($postData, $response)
    {
        return self::execute('linkedinPostPublish', $postData, $response);
    }

    public static function discordPostPublish($postData, $response)
    {
        return self::execute('discordPostPublish', $postData, $response);
    }

    public static function instagramPostPublish($postData, $response)
    {
        return self::execute('instagramPostPublish', $postData, $response);
    }

    public static function pinterestPostPublish($postData, $response)
    {
        return self::execute('pinterestPostPublish', $postData, $response);
    }

    public static function threadsPostPublish($postData, $response)
    {
        return self::execute('threadsPostPublish', $postData, $response);
    }

    public static function tumblrPostPublish($postData, $response)
    {
        return self::execute('tumblrPostPublish', $postData, $response);
    }

    public static function twitterPostPublish($postData, $response)
    {
        return self::execute('twitterPostPublish', $postData, $response);
    }

    public static function googleBusinessProfilePostPublish($postData, $response)
    {
        return self::execute('googleBusinessProfilePostPublish', $postData, $response);
    }

    public static function tiktokPostPublish($postData, $response)
    {
        return self::execute('tiktokPostPublish', $postData, $response);
    }

    public static function blueskyPostPublish($postData, $response)
    {
        return self::execute('blueskyPostPublish', $postData, $response);
    }

    public static function telegramPostPublish($postData, $response)
    {
        return self::execute('telegramPostPublish', $postData, $response);
    }

    public static function linePostPublish($postData, $response)
    {
        return self::execute('linePostPublish', $postData, $response);
    }

    public static function postPublishAnyPlatform($postData)
    {
        return self::execute('postPublishAnyPlatform', $postData);
    }

    private static function execute($machineSlug, $postData, $response = null)
    {
        $data = ['post_data' => $postData, 'response' => $response];

        $flows = FlowService::exists('bitSocial', $machineSlug);

        if (!$flows) {
            return;
        }

        IntegrationHelper::handleFlowForForm($flows, $data);
    }
}
