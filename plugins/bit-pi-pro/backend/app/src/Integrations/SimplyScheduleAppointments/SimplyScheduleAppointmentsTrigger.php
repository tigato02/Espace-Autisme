<?php

namespace BitApps\PiPro\src\Integrations\SimplyScheduleAppointments;

use BitApps\Pi\Services\FlowService;
use BitApps\Pi\src\Integrations\IntegrationHelper;

if (!\defined('ABSPATH')) {
    exit;
}

final class SimplyScheduleAppointmentsTrigger
{
    public static function appointmentBooked($appointmentId, $data, $dataBefore)
    {
        if (empty($data)) {
            return;
        }

        $finalData = [
            'appointment_id' => $appointmentId,
            'data'           => $data,
            'data_before'    => $dataBefore,
        ];

        self::execute($finalData, __FUNCTION__);
    }

    public static function appointmentRescheduled($appointmentId, $data, $dataBefore)
    {
        if (
            empty($data)
            || (
                isset($dataBefore['start_date'], $data['start_date'])
                && $dataBefore['start_date'] === $data['start_date']
            )
        ) {
            return;
        }

        $finalData = [
            'appointment_id' => $appointmentId,
            'data'           => $data,
            'data_before'    => $dataBefore,
        ];

        self::execute($finalData, __FUNCTION__);
    }

    public static function appointmentCanceled($appointmentId, $dataAfter, $dataBefore, $response)
    {
        global $wpdb;

        $result = $wpdb->get_row(
            $wpdb->prepare(
                'SELECT * FROM %1s WHERE id=%d',
                "{$wpdb->prefix}ssa_appointments",
                $appointmentId
            ),
            ARRAY_A
        );

        if (empty($result)) {
            return;
        }

        $resultMeta = $wpdb->get_results(
            $wpdb->prepare(
                'SELECT * FROM %1s WHERE appointment_id=%d',
                "{$wpdb->prefix}ssa_appointment_meta",
                $result['id']
            )
        );

        if (!empty($resultMeta)) {
            $result = array_merge($result, $resultMeta);
        }

        if (key_exists('customer_information', $result)) {
            $result['customer_information'] = json_decode($result['customer_information'], true);
        }

        $finalData = [
            'appointment_id'   => $appointmentId,
            'appointment_data' => $result,
            'data_before'      => $dataBefore,
            'data_after'       => $dataAfter,
            'response'         => $response,
        ];

        self::execute($finalData, __FUNCTION__);
    }

    private static function execute($formData, $machineSlug)
    {
        $flows = FlowService::exists('simplyScheduleAppointments', $machineSlug);

        if (!$flows) {
            return;
        }

        IntegrationHelper::handleFlowForForm($flows, $formData);
    }
}
