<?php

namespace BitApps\PiPro\src\Integrations\ConvertPro;

use BitApps\Pi\Services\FlowService;
use BitApps\Pi\src\Integrations\IntegrationHelper;

// Prevent direct script access
if (!\defined('ABSPATH')) {
    exit;
}

final class ConvertProTrigger
{
    public static function handleConvertProSubmit($response, $postData)
    {
        if (empty($response) || empty($postData['style_id'])) {
            return;
        }

        $flows = FlowService::exists('convertPro', 'formSubmit');

        if (empty($flows)) {
            return;
        }


        $data = [
            'form_id'   => (int) $postData['style_id'],
            'response'  => $response,
            'form_data' => $postData,
        ];

        IntegrationHelper::handleFlowForForm($flows, $data);
    }
}
