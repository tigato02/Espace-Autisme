<?php

namespace BitApps\PiPro\src\Integrations\AdvancedCoupons;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\Services\FlowService;
use BitApps\Pi\src\Integrations\IntegrationHelper;

if (!\defined('ABSPATH')) {
    exit;
}

final class AdvancedCouponsTrigger
{
    public static function userCreditExceedsSpecificAmount($data)
    {
        $userId = $data['user_id'] ?? null;

        if (empty($userId) || empty($data['type']) || $data['type'] === 'decrease') {
            return;
        }

        $data['user'] = Utility::getUserInfo($userId);
        $data['added_amount'] = \floatval($data['amount']);

        if (\function_exists('ACFWF')) {
            $storeCredits = ACFWF()->Store_Credits_Calculate;

            $data['credit_amount'] = apply_filters('acfw_filter_amount', $storeCredits->get_customer_balance($userId));
        }

        self::execute(__FUNCTION__, $data);
    }

    public static function userSpendsStoreCredit($amount, $newBalance, $order, $storeCreditEntry)
    {
        if (
            empty($amount)
            || $amount == 0
            || !method_exists($order, 'get_id')
            || !method_exists($order, 'get_customer_id')
        ) {
            return;
        }

        $orderId = $order->get_id();
        $userId = $order->get_customer_id();

        $data = [
            'order_id'           => $orderId,
            'user_id'            => $userId,
            'spend_amount'       => \floatval($amount),
            'new_balance'        => \floatval($newBalance),
            'store_credit_entry' => $storeCreditEntry,
            'user'               => Utility::getUserInfo($userId),
            'order'              => method_exists($order, 'get_data') ? $order->get_data() : $order,
        ];

        self::execute(__FUNCTION__, $data);
    }

    public static function userReceivesStoreCredit($data)
    {
        $userId = $data['user_id'] ?? null;

        if (empty($userId) || !isset($data['type']) || $data['type'] === 'decrease') {
            return;
        }

        $data['user'] = Utility::getUserInfo($userId);
        $data['credit_amount'] = \floatval($data['amount']);

        self::execute(__FUNCTION__, $data);
    }

    public static function userLifetimeCreditExceedsSpecificAmount($data)
    {
        $userId = $data['user_id'] ?? null;

        if (empty($userId) || empty($data['type']) || $data['type'] === 'decrease') {
            return;
        }

        $data['user'] = Utility::getUserInfo($userId);
        $data['added_amount'] = \floatval($data['amount']);

        if (\function_exists('ACFWF')) {
            $storeCredits = ACFWF()->Store_Credits_Calculate;
            global $wpdb;


            $couponData = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT entry_type,entry_action,CONVERT(entry_amount, DECIMAL(%d,%d)) AS amount FROM {$wpdb->prefix}acfw_store_credits WHERE user_id = %d",
                    $storeCredits->get_decimal_precision(),
                    wc_get_price_decimals(),
                    $userId
                ),
                ARRAY_A
            );

            $totalAmount = array_reduce(
                $couponData,
                function ($sum, $entry) {
                    if ((!empty($entry['entry_type']) && $entry['entry_type'] === 'increase')) {
                        return $sum + \floatval($entry['amount']);
                    }

                    return $sum;
                },
                0
            );

            $data['credit_amount'] = apply_filters('acfw_filter_amount', $totalAmount);
        }

        self::execute(__FUNCTION__, $data);
    }

    private static function execute($machineSlug, $data)
    {
        $flows = FlowService::exists('AdvancedCoupons', $machineSlug);

        if (!$flows) {
            return;
        }

        IntegrationHelper::handleFlowForForm($flows, $data);
    }
}
