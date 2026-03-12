<?php

namespace BitApps\PiPro\src\Integrations\FunnelKitAutomations;

use BitApps\Pi\src\Integrations\HookRegisterInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class FunnelKitAutomationsHooks implements HookRegisterInterface
{
    public function register(): array
    {
        return [
            'contactAddedToList' => [
                'hook'          => 'bwfan_contact_added_to_lists',
                'callback'      => [FunnelKitAutomationsTrigger::class, 'contactAddedToList'],
                'accepted_args' => 2,
            ],
            'contactRemovedFromList' => [
                'hook'          => 'bwfan_contact_removed_from_lists',
                'callback'      => [FunnelKitAutomationsTrigger::class, 'contactRemovedFromList'],
                'accepted_args' => 2,
            ],
            'tagAddedToContact' => [
                'hook'          => 'bwfan_tags_added_to_contact',
                'callback'      => [FunnelKitAutomationsTrigger::class, 'tagAddedToContact'],
                'accepted_args' => 2,
            ],
            'tagRemovedFromContact' => [
                'hook'          => 'bwfan_tags_removed_from_contact',
                'callback'      => [FunnelKitAutomationsTrigger::class, 'tagRemovedFromContact'],
                'accepted_args' => 2,
            ],
        ];
    }
}
