<?php

namespace BitApps\PiPro\src\Integrations\TutorLms;

use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\Pi\src\Interfaces\ActionInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class TutorLmsAction implements ActionInterface
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function execute(): array
    {
        return $this->executeTutorLmsAction() ?? [];
    }

    private function executeTutorLmsAction()
    {
        $machineSlug = $this->nodeInfoProvider->getMachineSlug();

        $tutorLmsService = new TutorLmsServices($this->nodeInfoProvider);

        switch ($machineSlug) {
            case 'enrollUserInCourse':
                return $tutorLmsService->enrollUserInCourse();

            case 'unenrollUserFromCourse':
                return $tutorLmsService->unenrollUserFromCourse();

            case 'markCourseComplete':
                return $tutorLmsService->markCourseComplete();

            case 'listEnrolledUsers':
                return $tutorLmsService->listEnrolledUsers();

            case 'markLessonComplete':
                return $tutorLmsService->markLessonComplete();

            case 'resetUserCourseProgress':
                return $tutorLmsService->resetUserCourseProgress();

            default:
                return [
                    'status'  => 'error',
                    'message' => 'Invalid action specified',
                    'output'  => [],
                    'input'   => []
                ];
        }
    }
}
