<?php

namespace BitApps\PiPro\src\Integrations\JetpackCrm;

use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\PiPro\src\Integrations\JetpackCrm\helper\JetpackCrmHelper;

if (!\defined('ABSPATH')) {
    exit;
}


final class JetpackCrmService
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    /**
     * Create or Update Contact.
     *
     * @return array
     */
    public function createContact()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapRepeaters('field-map.value', false, true, 'jetpackCrmField', 'value');
        $customFields = $this->nodeInfoProvider->getFieldMapRepeaters('custom-field-map.value', false, true, 'jetpackCrmField', 'value');
        $tagIds = $this->nodeInfoProvider->getFieldMapConfigs('tag-id.value');

        $fieldMappings = array_merge($fieldMappings, $customFields);
        $rules = ['email' => ['required', 'email']];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        global $zbs;

        if (!isset($zbs->DAL)) {
            return false;
        }

        $contactId = $zbs->DAL->contacts->addUpdateContact(['data' => $fieldMappings]);

        if (!$contactId) {
            return [
                'response'    => __('Failed to create or update contact', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        JetpackCrmHelper::addRemoveTagsToContact($contactId, $tagIds);

        return [
            'response'    => JetpackCrmHelper::getContact($contactId),
            'payload'     => $fieldMappings,
            'status_code' => 200
        ];
    }

    /**
     * Get All Contacts.
     *
     * @return array
     */
    public function getAllContact()
    {
        $contacts = JetpackCrmHelper::getAllContacts();

        return [
            'response'    => ['contacts' => $contacts],
            'payload'     => [],
            'status_code' => 200
        ];
    }

    /**
     * Get Contact By Id.
     *
     * @return array
     */
    public function getContactById()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = ['id' => ['required', 'integer']];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        $contact = JetpackCrmHelper::getContact($fieldMappings['id']);

        return [
            'response'    => $contact ? $contact : __('contact not found', 'bit-pi'),
            'payload'     => $fieldMappings,
            'status_code' => $contact ? 200 : 404
        ];
    }

    /**
     * Get Contact By Email.
     *
     * @return array
     */
    public function getContactByEmail()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = ['email' => ['required', 'email']];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        $contact = JetpackCrmHelper::getContactByEmail($fieldMappings['email']);

        return [
            'response'    => $contact ? $contact : __('contact not found', 'bit-pi'),
            'payload'     => $fieldMappings,
            'status_code' => $contact ? 200 : 404
        ];
    }

    /**
     * Update Invoice Status.
     *
     * @return array
     */
    public function updateContactStatus()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'id'     => ['required', 'integer'],
            'status' => ['required', 'string']
        ];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        if (!JetpackCrmHelper::getContact($fieldMappings['id'])) {
            return [
                'response'    => __('Contact not found', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 404
            ];
        }

        global $wpdb;

        $isUpdated = $wpdb->update(
            "{$wpdb->prefix}zbs_contacts",
            ['zbsc_status' => $fieldMappings['status']],
            ['ID'          => $fieldMappings['id']]
        );

        return [
            'response'    => $isUpdated ? __('Contact status updated successfully', 'bit-pi') : __('Failed to update contact status', 'bit-pi'),
            'payload'     => $fieldMappings,
            'status_code' => $isUpdated ? 200 : 400
        ];
    }

    /**
     * Delete Contact.
     *
     * @return array
     */
    public function deleteContact()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = ['id' => ['required', 'integer']];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        global $zbs;

        if (!isset($zbs->DAL)) {
            return [
                'response'    => __('Jetpack CRM is not installed or activated', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        $isDeleted = $zbs->DAL->contacts->deleteContact(['id' => $fieldMappings['id']]);

        return [
            'response'    => $isDeleted ? __('Contact deleted successfully', 'bit-pi') : __('Failed to delete contact', 'bit-pi'),
            'payload'     => $fieldMappings,
            'status_code' => $isDeleted ? 200 : 400
        ];
    }

    /**
     * Create or Update Company.
     *
     * @return array
     */
    public function createCompany()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapRepeaters('field-map.value', false, true, 'jetpackCrmField', 'value');

        $rules = ['name' => ['required', 'string']];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        global $zbs;

        if (!isset($zbs->DAL)) {
            return [
                'response'    => __('Jetpack CRM is not installed or activated', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        $companyId = $zbs->DAL->companies->addUpdateCompany(['data' => $fieldMappings]);

        if (!$companyId) {
            return [
                'response'    => __('Failed to create or update company', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        return [
            'response'    => JetpackCrmHelper::getCompany($companyId),
            'payload'     => $fieldMappings,
            'status_code' => 200
        ];
    }

    /**
     * Get All Companies.
     *
     * @return array
     */
    public function getAllCompany()
    {
        $companies = JetpackCrmHelper::getAllCompanies();

        return [
            'response'    => $companies,
            'payload'     => [],
            'status_code' => 200
        ];
    }

    /**
     * Get Company By Id.
     *
     * @return array
     */
    public function getCompanyById()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = ['id' => ['required', 'integer']];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        $company = JetpackCrmHelper::getCompany($fieldMappings['id']);

        return [
            'response'    => $company ? $company : __('company not found', 'bit-pi'),
            'payload'     => $fieldMappings,
            'status_code' => $company ? 200 : 404
        ];
    }

    /**
     * Get All Transactions.
     *
     * @return array
     */
    public function getAllTransaction()
    {
        $transactions = JetpackCrmHelper::getAllTransactions();

        return [
            'response'    => $transactions,
            'payload'     => [],
            'status_code' => 200
        ];
    }

    /**
     * Get Transaction By Id.
     *
     * @return array
     */
    public function getTransactionById()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = ['id' => ['required', 'integer']];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        global $zbs;

        if (!isset($zbs->DAL)) {
            return [
                'response'    => __('Jetpack CRM is not installed or activated', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        $transaction = $zbs->DAL->transactions->getTransaction($fieldMappings['id']);

        return [
            'response'    => $transaction ? $transaction : __('transaction not found', 'bit-pi'),
            'payload'     => $fieldMappings,
            'status_code' => $transaction ? 200 : 404
        ];
    }

    /**
     * Add Tag To Contact.
     *
     * @return array
     */
    public function addTagToContact()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();
        $tagIds = $this->nodeInfoProvider->getFieldMapConfigs('tag-id.value');

        $payload = array_merge($fieldMappings, ['tag_ids' => $tagIds]);

        $rules = ['contact_id' => ['required', 'integer']];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules, $payload);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        $isAdded = JetpackCrmHelper::addRemoveTagsToContact($fieldMappings['contact_id'], $tagIds);

        return [
            'response'    => $isAdded ? __('Tags added successfully', 'bit-pi') : __('Failed to add tags', 'bit-pi'),
            'payload'     => $payload,
            'status_code' => $isAdded ? 200 : 400
        ];
    }

    /**
     * Remove Tag From Contact.
     *
     * @return array
     */
    public function removeTagFromContact()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();
        $tagIds = $this->nodeInfoProvider->getFieldMapConfigs('tag-id.value');

        $payload = array_merge($fieldMappings, ['tag_ids' => $tagIds]);

        $rules = ['contact_id' => ['required', 'integer']];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules, $payload);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        $isRemoved = JetpackCrmHelper::addRemoveTagsToContact($fieldMappings['contact_id'], $tagIds, 'remove');

        return [
            'response'    => $isRemoved ? __('Tags removed successfully', 'bit-pi') : __('Failed to remove tags', 'bit-pi'),
            'payload'     => $payload,
            'status_code' => $isRemoved ? 200 : 400
        ];
    }

    /**
     * Create Invoice.
     *
     * @return array
     */
    public function createInvoice()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapRepeaters('field-map.value', false, true, 'jetpackCrmField', 'value');

        $rules = ['total' => ['required', 'numeric']];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        global $zbs;

        if (!isset($zbs->DAL)) {
            return [
                'response'    => __('Jetpack CRM is not installed or activated', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        $invoiceId = $zbs->DAL->invoices->addUpdateInvoice(['data' => $fieldMappings]);

        if (!$invoiceId) {
            return [
                'response'    => __('Failed to create or update invoice', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        return [
            'response'    => JetpackCrmHelper::getInvoice($invoiceId),
            'payload'     => $fieldMappings,
            'status_code' => 200
        ];
    }

    /**
     * Get All Invoices.
     *
     * @return array
     */
    public function getAllInvoice()
    {
        global $zbs;

        if (!isset($zbs->DAL)) {
            return [
                'response'    => __('Jetpack CRM is not installed or activated', 'bit-pi'),
                'payload'     => [],
                'status_code' => 400
            ];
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

        return [
            'response'    => $invoices,
            'payload'     => [],
            'status_code' => 200
        ];
    }

    /**
     * Get Invoice By Id.
     *
     * @return array
     */
    public function getInvoiceById()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = ['id' => ['required', 'integer']];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        $invoice = JetpackCrmHelper::getInvoice($fieldMappings['id']);

        return [
            'response'    => $invoice ? $invoice : __('invoice not found', 'bit-pi'),
            'payload'     => $fieldMappings,
            'status_code' => $invoice ? 200 : 404
        ];
    }

    /**
     * Create Quote.
     *
     * @return array
     */
    public function createQuote()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapRepeaters('field-map.value', false, true, 'jetpackCrmField', 'value');

        $rules = ['value' => ['required', 'numeric']];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        global $zbs;

        if (!isset($zbs->DAL)) {
            return [
                'response'    => __('Jetpack CRM is not installed or activated', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        $quoteId = $zbs->DAL->quotes->addUpdateQuote(['data' => $fieldMappings]);

        if (!$quoteId) {
            return [
                'response'    => __('Failed to create quote', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        return [
            'response'    => JetpackCrmHelper::getQuote($quoteId),
            'payload'     => $fieldMappings,
            'status_code' => 200
        ];
    }

    /**
     * Get All Quotes.
     *
     * @return array
     */
    public function getAllQuote()
    {
        global $zbs;

        if (!isset($zbs->DAL)) {
            return [
                'response'    => __('Jetpack CRM is not installed or activated', 'bit-pi'),
                'payload'     => [],
                'status_code' => 400
            ];
        }

        $quotes = $zbs->DAL->quotes->getQuotes(
            [
                'perPage'     => 100,
                'page'        => 0,
                'ignoreowner' => true,
                'sortByField' => 'ID',
                'sortOrder'   => 'DESC'
            ]
        );

        return [
            'response'    => $quotes,
            'payload'     => [],
            'status_code' => 200
        ];
    }

    /**
     * Get Quote By Id.
     *
     * @return array
     */
    public function getQuoteById()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = ['id' => ['required', 'integer']];

        $validationErrors = JetpackCrmHelper::validateFieldMap($fieldMappings, $rules);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        $quote = JetpackCrmHelper::getQuote($fieldMappings['id']);

        return [
            'response'    => $quote ? $quote : __('quote not found', 'bit-pi'),
            'payload'     => $fieldMappings,
            'status_code' => $quote ? 200 : 404
        ];
    }
}
