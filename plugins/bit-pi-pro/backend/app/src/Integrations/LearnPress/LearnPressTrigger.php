<?php

namespace BitApps\PiPro\src\Integrations\LearnPress;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\Services\FlowService;
use BitApps\Pi\src\Integrations\IntegrationHelper;

// Prevent direct script access
if (!\defined('ABSPATH')) {
    exit;
}

final class LearnPressTrigger
{
    public static function userEnrolledInCourse($orderId, $courseId, $userId)
    {
        if (empty($userId) || empty($courseId) || empty($orderId)) {
            return;
        }

        $data = [
            'user_id'    => $userId,
            'order_id'   => $orderId,
            'course_id'  => $courseId,
            'user'       => Utility::getUserInfo($userId),
            'course'     => get_post($courseId),
            'course_url' => get_permalink($courseId),
        ];

        self::execute(__FUNCTION__, $data);
    }

    public static function userCompletedCourse($courseId, $userId)
    {
        if (empty($userId) || empty($courseId)) {
            return;
        }

        $data = [
            'user_id'    => $userId,
            'course_id'  => $courseId,
            'user'       => Utility::getUserInfo($userId),
            'course'     => get_post($courseId),
            'course_url' => get_permalink($courseId),
        ];

        self::execute(__FUNCTION__, $data);
    }

    public static function userCompletedLesson($lessonId, $courseId, $userId)
    {
        if (empty($userId) || empty($courseId) || empty($lessonId)) {
            return;
        }

        $data = [
            'user_id'    => $userId,
            'course_id'  => $courseId,
            'lesson_id'  => $lessonId,
            'user'       => Utility::getUserInfo($userId),
            'course'     => get_post($courseId),
            'lesson'     => get_post($lessonId),
            'course_url' => get_permalink($courseId),
            'lesson_url' => get_permalink($lessonId),
        ];

        self::execute(__FUNCTION__, $data);
    }

    /**
     * Execute the trigger.
     *
     * @param string $machineSlug
     * @param array  $data
     */
    private static function execute($machineSlug, $data)
    {
        $flows = FlowService::exists('LearnPress', $machineSlug);

        if (!$flows) {
            return;
        }

        IntegrationHelper::handleFlowForForm($flows, $data);
    }
}
