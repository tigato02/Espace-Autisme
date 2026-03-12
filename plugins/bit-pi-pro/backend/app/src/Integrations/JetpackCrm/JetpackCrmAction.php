<?php

namespace BitApps\PiPro\src\Integrations\JetpackCrm;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\Pi\src\Interfaces\ActionInterface;
use BitApps\PiPro\src\Integrations\JetpackCrm\helper\JetpackCrmHelper;

if (!\defined('ABSPATH')) {
    exit;
}


class JetpackCrmAction implements ActionInterface
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function execute(): array
    {
        $executedNodeAction = $this->executeJetpackCrmAction();

        return Utility::formatResponseData(
            $executedNodeAction['status_code'] ?? 200,
            $executedNodeAction['payload'] ?? [],
            $executedNodeAction['response'] ?? []
        );
    }

    private function executeJetpackCrmAction()
    {
        if (!JetpackCrmHelper::isPluginInstalled()) {
            return [
                'response'    => __('Jetpack CRM plugin is not installed.', 'bit-pi'),
                'payload'     => [],
                'status_code' => 400,
            ];
        }

        $jetpackCrmService = new JetpackCrmService($this->nodeInfoProvider);

        $machineSlug = $this->nodeInfoProvider->getMachineSlug();

        if (!method_exists($jetpackCrmService, $machineSlug)) {
            return [
                'response'    => __('Jetpack CRM action not found.', 'bit-pi'),
                'payload'     => [],
                'status_code' => 400,
            ];
        }

        return $jetpackCrmService->{$machineSlug}();
    }
}
