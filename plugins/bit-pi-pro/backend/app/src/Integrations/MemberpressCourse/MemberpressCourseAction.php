<?php

namespace BitApps\PiPro\src\Integrations\MemberpressCourse;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\Pi\src\Interfaces\ActionInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class MemberpressCourseAction implements ActionInterface
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function execute(): array
    {
        $executedNodeAction = $this->executeMemberpressCourseAction();

        return Utility::formatResponseData(
            $executedNodeAction['status_code'] ?? 200,
            $executedNodeAction['payload'] ?? [],
            $executedNodeAction['response'] ?? []
        );
    }

    private function executeMemberpressCourseAction()
    {
        if (!\in_array('memberpress-courses/main.php', apply_filters('active_plugins', get_option('active_plugins'))) || !class_exists('MeprCtrlFactory')) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('MemberPress Courses plugin is not active.', 'bit-pi'),
            ];
        }

        $memberpressCourseService = new MemberpressCourseService($this->nodeInfoProvider);
        $machineSlug = $this->nodeInfoProvider->getMachineSlug();

        if (!method_exists($memberpressCourseService, $machineSlug)) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('MemberPress Courses action not found.', 'bit-pi'),
            ];
        }

        return $memberpressCourseService->{$machineSlug}();
    }
}
