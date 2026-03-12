<?php

namespace BitApps\PiPro\src\Integrations\ClickWhale;

use BitApps\Pi\src\Integrations\HookRegisterInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class ClickWhaleHooks implements HookRegisterInterface
{
    public function register(): array
    {
        return [
            'linkClicked' => [
                'hook'          => 'clickwhale/link_clicked',
                'callback'      => [ClickWhaleTrigger::class, 'linkClicked'],
                'priority'      => 10,
                'accepted_args' => 3,
            ],
            'linkCreated' => [
                'hook'          => 'clickwhale_link_inserted',
                'callback'      => [ClickWhaleTrigger::class, 'linkCreated'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'linkUpdated' => [
                'hook'          => 'clickwhale_link_updated',
                'callback'      => [ClickWhaleTrigger::class, 'linkUpdated'],
                'priority'      => 10,
                'accepted_args' => 2,
            ],
            'linkDeleted' => [
                'hook'          => 'clickwhale_link_deleted',
                'callback'      => [ClickWhaleTrigger::class, 'linkDeleted'],
                'priority'      => 10,
                'accepted_args' => 1,
            ],
        ];
    }
}
