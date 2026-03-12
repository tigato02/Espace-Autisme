<?php

namespace BitApps\PiPro\src\Integrations\MemberpressCourse;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\Services\FlowService;
use BitApps\Pi\src\Integrations\IntegrationHelper;

if (!\defined('ABSPATH')) {
    exit;
}

class MemberpressCourseTrigger
{
    public static function courseCompleted($data)
    {
        if (empty($data->course_id) || empty($data->user_id)) {
            return;
        }

        $finalData = [
            'data'   => $data,
            'user'   => Utility::getUserInfo($data->user_id),
            'course' => self::getPostData($data->course_id, 'course'),
        ];

        self::execute($finalData, __FUNCTION__);
    }

    public static function lessonCompleted($data)
    {
        if (empty($data->course_id) || empty($data->user_id) || empty($data->lesson_id)) {
            return;
        }

        $finalData = [
            'data'   => $data,
            'user'   => Utility::getUserInfo($data->user_id),
            'course' => self::getPostData($data->course_id, 'course'),
            'lesson' => self::getPostData($data->lesson_id, 'lesson'),
        ];

        self::execute($finalData, __FUNCTION__);
    }

    public static function sectionCompleted($data)
    {
        if (empty($data->course_id) || empty($data->user_id) || empty($data->lesson_id)) {
            return;
        }

        $finalData = [
            'data'   => $data,
            'user'   => Utility::getUserInfo($data->user_id),
            'course' => self::getPostData($data->course_id, 'course'),
            'lesson' => self::getPostData($data->lesson_id, 'lesson'),
        ];

        self::execute($finalData, __FUNCTION__);
    }

    private static function execute($formData, $machineSlug)
    {
        $flows = FlowService::exists('MemberpressCourse', $machineSlug);

        if (!$flows) {
            return;
        }

        IntegrationHelper::handleFlowForForm($flows, $formData);
    }

    private static function getPostData($postId, $prefix)
    {
        return [
            "{$prefix}_id"       => $postId,
            "{$prefix}_title"    => get_the_title($postId),
            "{$prefix}_date"     => get_the_date('', $postId),
            "{$prefix}_modified" => get_the_modified_date('', $postId),
            "{$prefix}_meta"     => get_post_meta($postId),
            "{$prefix}_url"      => get_permalink($postId),
            "{$prefix}_image"    => get_the_post_thumbnail_url($postId),
        ];
    }
}
