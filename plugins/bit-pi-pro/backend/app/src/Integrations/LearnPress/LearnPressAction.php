<?php

namespace BitApps\PiPro\src\Integrations\LearnPress;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\Pi\src\Interfaces\ActionInterface;

if (!\defined('ABSPATH')) {
    exit;
}


class LearnPressAction implements ActionInterface
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function execute(): array
    {
        $executedNodeAction = $this->executeLearnPressAction();

        return Utility::formatResponseData(
            $executedNodeAction['status_code'] ?? 200,
            $executedNodeAction['payload'] ?? [],
            $executedNodeAction['response'] ?? []
        );
    }

    private function executeLearnPressAction()
    {
        if (!class_exists('LearnPress')) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('LearnPress plugin is not active.', 'bit-pi'),
            ];
        }

        $learnPressService = new LearnPressService($this->nodeInfoProvider);

        $machineSlug = $this->nodeInfoProvider->getMachineSlug();

        if (!method_exists($learnPressService, $machineSlug)) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('LearnPress action not found.', 'bit-pi'),
            ];
        }

        return $learnPressService->{$machineSlug}();
    }
}
