<?php

namespace BitApps\PiPro\src\Integrations\LatePoint\helper;

use BitApps\Pi\Helpers\Utility;
use BitApps\PiPro\Deps\BitApps\WPKit\Http\Response;
use BitApps\PiPro\Deps\BitApps\WPValidator\Validator;
use Exception;
use OsCustomerModel;
use OsOrderItemModel;
use OsOrderModel;
use Throwable;

if (!\defined('ABSPATH')) {
    exit;
}


final class LatePointHelper
{
    /**
     * Check if LatePoint plugin is installed.
     *
     * @return bool
     */
    public static function isPluginInstalled()
    {
        return class_exists('LatePoint');
    }

    /**
     * Check if response is an error.
     *
     * @param null|array|int|object|string $response
     *
     * @return bool
     */
    public static function isError($response)
    {
        return \is_array($response) && isset($response['status_code']);
    }

    /**
     * Convert time in HH:MM format to total minutes.
     *
     * @param null|string $time
     *
     * @throws Exception
     *
     * @return null|int
     */
    public static function convertTimeToMinutes($time)
    {
        if (!$time) {
            return;
        }

        if (!preg_match('/^\d{2}:\d{2}$/', $time)) {
            throw new Exception(__('Invalid time format. Expected HH:MM.', 'bit-pi'));
        }

        [$hours, $minutes] = array_map('intval', explode(':', $time));

        return ($hours * 60) + $minutes;
    }

    /**
     * Prepare model error response.
     *
     * @param object $model
     * @param array  $payload
     * @param string $fallback
     *
     * @return array
     */
    public static function modelErrorResponse($model, $payload, $fallback)
    {
        $errors = method_exists($model, 'get_error_messages') ? $model->get_error_messages() : [];
        $message = $errors[0] ?? $fallback;

        return [
            'response'    => $message,
            'payload'     => $payload,
            'status_code' => 400
        ];
    }

    /**
     * Fetch customer meta data.
     *
     * @param int $customerId
     *
     * @return array
     */
    public static function fetchCustomerMeta($customerId)
    {
        global $wpdb;

        if (!$customerId || !$wpdb) {
            return [];
        }

        $metaRows = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT meta_key, meta_value FROM {$wpdb->prefix}latepoint_customer_meta WHERE object_id = %d",
                $customerId
            )
        );

        if (empty($metaRows)) {
            return [];
        }

        $meta = [];
        foreach ($metaRows as $row) {
            $meta[$row->meta_key] = $row->meta_value;
        }

        return $meta;
    }

    /**
     * Validate class existence.
     *
     * @param array|string $classes
     *
     * @return null|array
     */
    public static function validateClassExistence($classes)
    {
        $classes = \is_array($classes) ? $classes : [$classes];
        $classMap = [
            'booking'      => 'OsBookingModel',
            'customer'     => 'OsCustomerModel',
            'agent'        => 'OsAgentModel',
            'order'        => 'OsOrderModel',
            'order_item'   => 'OsOrderItemModel',
            'order_helper' => 'OsOrdersHelper',
            'coupon'       => 'OsCouponModel',
            'bundle'       => 'OsBundleModel',
        ];

        foreach ($classes as $class) {
            $className = $classMap[$class] ?? $class;
            if (!class_exists($className)) {
                return [
                    // translators: %s: Class name
                    'response'    => \sprintf(__('%s class is not installed.', 'bit-pi'), $class),
                    'payload'     => [],
                    'status_code' => 400
                ];
            }
        }
    }

    /**
     * Validate field map with rules.
     *
     * @param array $fieldMappings
     * @param array $rules
     * @param array $payload
     *
     * @return null|array
     */
    public static function validateFieldMap($fieldMappings, $rules, $payload = [])
    {
        $validator = new Validator();
        $validation = $validator->make($fieldMappings, $rules);

        if ($validation->fails()) {
            return [
                'response'    => $validation->errors(),
                'payload'     => empty($payload) ? $fieldMappings : $payload,
                'status_code' => 422
            ];
        }
    }

    /**
     * Parse delimited values into an array.
     *
     * @param null|array|int|string $value
     *
     * @return array
     */
    public static function parseDelimitedValues($value)
    {
        if ($value === null || $value === '') {
            return [];
        }

        if (\is_string($value)) {
            $items = preg_split('/[,|\n]/', $value);
        } elseif (\is_array($value)) {
            $items = $value;
        } else {
            return [];
        }

        $result = [];

        foreach ($items as $item) {
            $item = trim((string) $item);
            if ($item !== '') {
                $result[] = $item;
            }
        }

        return $result;
    }

    /**
     * Prepare data from model.
     *
     * @param object $model
     *
     * @return array
     */
    public static function prepareData($model)
    {
        try {
            if (!\is_array($model) && method_exists($model, 'get_data_vars')) {
                $dataVars = $model->get_data_vars();

                if (!empty($dataVars)) {
                    return $dataVars;
                }
            }

            return (array) Utility::jsonEncodeDecode($model);
        } catch (Throwable $th) {
            return (array) Utility::jsonEncodeDecode($model);
        }
    }

    /**
     * Format booking data for triggers.
     *
     * @param OsBookingModel $booking
     *
     * @return array
     */
    public static function formatBookingData($booking)
    {
        $data = self::prepareData($booking);

        if (isset($booking->customer_id)) {
            $customer = new OsCustomerModel($booking->customer_id);
            if (isset($customer->id)) {
                $data['customer'] = self::prepareData($customer);
            }
        }

        if (isset($booking->order_item_id)) {
            $orderItem = new OsOrderItemModel($booking->order_item_id);
            if (isset($orderItem->id, $orderItem->order_id)) {
                $order = new OsOrderModel($orderItem->order_id);
                if (isset($order->id)) {
                    $data['order'] = self::prepareData($order);
                }
            }
        }

        return $data;
    }

    /**
     * Format customer data for triggers.
     *
     * @param OsCustomerModel $customer
     *
     * @return array
     */
    public static function formatCustomerData($customer)
    {
        $data = self::prepareData($customer);

        global $wpdb;
        $customerFields = $wpdb->get_results($wpdb->prepare("SELECT meta_key,meta_value FROM {$wpdb->prefix}latepoint_customer_meta WHERE object_id= %s", \intval($customer->id)));

        if (!empty($customerFields)) {
            foreach ($customerFields as $field) {
                $data[$field->meta_key] = $field->meta_value;
            }
        }

        return $data;
    }

    /**
     * Format order data for triggers.
     *
     * @param OsOrderModel $order
     *
     * @return array
     */
    public static function formatOrderData($order)
    {
        $data = self::prepareData($order);

        if (isset($order->customer_id)) {
            $customer = new OsCustomerModel($order->customer_id);
            if (isset($customer->id)) {
                $data['customer'] = self::formatCustomerData($customer);
            }
        }

        return $data;
    }
}
