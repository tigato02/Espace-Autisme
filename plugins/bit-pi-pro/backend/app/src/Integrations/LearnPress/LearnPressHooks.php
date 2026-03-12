<?php

namespace BitApps\PiPro\src\Integrations\LearnPress;

use BitApps\Pi\src\Integrations\HookRegisterInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class LearnPressHooks implements HookRegisterInterface
{
    public function register(): array
    {
        return [
            'userEnrolledInCourse' => [
                'hook'          => 'learnpress/user/course-enrolled',
                'callback'      => [LearnPressTrigger::class, 'userEnrolledInCourse'],
                'accepted_args' => 3,
            ],
            'userCompletedCourse' => [
                'hook'          => 'learn-press/user-course-finished',
                'callback'      => [LearnPressTrigger::class, 'userCompletedCourse'],
                'accepted_args' => 2,
            ],
            'userCompletedLesson' => [
                'hook'          => 'learn-press/user-completed-lesson',
                'callback'      => [LearnPressTrigger::class, 'userCompletedLesson'],
                'accepted_args' => 3,
            ],
        ];
    }
}
