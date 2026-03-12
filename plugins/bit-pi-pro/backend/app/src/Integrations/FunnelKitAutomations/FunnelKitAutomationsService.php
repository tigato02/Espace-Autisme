<?php

namespace BitApps\PiPro\src\Integrations\FunnelKitAutomations;

use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\PiPro\Deps\BitApps\WPValidator\Validator;
use BitApps\PiPro\src\Integrations\FunnelKitAutomations\helper\FunnelKitAutomationsHelper;
use BWFCRM_Contact;

if (!\defined('ABSPATH')) {
    exit;
}


final class FunnelKitAutomationsService
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    /**
     * Add Contact to Lists.
     *
     * @return array
     */
    public function addContactToLists()
    {
        return $this->executeListAction(true);
    }

    /**
     * Add Tags to Contact.
     *
     * @return array
     */
    public function addTagsToContact()
    {
        return $this->executeTagAction(true);
    }

    /**
     * Remove Contact from Lists.
     *
     * @return array
     */
    public function removeContactFromLists()
    {
        return $this->executeListAction(false);
    }

    /**
     * Remove Tags from Contact.
     *
     * @return array
     */
    public function removeTagsFromContact()
    {
        return $this->executeTagAction(false);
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
    public function validateFieldMap($fieldMappings, $validationRules, $payload = null)
    {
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
     * Execute Tag add or remove from contact action.
     *
     * @param bool $addToContact
     *
     * @return array
     */
    private function executeTagAction($addToContact = true)
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'contact_email' => ['required', 'email'],
            'tag_ids'       => ['required'],
        ];

        $errors = $this->validateFieldMap($fieldMappings, $rules);

        if ($errors) {
            return $errors;
        }

        $email = $fieldMappings['contact_email'];

        if (!class_exists('BWFCRM_Contact')) {
            return [
                'response'    => __('BWFCRM_Contact class does not exist.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        $contactInstance = new BWFCRM_Contact($email);


        if ($addToContact) {
            $tags = array_map(
                function ($listId) {
                    return ['id' => $listId];
                },
                $fieldMappings['tag_ids']
            );

            $result = $contactInstance->add_tags($tags);
        } else {
            $result = $contactInstance->remove_tags($fieldMappings['tag_ids']);
        }

        if (is_wp_error($result)) {
            return [
                'response'    => $result->get_error_message(),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        $contactInstance->save();

        $contactData = FunnelKitAutomationsHelper::getContactData($contactInstance->contact);

        return [
            'response'    => $contactData,
            'payload'     => $fieldMappings,
            'status_code' => 200
        ];
    }

    /**
     * Execute List add or remove from contact action.
     *
     * @param bool $addToContact
     *
     * @return array
     */
    private function executeListAction($addToContact = true)
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'contact_email' => ['required', 'email'],
            'list_ids'      => ['required'],
        ];

        $errors = $this->validateFieldMap($fieldMappings, $rules);

        if ($errors) {
            return $errors;
        }

        $email = $fieldMappings['contact_email'];
        $contactInstance = new BWFCRM_Contact($email);


        if ($addToContact) {
            $lists = array_map(
                function ($listId) {
                    return ['id' => $listId];
                },
                $fieldMappings['list_ids']
            );

            $result = $contactInstance->add_lists($lists);
        } else {
            $result = $contactInstance->remove_lists($fieldMappings['list_ids']);
        }

        if (is_wp_error($result)) {
            return [
                'response'    => $result->get_error_message(),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        $contactInstance->save();

        $contactData = FunnelKitAutomationsHelper::getContactData($contactInstance->contact);

        return [
            'response'    => $contactData,
            'payload'     => $fieldMappings,
            'status_code' => 200
        ];
    }
}
