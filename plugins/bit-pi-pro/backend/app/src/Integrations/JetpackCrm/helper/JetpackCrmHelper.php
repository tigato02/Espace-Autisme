<?php

namespace BitApps\PiPro\src\Integrations\JetpackCrm\helper;

use BitApps\PiPro\Deps\BitApps\WPKit\Http\Response;
use BitApps\PiPro\Deps\BitApps\WPValidator\Validator;

if (!\defined('ABSPATH')) {
    exit;
}


final class JetpackCrmHelper
{
    /**
     * Check if Jetpack CRM is active.
     *
     * @return bool
     */
    public static function isPluginInstalled()
    {
        return class_exists('ZeroBSCRM');
    }

    /**
     * Validate field map.
     *
     * @param array $fieldMappings
     * @param array $validationRules
     * @param null|array $payload
     *
     * @return null|array
     */
    public static function validateFieldMap($fieldMappings, $validationRules, $payload = null)
    {
        if (!self::isPluginInstalled()) {
            return [
                'response'    => __('Jetpack CRM is not active.', 'bit-pi'),
                'payload'     => $payload ?? $fieldMappings,
                'status_code' => 400
            ];
        }

        $validator = new Validator();
        $validation = $validator->make($fieldMappings, $validationRules);

        if ($validation->fails()) {
            return [
                'response'    => $validation->errors(),
                'payload'     => $payload ?? $fieldMappings,
                'status_code' => 400
            ];
        }
    }

    /**
     * Get all contacts.
     *
     * @return array
     */
    public static function getAllContacts()
    {
        global $zbs;

        if (!self::isPluginInstalled() || !isset($zbs->DAL)) {
            return [];
        }

        $contacts = $zbs->DAL->contacts->getContacts(
            [
                'perPage'          => 100,
                'page'             => 0,
                'ignoreowner'      => true,
                'sortByField'      => 'ID',
                'sortOrder'        => 'ASC',
                'withCustomFields' => true
            ]
        );

        return $contacts ? $contacts : [];
    }

    /**
     * Get contact by ID.
     *
     * @param int $contactId
     *
     * @return null|array
     */
    public static function getContact($contactId)
    {
        if (empty($contactId) || !\function_exists('zeroBS_getCustomer')) {
            return;
        }

        $contact = zeroBS_getCustomer($contactId);

        return $contact ? $contact : [];
    }

    /**
     * Get contact by email.
     *
     * @param string $email
     *
     * @return null|array
     */
    public static function getContactByEmail($email)
    {
        global $zbs;

        if (!self::isPluginInstalled() || !isset($zbs->DAL)) {
            return;
        }

        $contact = $zbs->DAL->contacts->getContact(
            -1,
            [
                'email'            => $email,
                'withCustomFields' => true,
                'withTags'         => true,
                'withOwner'        => true,
                'withValues'       => true
            ]
        );

        return $contact ? $contact : null;
    }

    /**
     * Get all companies.
     *
     * @return array
     */
    public static function getAllCompanies()
    {
        global $zbs;

        if (!self::isPluginInstalled() || !isset($zbs->DAL)) {
            return [];
        }

        $companies = $zbs->DAL->companies->getCompanies(
            [
                'perPage'     => 100,
                'page'        => 0,
                'ignoreowner' => true,
                'sortByField' => 'ID',
                'sortOrder'   => 'ASC'
            ]
        );

        return $companies ? $companies : [];
    }

    /**
     * Get company by ID.
     *
     * @param int $companyId
     *
     * @return null|array
     */
    public static function getCompany($companyId)
    {
        if (empty($companyId) || !\function_exists('zeroBS_getCompany')) {
            return;
        }

        $company = zeroBS_getCompany($companyId);

        return $company ? $company : [];
    }

    /**
     * Get all transactions.
     *
     * @return array
     */
    public static function getAllTransactions()
    {
        global $zbs;

        if (!self::isPluginInstalled() || !isset($zbs->DAL)) {
            return [];
        }

        $transactions = $zbs->DAL->transactions->getTransactions(
            [
                'perPage'     => 100,
                'page'        => 0,
                'ignoreowner' => true,
                'sortByField' => 'ID',
                'sortOrder'   => 'DESC'
            ]
        );

        return $transactions ? $transactions : [];
    }

    /**
     * Get transaction by ID.
     *
     * @param int $transactionId
     *
     * @return null|array
     */
    public static function getTransaction($transactionId)
    {
        global $zbs;

        if (empty($transactionId) || !isset($zbs->DAL)) {
            return;
        }

        $transaction = $zbs->DAL->transactions->getTransaction($transactionId);

        return $transaction ? $transaction : null;
    }

    /**
     * Add tags to contact.
     *
     * @param int $contactId
     * @param array $tagIds
     * @param mixed $mode
     *
     * @return bool
     */
    public static function addRemoveTagsToContact($contactId, $tagIds, $mode = 'append')
    {
        global $zbs;

        if (!self::isPluginInstalled() || !isset($zbs->DAL) || empty($tagIds)) {
            return false;
        }

        return $zbs->DAL->contacts->addUpdateContactTags(
            [
                'id'     => $contactId,
                'tagIDs' => $tagIds,
                'mode'   => $mode
            ]
        );
    }

    /**
     * Get all tags.
     *
     * @return array
     */
    public static function getAllTags()
    {
        global $zbs;

        if (!self::isPluginInstalled() || !isset($zbs->DAL)) {
            return [];
        }

        $tags = $zbs->DAL->getTagsForObjType(
            [
                'objtypeid' => ZBS_TYPE_CONTACT
            ]
        );

        return $tags ? $tags : [];
    }

    /**
     * Get tags (Route handler).
     */
    public static function getTags()
    {
        if (!self::isPluginInstalled()) {
            return Response::error(__('Jetpack CRM plugin is not installed.', 'bit-pi'));
        }

        global $zbs;

        if (!\defined('ZBS_TYPE_CONTACT') || !isset($zbs->DAL)) {
            return Response::success([]);
        }

        $tags = $zbs->DAL->getTagsForObjType(
            [
                'objtypeid' => ZBS_TYPE_CONTACT
            ]
        );

        $formattedTags = array_map(
            function ($tag) {
                return [
                    'value' => $tag['id'],
                    'label' => $tag['name']
                ];
            },
            $tags ?? []
        );

        return Response::success($formattedTags);
    }

    /**
     * Get contact custom fields (Route handler).
     */
    public static function getContactCustomFields()
    {
        global $zbs;

        if (!self::isPluginInstalled() || !isset($zbs->DAL) || !\defined('ZBS_TYPE_CONTACT')) {
            return Response::success([]);
        }

        $customFields = $zbs->DAL->getActiveCustomFields(['objtypeid' => ZBS_TYPE_CONTACT]);

        if (empty($customFields)) {
            return Response::success([]);
        }

        $fields = array_map(
            function ($field) {
                return [
                    'label' => $field[1],
                    'value' => $field[3]
                ];
            },
            $customFields
        );

        return Response::success(array_values($fields));
    }

    /**
     * Add or update invoice.
     *
     * @param array $invoiceData
     *
     * @return false|int
     */
    public static function addUpdateInvoice($invoiceData)
    {
        global $zbs;

        if (!self::isPluginInstalled() || !isset($zbs->DAL)) {
            return false;
        }

        return $zbs->DAL->invoices->addUpdateInvoice(['data' => $invoiceData]);
    }

    /**
     * Get all invoices.
     *
     * @return array
     */
    public static function getAllInvoices()
    {
        global $zbs;

        if (!self::isPluginInstalled() || !isset($zbs->DAL)) {
            return [];
        }

        $invoices = $zbs->DAL->invoices->getInvoices(
            [
                'perPage'     => 100,
                'page'        => 0,
                'ignoreowner' => true,
                'sortByField' => 'ID',
                'sortOrder'   => 'DESC'
            ]
        );

        return $invoices ? $invoices : [];
    }

    /**
     * Get invoice by ID.
     *
     * @param int $invoiceId
     *
     * @return null|array
     */
    public static function getInvoice($invoiceId)
    {
        if (empty($invoiceId) || !\function_exists('zeroBS_getInvoice')) {
            return;
        }

        $invoice = zeroBS_getInvoice($invoiceId);

        return $invoice ? $invoice : [];
    }

    /**
     * Get quote by ID.
     *
     * @param int $quoteId
     *
     * @return null|array
     */
    public static function getQuote($quoteId)
    {
        if (empty($quoteId) || !\function_exists('zeroBS_getQuote')) {
            return;
        }

        $quote = zeroBS_getQuote($quoteId);

        return $quote ? $quote : [];
    }
}
