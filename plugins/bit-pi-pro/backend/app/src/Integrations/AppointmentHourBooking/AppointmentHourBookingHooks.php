<?php

namespace BitApps\PiPro\src\Integrations\AppointmentHourBooking;

use BitApps\Pi\src\Integrations\HookRegisterInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class AppointmentHourBookingHooks implements HookRegisterInterface
{
    public function register(): array
    {
        return [
            'appointmentBooked' => [
                'hook'     => 'cpappb_process_data',
                'callback' => [AppointmentHourBookingTrigger::class, 'handleAppointmentBooked'],
            ],
            'bookingStatusUpdated' => [
                'hook'     => 'cpappb_update_status',
                'callback' => [AppointmentHourBookingTrigger::class, 'handleBookingStatusUpdated'],
            ],
        ];
    }
}
