<?php

namespace BitApps\PiPro\src\Integrations\AdvancedCoupons;

use BitApps\Pi\src\Integrations\HookRegisterInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class AdvancedCouponsHooks implements HookRegisterInterface
{
    public function register(): array
    {
        return [
            'userCreditExceedsSpecificAmount' => [
                'hook'     => 'acfw_create_store_credit_entry',
                'callback' => [AdvancedCouponsTrigger::class, 'userCreditExceedsSpecificAmount'],
            ],
            'userReceivesStoreCredit' => [
                'hook'     => 'acfw_create_store_credit_entry',
                'callback' => [AdvancedCouponsTrigger::class, 'userReceivesStoreCredit'],
            ],
            'userSpendsStoreCredit' => [
                'hook'          => 'acfw_after_order_paid_with_store_credits',
                'callback'      => [AdvancedCouponsTrigger::class, 'userSpendsStoreCredit'],
                'accepted_args' => 4,
            ],
            'userLifetimeCreditExceedsSpecificAmount' => [
                'hook'     => 'acfw_create_store_credit_entry',
                'callback' => [AdvancedCouponsTrigger::class, 'userLifetimeCreditExceedsSpecificAmount'],
            ],
        ];
    }
}
