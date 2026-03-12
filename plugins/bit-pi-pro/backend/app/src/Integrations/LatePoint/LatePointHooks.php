<?php

namespace BitApps\PiPro\src\Integrations\LatePoint;

use BitApps\Pi\src\Integrations\HookRegisterInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class LatePointHooks implements HookRegisterInterface
{
    public function register(): array
    {
        return [
            'bookingCreated' => [
                'hook'     => 'latepoint_booking_created',
                'callback' => [LatePointTrigger::class, 'bookingCreated'],
            ],
            'bookingUpdated' => [
                'hook'          => 'latepoint_booking_updated',
                'callback'      => [LatePointTrigger::class, 'bookingUpdated'],
                'accepted_args' => 2,
            ],
            'customerCreated' => [
                'hook'     => 'latepoint_customer_created',
                'callback' => [LatePointTrigger::class, 'customerCreated'],
            ],
            'customerUpdated' => [
                'hook'          => 'latepoint_customer_updated',
                'callback'      => [LatePointTrigger::class, 'customerUpdated'],
                'accepted_args' => 2,
            ],
            'orderCreated' => [
                'hook'     => 'latepoint_order_created',
                'callback' => [LatePointTrigger::class, 'orderCreated'],
            ],
        ];
    }
}
