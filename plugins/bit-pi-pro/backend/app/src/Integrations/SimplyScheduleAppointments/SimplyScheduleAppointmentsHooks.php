<?php

namespace BitApps\PiPro\src\Integrations\SimplyScheduleAppointments;

use BitApps\Pi\src\Integrations\HookRegisterInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class SimplyScheduleAppointmentsHooks implements HookRegisterInterface
{
    public function register(): array
    {
        return [
            'appointmentBooked' => [
                'hook'          => 'ssa/appointment/booked',
                'callback'      => [SimplyScheduleAppointmentsTrigger::class, 'appointmentBooked'],
                'accepted_args' => 3,
            ],
            'appointmentRescheduled' => [
                'hook'          => 'ssa/appointment/rescheduled',
                'callback'      => [SimplyScheduleAppointmentsTrigger::class, 'appointmentRescheduled'],
                'accepted_args' => 3,
            ],
            'appointmentCanceled' => [
                'hook'          => 'ssa/appointment/canceled',
                'callback'      => [SimplyScheduleAppointmentsTrigger::class, 'appointmentCanceled'],
                'accepted_args' => 4,
            ],
        ];
    }
}
