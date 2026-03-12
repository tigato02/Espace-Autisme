<?php

namespace BitApps\PiPro\src\Integrations\LatePoint;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\Pi\src\Interfaces\ActionInterface;
use BitApps\PiPro\src\Integrations\LatePoint\helper\LatePointHelper;

if (!\defined('ABSPATH')) {
    exit;
}

class LatePointAction implements ActionInterface
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function execute(): array
    {
        $executedNodeAction = $this->executeLatePointAction();

        return Utility::formatResponseData(
            $executedNodeAction['status_code'] ?? 200,
            $executedNodeAction['payload'] ?? [],
            $executedNodeAction['response'] ?? []
        );
    }

    private function executeLatePointAction()
    {
        if (!LatePointHelper::isPluginInstalled()) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('LatePoint plugin is not active.', 'bit-pi'),
            ];
        }

        $latePointServices = new LatePointService($this->nodeInfoProvider);

        $machineSlug = $this->nodeInfoProvider->getMachineSlug();

        if (!method_exists($latePointServices, $machineSlug)) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('LatePoint action not found.', 'bit-pi'),
            ];
        }

        return $latePointServices->{$machineSlug}();
    }
}
