<?php

namespace BitApps\PiPro\src\Integrations\AppointmentHourBooking;

use BitApps\Pi\Services\FlowService;
use BitApps\Pi\src\Integrations\IntegrationHelper;

// Prevent direct script access
if (!\defined('ABSPATH')) {
    exit;
}

final class AppointmentHourBookingTrigger
{
    public static function handleAppointmentBooked($params)
    {
        if (empty($params)) {
            return;
        }

        self::execute($params, 'appointmentBooked');
    }

    public static function handleBookingStatusUpdated($id)
    {
        if (empty($id)) {
            return;
        }

        global $wpdb;

        $eventData = $wpdb->get_row(
            $wpdb->prepare(
                'SELECT * FROM %1s WHERE id=%d',
                "{$wpdb->prefix}cpappbk_messages",
                $id
            )
        );

        if (empty($eventData)) {
            return;
        }

        $eventData->posted_data = maybe_unserialize($eventData->posted_data);

        self::execute($eventData, 'bookingStatusUpdated');
    }

    private static function execute($formData, $machineSlug)
    {
        $flows = FlowService::exists('appointmentHourBooking', $machineSlug);

        if (!$flows) {
            return;
        }

        IntegrationHelper::handleFlowForForm($flows, $formData);
    }

    private static function isPluginInstalled()
    {
        return class_exists('CP_AppBookingPlugin');
    }
}
