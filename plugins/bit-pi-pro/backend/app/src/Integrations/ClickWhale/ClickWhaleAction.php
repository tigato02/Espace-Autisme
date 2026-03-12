<?php

namespace BitApps\PiPro\src\Integrations\ClickWhale;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\Pi\src\Interfaces\ActionInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class ClickWhaleAction implements ActionInterface
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function execute(): array
    {
        $executedNodeAction = $this->executeClickWhaleAction();

        return Utility::formatResponseData(
            $executedNodeAction['status_code'] ?? 200,
            $executedNodeAction['payload'] ?? [],
            $executedNodeAction['response'] ?? []
        );
    }

    private function executeClickWhaleAction()
    {
        if (!\defined('CLICKWHALE_VERSION')) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('ClickWhale plugin is not active.', 'bit-pi'),
            ];
        }

        $clickWhaleService = new ClickWhaleService($this->nodeInfoProvider);
        $machineSlug = $this->nodeInfoProvider->getMachineSlug();

        if (!method_exists($clickWhaleService, $machineSlug)) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('ClickWhale action not found.', 'bit-pi'),
            ];
        }

        return $clickWhaleService->{$machineSlug}();
    }
}
