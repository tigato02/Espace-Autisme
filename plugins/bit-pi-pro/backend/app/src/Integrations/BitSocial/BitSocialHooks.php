<?php

namespace BitApps\PiPro\src\Integrations\BitSocial;

use BitApps\Pi\src\Integrations\HookRegisterInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class BitSocialHooks implements HookRegisterInterface
{
    public function register(): array
    {
        return [
            'facebookPostPublish' => [
                'hook'          => 'bit_social_facebook_post_publish',
                'callback'      => [BitSocialTrigger::class, 'facebookPostPublish'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'linkedinPostPublish' => [
                'hook'          => 'bit_social_linkedin_post_publish',
                'callback'      => [BitSocialTrigger::class, 'linkedinPostPublish'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'discordPostPublish' => [
                'hook'          => 'bit_social_discord_post_publish',
                'callback'      => [BitSocialTrigger::class, 'discordPostPublish'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'instagramPostPublish' => [
                'hook'          => 'bit_social_instagram_post_publish',
                'callback'      => [BitSocialTrigger::class, 'instagramPostPublish'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'pinterestPostPublish' => [
                'hook'          => 'bit_social_pinterest_post_publish',
                'callback'      => [BitSocialTrigger::class, 'pinterestPostPublish'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'threadsPostPublish' => [
                'hook'          => 'bit_social_threads_post_publish',
                'callback'      => [BitSocialTrigger::class, 'threadsPostPublish'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'tumblrPostPublish' => [
                'hook'          => 'bit_social_tumblr_post_publish',
                'callback'      => [BitSocialTrigger::class, 'tumblrPostPublish'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'twitterPostPublish' => [
                'hook'          => 'bit_social_twitter_post_publish',
                'callback'      => [BitSocialTrigger::class, 'twitterPostPublish'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'googleBusinessProfilePostPublish' => [
                'hook'          => 'bit_social_google_business_profile_post_publish',
                'callback'      => [BitSocialTrigger::class, 'googleBusinessProfilePostPublish'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'tiktokPostPublish' => [
                'hook'          => 'bit_social_tiktok_post_publish',
                'callback'      => [BitSocialTrigger::class, 'tiktokPostPublish'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'blueskyPostPublish' => [
                'hook'          => 'bit_social_bluesky_post_publish',
                'callback'      => [BitSocialTrigger::class, 'blueskyPostPublish'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'telegramPostPublish' => [
                'hook'          => 'bit_social_telegram_post_publish',
                'callback'      => [BitSocialTrigger::class, 'telegramPostPublish'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'linePostPublish' => [
                'hook'          => 'bit_social_line_post_publish',
                'callback'      => [BitSocialTrigger::class, 'linePostPublish'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'postPublishAnyPlatform' => [
                'hook'          => 'bit_social_all_platforms_post_publish',
                'callback'      => [BitSocialTrigger::class, 'postPublishAnyPlatform'],
                'priority'      => 10,
                'accepted_args' => 1,
            ],
        ];
    }
}
