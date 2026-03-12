<?php

namespace BitApps\PiPro\src\Integrations\JetpackCrm;

use BitApps\Pi\src\Integrations\HookRegisterInterface;

if (!\defined('ABSPATH')) {
    exit;
}


final class JetpackCrmHooks implements HookRegisterInterface
{
    public function register(): array
    {
        return [
            'contactCreated' => [
                'hook'     => 'zbs_new_customer',
                'callback' => [JetpackCrmTrigger::class, 'contactCreated'],
            ],
            'contactDeleted' => [
                'hook'     => 'zbs_delete_customer',
                'callback' => [JetpackCrmTrigger::class, 'contactDeleted'],
            ],
            'companyCreated' => [
                'hook'     => 'zbs_new_company',
                'callback' => [JetpackCrmTrigger::class, 'companyCreated'],
            ],
            'transactionCreated' => [
                'hook'     => 'zbs_new_transaction',
                'callback' => [JetpackCrmTrigger::class, 'transactionCreated'],
            ],
            'invoiceCreated' => [
                'hook'     => 'zbs_new_invoice',
                'callback' => [JetpackCrmTrigger::class, 'invoiceCreated'],
            ],
            'quoteCreated' => [
                'hook'     => 'zbs_new_quote',
                'callback' => [JetpackCrmTrigger::class, 'quoteCreated'],
            ],
            'quoteAccepted' => [
                'hook'     => 'jpcrm_quote_accepted',
                'callback' => [JetpackCrmTrigger::class, 'quoteAccepted'],
            ],
        ];
    }
}
