<?php

namespace BitApps\PiPro\src\Integrations\FunnelKitAutomations;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\Pi\src\Interfaces\ActionInterface;
use BitApps\PiPro\src\Integrations\FunnelKitAutomations\helper\FunnelKitAutomationsHelper;

if (!\defined('ABSPATH')) {
    exit;
}


class FunnelKitAutomationsAction implements ActionInterface
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function execute(): array
    {
        $executedNodeAction = $this->executeFunnelKitAutomationsAction();

        return Utility::formatResponseData(
            $executedNodeAction['status_code'] ?? 200,
            $executedNodeAction['payload'] ?? [],
            $executedNodeAction['response'] ?? []
        );
    }

    private function executeFunnelKitAutomationsAction()
    {
        if (!FunnelKitAutomationsHelper::isPluginInstalled()) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('FunnelKit Automations plugin is not active.', 'bit-pi'),
            ];
        }

        $funnelKitAutomationsService = new FunnelKitAutomationsService($this->nodeInfoProvider);

        $machineSlug = $this->nodeInfoProvider->getMachineSlug();

        if (!method_exists($funnelKitAutomationsService, $machineSlug)) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('FunnelKit Automations action not found.', 'bit-pi'),
            ];
        }

        return $funnelKitAutomationsService->{$machineSlug}();
    }
}
