<?php

namespace BitApps\PiPro\src\Integrations\ConvertPro;

use BitApps\Pi\src\Integrations\HookRegisterInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class ConvertProHooks implements HookRegisterInterface
{
    public function register(): array
    {
        return [
            'formSubmit' => [
                'hook'          => 'cpro_form_submit',
                'callback'      => [ConvertProTrigger::class, 'handleConvertProSubmit'],
                'accepted_args' => 2,
            ],
        ];
    }
}
