<?php

namespace BitApps\PiPro\src\Integrations\AcademyLms;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\Pi\src\Interfaces\ActionInterface;

if (!\defined('ABSPATH')) {
    exit;
}


class AcademyLmsAction implements ActionInterface
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function execute(): array
    {
        $executedNodeAction = $this->executeAcademyLmsAction();

        return Utility::formatResponseData(
            $executedNodeAction['status_code'] ?? 200,
            $executedNodeAction['payload'] ?? [],
            $executedNodeAction['response'] ?? []
        );
    }

    private function executeAcademyLmsAction()
    {
        if (!class_exists('Academy')) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('Academy LMS plugin is not active.', 'bit-pi'),
            ];
        }

        $academyLmsService = new AcademyLmsService($this->nodeInfoProvider);

        $machineSlug = $this->nodeInfoProvider->getMachineSlug();

        if (!method_exists($academyLmsService, $machineSlug)) {
            return [
                'status_code' => 400,
                'payload'     => [],
                'response'    => __('Academy LMS action not found.', 'bit-pi'),
            ];
        }

        return $academyLmsService->{$machineSlug}();
    }
}
