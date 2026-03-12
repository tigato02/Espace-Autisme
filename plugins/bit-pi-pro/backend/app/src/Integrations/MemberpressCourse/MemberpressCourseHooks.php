<?php

namespace BitApps\PiPro\src\Integrations\MemberpressCourse;

use BitApps\Pi\src\Integrations\HookRegisterInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class MemberpressCourseHooks implements HookRegisterInterface
{
    public function register(): array
    {
        return [
            'courseCompleted' => [
                'hook'     => 'mpcs_completed_course',
                'callback' => [MemberpressCourseTrigger::class, 'courseCompleted'],
            ],
            'lessonCompleted' => [
                'hook'     => 'mpcs_completed_lesson',
                'callback' => [MemberpressCourseTrigger::class, 'lessonCompleted'],
            ],
            'sectionCompleted' => [
                'hook'     => 'mpcs_completed_section',
                'callback' => [MemberpressCourseTrigger::class, 'sectionCompleted'],
            ],
        ];
    }
}
