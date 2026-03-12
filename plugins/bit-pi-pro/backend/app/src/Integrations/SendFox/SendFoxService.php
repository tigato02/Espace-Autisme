<?php

namespace BitApps\PiPro\src\Integrations\SendFox;

use BitApps\Pi\Deps\BitApps\WPKit\Helpers\JSON;
use BitApps\Pi\Deps\BitApps\WPKit\Http\Client\HttpClient;

// Prevent direct script access
if (!\defined('ABSPATH')) {
    exit;
}

class SendFoxService
{
    private const BASE_URL = 'https://api.sendfox.com/';

    private HttpClient $http;

    public function __construct(HttpClient $httpClient)
    {
        $this->http = $httpClient;
    }

    /**
     * Create Contact.
     *
     * @param mixed $data
     *
     * @return array
     */
    public function createContact($data)
    {
        $response = $this->http->request(self::BASE_URL . 'contacts', 'POST', JSON::encode($data));

        return [
            'response'    => $response,
            'payload'     => $data,
            'status_code' => $this->http->getResponseCode()
        ];
    }

    /**
     * Create List.
     *
     * @param mixed $data
     *
     * @return array
     */
    public function createList($data)
    {
        $response = $this->http->request(self::BASE_URL . 'lists', 'POST', JSON::encode($data));

        return [
            'response'    => $response,
            'payload'     => $data,
            'status_code' => $this->http->getResponseCode()
        ];
    }

    /**
     * Get Contact by ID.
     *
     * @param mixed $contactId
     *
     * @return array
     */
    public function getContactById($contactId)
    {
        $response = $this->http->request(self::BASE_URL . 'contacts/' . $contactId, 'GET', []);

        return [
            'response'    => $response,
            'payload'     => $contactId,
            'status_code' => $this->http->getResponseCode()
        ];
    }

    /**
     * List all Contacts.
     *
     * @return array
     */
    public function listContacts()
    {
        $response = $this->http->request(self::BASE_URL . 'contacts', 'GET', []);

        return [
            'response'    => $response,
            'payload'     => [],
            'status_code' => $this->http->getResponseCode()
        ];
    }

    /**
     * Get all Lists.
     *
     * @return array
     */
    public function getLists()
    {
        $response = $this->http->request(self::BASE_URL . 'lists', 'GET', []);

        return [
            'response'    => $response,
            'payload'     => [],
            'status_code' => $this->http->getResponseCode()
        ];
    }

    /**
     * Get Contact by Email.
     *
     * @param array $email
     *
     * @return array
     */
    public function getContactByEmail($email)
    {
        $endpoint = self::BASE_URL . 'contacts';
        $response = $this->http->request(add_query_arg($email, $endpoint), 'GET', []);

        if (empty($response->data)) {
            $response = 'No contact found for the provided email.';
        }

        return [
            'response'    => $response,
            'payload'     => $email,
            'status_code' => $this->http->getResponseCode()
        ];
    }

    /**
     * Remove Contact from List.
     *
     * @param mixed $listId
     * @param mixed $contactId
     *
     * @return array
     */
    public function removeContactFromList($listId, $contactId)
    {
        $response = $this->http->request(self::BASE_URL . 'lists/' . $listId . '/contacts/' . $contactId, 'DELETE', []);

        return [
            'response' => $response,
            'payload'  => [
                'list_id'    => $listId,
                'contact_id' => $contactId,
            ],
            'status_code' => $this->http->getResponseCode()
        ];
    }

    /**
     * Unsubscribe Contact.
     *
     * @param array $email
     *
     * @return array
     */
    public function unsubscribeContact($email)
    {
        $response = $this->http->request(self::BASE_URL . 'unsubscribe', 'PATCH', JSON::encode($email));

        return [
            'response'    => $response,
            'payload'     => $email,
            'status_code' => $this->http->getResponseCode()
        ];
    }
}
