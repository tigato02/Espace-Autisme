<?php

namespace BitApps\PiPro\src\Integrations\AdvancedCoupons;

use ACFWF\Models\Objects\Store_Credit_Entry;
use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\PiPro\Deps\BitApps\WPValidator\Validator;

if (!\defined('ABSPATH')) {
    exit;
}

final class AdvancedCouponsService
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    /**
     * Add Store Credit to User.
     *
     * @return array
     */
    public function addStoreCreditToUser()
    {
        return $this->processStoreCreditChange('increase');
    }

    /**
     * Remove Store Credit from User.
     *
     * @return array
     */
    public function removeStoreCreditFromUser()
    {
        return $this->processStoreCreditChange('decrease');
    }

    /**
     * Validate and process store credit change (add or remove).
     *
     * @param string $action 'increase' or 'decrease'
     *
     * @return array
     */
    private function processStoreCreditChange($action)
    {
        if (!class_exists('ACFWF\Models\Objects\Store_Credit_Entry')) {
            return [
                'response'    => __('Advanced Coupons Store Credit Entry class not found.', 'bit-pi'),
                'payload'     => [],
                'status_code' => 400
            ];
        }

        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();
        $rules = [
            'user_email'    => ['required', 'email'],
            'credit_amount' => ['required', 'numeric'],
        ];

        $errors = self::validateFieldMap($fieldMappings, $rules);
        if ($errors) {
            return $errors;
        }

        $userEmail = $fieldMappings['user_email'];
        $amount = \floatval($fieldMappings['credit_amount']);
        $user = get_user_by('email', $userEmail);

        if (!$user) {
            return [
                'response'    => __('Invalid user email.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        $userId = $user->ID;

        if ($amount <= 0) {
            return [
                'response'    => __('Credit amount must be greater than zero.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        // Check balance for 'decrease' action
        if ($action === 'decrease' && \function_exists('ACFWF')) {
            $storeCredit = ACFWF()->Store_Credits_Calculate;
            $balance = apply_filters('acfw_filter_amount', $storeCredit->get_customer_balance($userId));

            if ($balance < $amount) {
                return [
                    'response'    => __('User store credit balance is insufficient.', 'bit-pi'),
                    'payload'     => $fieldMappings,
                    'status_code' => 400
                ];
            }
        }

        // Prepare store credit entry parameters
        $storeCreditEntry = new Store_Credit_Entry();
        $params = self::prepareStoreCreditParams($userId, $action, $amount);

        self::setStoreCreditEntryProps($storeCreditEntry, $params);

        $check = $storeCreditEntry->save();
        if (is_wp_error($check)) {
            return [
                'response'    => $check->get_error_message(),
                'payload'     => $fieldMappings,
                'status_code' => 400
            ];
        }

        // Get the current balance after operation
        $currentBalance = 0;
        if (\function_exists('ACFWF')) {
            $storeCredit = ACFWF()->Store_Credits_Calculate;
            $currentBalance = apply_filters('acfw_filter_amount', $storeCredit->get_customer_balance($userId));
        }

        // Prepare response
        $response = [
            $action === 'increase' ? 'amount_added' : 'amount_removed' => $amount,
            'current_balance'                                          => $currentBalance,
            'user_id'                                                  => $userId,
            'user'                                                     => Utility::getUserInfo($userId),
        ];

        return [
            'response'    => $response,
            'payload'     => $fieldMappings,
            'status_code' => 200
        ];
    }

    /**
     * Prepare store credit parameters.
     *
     * @param int $userId
     * @param string $action 'increase' or 'decrease'
     * @param float $amount
     *
     * @return array
     */
    private static function prepareStoreCreditParams($userId, $action, $amount)
    {
        return [
            'user_id'   => $userId,
            'type'      => $action,
            'amount'    => $amount,
            'object_id' => $userId,
            'action'    => "admin_{$action}",
            'date'      => gmdate('Y-m-d H:i:s'),
            'note'      => 'BitFlows',
        ];
    }

    /**
     * Set properties for Store Credit Entry object.
     *
     * @param object $storeCreditEntry
     * @param array $params
     */
    private static function setStoreCreditEntryProps($storeCreditEntry, $params)
    {
        foreach ($params as $prop => $value) {
            if ($prop === 'date') {
                $storeCreditEntry->set_date_prop($prop, $value, 'Y-m-d H:i:s');
            } else {
                $storeCreditEntry->set_prop($prop, $value);
            }

            if ($prop === 'action' && \in_array($value, ['admin_increase', 'admin_decrease'], true)) {
                $storeCreditEntry->set_prop('object_id', $params['user_id']);
            }
        }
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
    private static function validateFieldMap($fieldMappings, $validationRules, $payload = null)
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
}
