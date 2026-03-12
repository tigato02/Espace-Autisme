<?php

namespace BitApps\PiPro\src\Integrations\JetpackCrm;

use BitApps\Pi\Services\FlowService;
use BitApps\Pi\src\Integrations\IntegrationHelper;
use BitApps\PiPro\src\Integrations\JetpackCrm\helper\JetpackCrmHelper;

if (!\defined('ABSPATH')) {
    exit;
}


final class JetpackCrmTrigger
{
    public static function contactCreated($contactId)
    {
        $contact = JetpackCrmHelper::getContact($contactId);

        self::execute($contact, __FUNCTION__);
    }

    public static function contactDeleted($contactId)
    {
        $contact = JetpackCrmHelper::getContact($contactId);

        if (empty($contact)) {
            $contact = ['contact_id' => $contactId];
        }

        self::execute($contact, __FUNCTION__);
    }

    public static function companyCreated($companyId)
    {
        $company = JetpackCrmHelper::getCompany($companyId);

        self::execute($company, __FUNCTION__);
    }

    public static function transactionCreated($transactionId)
    {
        $transaction = JetpackCrmHelper::getTransaction($transactionId);

        self::execute($transaction, __FUNCTION__);
    }

    public static function invoiceCreated($invoiceId)
    {
        $invoice = JetpackCrmHelper::getInvoice($invoiceId);

        self::execute($invoice, __FUNCTION__);
    }

    public static function quoteCreated($quoteId)
    {
        $quote = JetpackCrmHelper::getQuote($quoteId);

        self::execute($quote, __FUNCTION__);
    }

    public static function quoteAccepted($quoteId)
    {
        $quote = JetpackCrmHelper::getQuote($quoteId);

        self::execute($quote, __FUNCTION__);
    }

    private static function execute($formData, $machineSlug)
    {
        if (empty($formData)) {
            return;
        }

        $flows = FlowService::exists('jetpackCrm', $machineSlug);

        if (!$flows) {
            return;
        }

        IntegrationHelper::handleFlowForForm($flows, $formData);
    }
}
