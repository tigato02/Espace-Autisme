<?php

namespace BitApps\PiPro\src\Integrations\LatePoint;

use BitApps\Pi\Services\FlowService;
use BitApps\Pi\src\Integrations\IntegrationHelper;
use BitApps\PiPro\src\Integrations\LatePoint\helper\LatePointHelper;

// Prevent direct script access
if (!\defined('ABSPATH')) {
    exit;
}

final class LatePointTrigger
{
    public static function bookingCreated($booking)
    {
        return self::execute(
            'bookingCreated',
            LatePointHelper::formatBookingData($booking)
        );
    }

    public static function bookingUpdated($booking, $oldBooking)
    {
        $data = LatePointHelper::formatBookingData($booking);
        $data['old_booking'] = LatePointHelper::prepareData($oldBooking);

        return self::execute('bookingUpdated', $data);
    }

    public static function customerCreated($customer)
    {
        return self::execute(
            'customerCreated',
            LatePointHelper::formatCustomerData($customer)
        );
    }

    public static function customerUpdated($customer, $oldCustomerData)
    {
        $data = LatePointHelper::formatCustomerData($customer);
        $data['old_data'] = LatePointHelper::prepareData($oldCustomerData);

        return self::execute('customerUpdated', $data);
    }

    public static function orderCreated($order)
    {
        return self::execute(
            'orderCreated',
            LatePointHelper::formatOrderData($order)
        );
    }

    private static function execute($machineSlug, $data)
    {
        $flows = FlowService::exists('latePoint', $machineSlug);

        if (!$flows) {
            return;
        }

        IntegrationHelper::handleFlowForForm($flows, $data);
    }
}
