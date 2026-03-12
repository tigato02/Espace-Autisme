<?php

namespace BitApps\PiPro\src\Integrations\TeamsForWoocommerceMemberships;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\Pi\src\Interfaces\ActionInterface;
use BitApps\PiPro\src\Integrations\TeamsForWoocommerceMemberships\helper\TeamsForWoocommerceMembershipsHelper;

if (!\defined('ABSPATH')) {
    exit;
}

class TeamsForWoocommerceMembershipsAction implements ActionInterface
{
    private NodeInfoProvider $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function execute(): array
    {
        $executedNodeAction = $this->executeTeamsForWoocommerceMembershipsAction();

        return Utility::formatResponseData(
            $executedNodeAction['status_code'] ?? 200,
            $executedNodeAction['payload'] ?? [],
            $executedNodeAction['response'] ?? []
        );
    }

    private function executeTeamsForWoocommerceMembershipsAction()
    {
        if (!TeamsForWoocommerceMembershipsHelper::isPluginInstalled()) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('Teams for WooCommerce Memberships plugin is not active.', 'bit-pi'),
            ];
        }

        $teamsForWoocommerceMembershipsService = new TeamsForWoocommerceMembershipsService($this->nodeInfoProvider);

        $machineSlug = $this->nodeInfoProvider->getMachineSlug();

        if (!method_exists($teamsForWoocommerceMembershipsService, $machineSlug)) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('Teams for WooCommerce Memberships action not found.', 'bit-pi'),
            ];
        }

        return $teamsForWoocommerceMembershipsService->{$machineSlug}();
    }
}
