<?php

namespace BitApps\PiPro\src\Integrations\LearnDashAchievements;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\Pi\src\Interfaces\ActionInterface;
use BitApps\PiPro\src\Integrations\LearnDashAchievements\helper\LearnDashAchievementsHelper;

if (!\defined('ABSPATH')) {
    exit;
}


class LearnDashAchievementsAction implements ActionInterface
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function execute(): array
    {
        $executedNodeAction = $this->executeLearnDashAchievementsAction();

        return Utility::formatResponseData(
            $executedNodeAction['status_code'] ?? 200,
            $executedNodeAction['payload'] ?? [],
            $executedNodeAction['response'] ?? []
        );
    }

    private function executeLearnDashAchievementsAction()
    {
        if (!LearnDashAchievementsHelper::isPluginInstalled()) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('LearnDash or LearnDash Achievements plugin is not installed or activated.', 'bit-pi'),
            ];
        }
        $learnDashAchievementsService = new LearnDashAchievementsService($this->nodeInfoProvider);

        $machineSlug = $this->nodeInfoProvider->getMachineSlug();

        if (!method_exists($learnDashAchievementsService, $machineSlug)) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('LearnDash Achievements action not found.', 'bit-pi'),
            ];
        }

        return $learnDashAchievementsService->{$machineSlug}();
    }
}
