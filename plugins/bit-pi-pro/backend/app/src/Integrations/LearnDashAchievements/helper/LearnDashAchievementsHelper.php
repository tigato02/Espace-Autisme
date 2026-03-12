<?php

namespace BitApps\PiPro\src\Integrations\LearnDashAchievements\helper;

// Prevent direct script access
if (!\defined('ABSPATH')) {
    exit;
}


use BitApps\PiPro\Deps\BitApps\WPKit\Http\Response;
use BitApps\PiPro\Deps\BitApps\WPValidator\Validator;

final class LearnDashAchievementsHelper
{
    public static function getAchievements()
    {
        if (!self::isPluginInstalled()) {
            return Response::error(__('LearnDash or LearnDash Achievements plugin is not installed or activated.', 'bit-pi'));
        }



        $achievements = get_posts(
            [
                'post_type'      => 'ld-achievement',
                'post_status'    => ['publish'],
                'orderby'        => 'post_title',
                'order'          => 'ASC',
                'posts_per_page' => -1,
            ]
        );

        $allAchievements = array_map(
            function ($achievement) {
                return [
                    'value' => $achievement->ID,
                    'label' => $achievement->post_title
                ];
            },
            $achievements
        );

        return Response::success($allAchievements);
    }

    /**
     * Check if LearnDash and LearnDash Achievements plugins are installed.
     *
     * @return bool
     */
    public static function isPluginInstalled()
    {
        return class_exists('SFWD_LMS') && class_exists('\LearnDash_Achievements');
    }

    /**
     * Validate field map.
     *
     * @param array $fieldMappings
     * @param array $validationRules
     * @param null|array $payload
     *
     * @return null|array
     */
    public static function validateFieldMap($fieldMappings, $validationRules, $payload = null)
    {
        $validator = new Validator();
        $validation = $validator->make($fieldMappings, $validationRules);

        if ($validation->fails()) {
            return [
                'response'    => $validation->errors(),
                'payload'     => $payload ?? $fieldMappings,
                'status_code' => 400
            ];
        }
    }
}
