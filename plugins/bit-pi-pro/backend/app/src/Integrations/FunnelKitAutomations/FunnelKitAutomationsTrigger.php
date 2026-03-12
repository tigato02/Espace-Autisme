<?php

namespace BitApps\PiPro\src\Integrations\FunnelKitAutomations;

use BitApps\Pi\Services\FlowService;
use BitApps\Pi\src\Integrations\IntegrationHelper;
use BitApps\PiPro\src\Integrations\FunnelKitAutomations\helper\FunnelKitAutomationsHelper;

// Prevent direct script access
if (!\defined('ABSPATH')) {
    exit;
}

final class FunnelKitAutomationsTrigger
{
    public static function contactAddedToList($lists, $contactInstance)
    {
        self::execute(__FUNCTION__, $contactInstance);
    }

    public static function contactRemovedFromList($lists, $contactInstance)
    {
        self::execute(__FUNCTION__, $contactInstance);
    }

    public static function tagAddedToContact($tags, $contactInstance)
    {
        self::execute(__FUNCTION__, $contactInstance);
    }

    public static function tagRemovedFromContact($tags, $contactInstance)
    {
        self::execute(__FUNCTION__, $contactInstance);
    }

    /**
     * Execute the List add or removed from contact trigger.
     *
     * @param string $machineSlug
     * @param mixed  $contactInstance
     */
    private static function execute($machineSlug, $contactInstance)
    {
        if (!isset($contactInstance->contact)) {
            return;
        }

        $data = (array) $contactInstance;
        $data['contact'] = FunnelKitAutomationsHelper::getContactData($contactInstance->contact);

        $flows = FlowService::exists('FunnelKitAutomations', $machineSlug);

        if (!$flows) {
            return;
        }

        IntegrationHelper::handleFlowForForm($flows, $data);
    }
}
