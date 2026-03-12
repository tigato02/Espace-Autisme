<?php

namespace BitApps\PiPro\src\Integrations\AdvancedCoupons;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\Pi\src\Interfaces\ActionInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class AdvancedCouponsAction implements ActionInterface
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function execute(): array
    {
        $executedNodeAction = $this->executeAdvancedCouponsAction();

        return Utility::formatResponseData(
            $executedNodeAction['status_code'] ?? 200,
            $executedNodeAction['payload'] ?? [],
            $executedNodeAction['response'] ?? []
        );
    }

    private function executeAdvancedCouponsAction()
    {
        if (!class_exists('ACFWF')) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('Advanced Coupons plugin is not active.', 'bit-pi'),
            ];
        }

        $advancedCouponsService = new AdvancedCouponsService($this->nodeInfoProvider);

        $machineSlug = $this->nodeInfoProvider->getMachineSlug();

        if (!method_exists($advancedCouponsService, $machineSlug)) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('Advanced Coupons action not found.', 'bit-pi'),
            ];
        }

        return $advancedCouponsService->{$machineSlug}();
    }
}
