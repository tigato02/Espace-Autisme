<?php

namespace BitApps\PiPro\src\Integrations\LatePoint;

use BitApps\Pi\Config;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\PiPro\src\Integrations\LatePoint\helper\LatePointHelper;
use Exception;
use OsAgentModel;
use OsBookingModel;
use OsBundleModel;
use OsCouponModel;
use OsCustomerModel;
use OsOrderItemModel;
use OsOrderModel;
use OsOrdersHelper;

if (!\defined('ABSPATH')) {
    exit;
}


final class LatePointService
{
    private NodeInfoProvider $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function createBooking(): array
    {
        return $this->handleBooking();
    }

    public function updateBooking(): array
    {
        return $this->handleBooking(true);
    }

    public function cancelBooking(): array
    {
        if ($validationResponse = LatePointHelper::validateClassExistence('booking')) {
            return $validationResponse;
        }

        $fields = $this->nodeInfoProvider->getFieldMapData();
        $rules = [
            'booking_id' => ['required', 'integer']
        ];

        if ($validation = LatePointHelper::validateFieldMap($fields, $rules)) {
            return $validation;
        }

        $booking = new OsBookingModel((int) $fields['booking_id']);
        if (!isset($booking->id) || empty($booking->id)) {
            return [
                'response'    => __('Booking not found.', 'bit-pi'),
                'payload'     => $fields,
                'status_code' => 404
            ];
        }

        if ($booking->update_status('cancelled')) {
            return [
                'response'    => LatePointHelper::prepareData($booking),
                'payload'     => $fields,
                'status_code' => 200
            ];
        }

        return [
            'response'    => __('Booking could not be cancelled.', 'bit-pi'),
            'payload'     => $fields,
            'status_code' => 400
        ];
    }

    public function findBookingById(): array
    {
        if ($validationResponse = LatePointHelper::validateClassExistence('booking')) {
            return $validationResponse;
        }

        $fields = $this->nodeInfoProvider->getFieldMapData();
        $rules = [
            'booking_id' => ['required', 'integer']
        ];

        if ($validation = LatePointHelper::validateFieldMap($fields, $rules)) {
            return $validation;
        }

        $booking = new OsBookingModel((int) $fields['booking_id']);

        if (!isset($booking->id) || empty($booking->id)) {
            return [
                'response'    => __('Booking not found.', 'bit-pi'),
                'payload'     => $fields,
                'status_code' => 404
            ];
        }

        return [
            'response'    => LatePointHelper::formatBookingData($booking),
            'payload'     => $fields,
            'status_code' => 200
        ];
    }

    public function createAgent(): array
    {
        if ($validationResponse = LatePointHelper::validateClassExistence('agent')) {
            return $validationResponse;
        }

        $fields = $this->nodeInfoProvider->getFieldMapData();
        $rules = [
            'first_name' => ['required', 'sanitize:text'],
            'last_name'  => ['required', 'sanitize:text'],
            'email'      => ['required', 'sanitize:email']
        ];

        if ($validation = LatePointHelper::validateFieldMap($fields, $rules)) {
            return $validation;
        }

        if (isset($fields['wp_user_id'])) {
            $fields['wp_user_id'] = (int) $fields['wp_user_id'];
        }

        $agent = new OsAgentModel();
        $agent->set_data($fields);

        if (!$agent->save()) {
            [
                'response'    => __('Agent could not be created.', 'bit-pi'),
                'payload'     => $fields,
                'status_code' => 400
            ];
        }

        if (isset($fields['service_ids'])) {
            $services = [];
            $serviceIds = LatePointHelper::parseDelimitedValues($fields['service_ids'] ?? '');

            foreach ($serviceIds as $serviceId) {
                $services['service_' . $serviceId] = [
                    'location_1' => [
                        'connected' => 'yes'
                    ]
                ];
            }

            if (\count($services) > 0 && !$agent->save_locations_and_services($services)) {
                return [
                    'response'    => __('Agent services could not be assigned.', 'bit-pi'),
                    'payload'     => $fields,
                    'status_code' => 400
                ];
            }
        }

        return [
            'response'    => LatePointHelper::prepareData($agent),
            'payload'     => $fields,
            'status_code' => 201
        ];
    }

    public function createCustomer(): array
    {
        if ($validationResponse = LatePointHelper::validateClassExistence('customer')) {
            return $validationResponse;
        }

        $fields = $this->nodeInfoProvider->getFieldMapData();
        $rules = [
            'first_name' => ['required', 'sanitize:text'],
            'last_name'  => ['required', 'sanitize:text'],
            'email'      => ['required', 'sanitize:email']
        ];

        if ($validation = LatePointHelper::validateFieldMap($fields, $rules)) {
            return $validation;
        }

        $customer = new OsCustomerModel();
        $customer->set_data($fields);

        if (!$customer->save()) {
            return [
                'response'    => __('Customer could not be created.', 'bit-pi'),
                'payload'     => $fields,
                'status_code' => 400
            ];
        }

        return [
            'response'    => LatePointHelper::formatCustomerData($customer),
            'payload'     => $fields,
            'status_code' => 201
        ];
    }

    public function findAgentByEmail(): array
    {
        return $this->findEntityByEmail('agent');
    }

    public function findCustomerByEmail(): array
    {
        return $this->findEntityByEmail('customer');
    }

    public function createOrder(): array
    {
        if ($validationResponse = LatePointHelper::validateClassExistence(['bundle', 'customer', 'order', 'order_item'])) {
            return $validationResponse;
        }

        $fields = $this->nodeInfoProvider->getFieldMapData();
        $rules = [
            'bundle_id'     => ['required', 'integer'],
            'customer_type' => ['required', 'string']
        ];

        if ($validation = LatePointHelper::validateFieldMap($fields, $rules)) {
            return $validation;
        }

        $bundle = new OsBundleModel((int) $fields['bundle_id']);
        if (!$bundle->id) {
            return [
                'response'    => __('Invalid bundle ID.', 'bit-pi'),
                'payload'     => $fields,
                'status_code' => 404
            ];
        }

        $customer = $this->resolveCustomer($fields);
        if (LatePointHelper::isError($customer)) {
            return [
                'response'    => $customer,
                'payload'     => $fields,
                'status_code' => $customer['status_code']
            ];
        }

        $order = new OsOrderModel();
        $order->status = $fields['status'] ?? 'open';
        $order->fulfillment_status = $fields['fulfillment_status'] ?? $order->get_default_fulfillment_status();
        $order->customer_id = $customer->id;
        $order->payment_status = $fields['payment_status'] ?? 'not_paid';

        if (!$order->save()) {
            return LatePointHelper::modelErrorResponse($order, $fields, __('Order could not be created.', 'bit-pi'));
        }

        $orderItem = new OsOrderItemModel();
        $orderItem->variant = \defined('LATEPOINT_ITEM_VARIANT_BUNDLE') ? LATEPOINT_ITEM_VARIANT_BUNDLE : 'bundle';
        $orderItem->order_id = $order->id;

        if (!$orderItem->save()) {
            return LatePointHelper::modelErrorResponse($orderItem, $fields, __('Bundle item could not be created.', 'bit-pi'));
        }

        $orderItem->item_data = wp_json_encode(['bundle_id' => $bundle->id]);
        $orderItem->recalculate_prices();
        $order->total = $orderItem->total;
        $order->subtotal = $orderItem->subtotal;
        $order->save();
        $orderItem->save();

        do_action('latepoint_order_created', $order);

        $response = [
            'bundle' => LatePointHelper::prepareData($bundle),
            'order'  => LatePointHelper::prepareData($order)
        ];

        return [
            'response'    => $response,
            'payload'     => $fields,
            'status_code' => 201
        ];
    }

    public function listBundles(): array
    {
        global $wpdb;

        if (!$wpdb) {
            return [
                'response'    => __('Unable to access database.', 'bit-pi'),
                'payload'     => [],
                'status_code' => 500
            ];
        }

        $bundles = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}latepoint_bundles"
            ),
            ARRAY_A
        );

        if (empty($bundles)) {
            return [
                'response'    => __('No bundles found.', 'bit-pi'),
                'payload'     => [],
                'status_code' => 200
            ];
        }

        return [
            'response'    => $bundles,
            'payload'     => [],
            'status_code' => 200
        ];
    }

    public function createCoupon(): array
    {
        if ($validationResponse = LatePointHelper::validateClassExistence('coupon')) {
            return $validationResponse;
        }

        $fields = $this->nodeInfoProvider->getFieldMapData();
        $rules = [
            'code'           => ['required', 'sanitize:text'],
            'discount_type'  => ['required', 'sanitize:text'],
            'discount_value' => ['required', 'integer'],
        ];

        if ($validation = LatePointHelper::validateFieldMap($fields, $rules)) {
            return $validation;
        }

        $coupon = new OsCouponModel();

        $coupon->set_data($this->buildCouponPayload($fields));

        if (!$coupon->save()) {
            return LatePointHelper::modelErrorResponse($coupon, $fields, __('Coupon could not be created.', 'bit-pi'));
        }

        return [
            'response'    => LatePointHelper::prepareData($coupon),
            'payload'     => $fields,
            'status_code' => 201
        ];
    }

    public function updateCoupon(): array
    {
        if ($validationResponse = LatePointHelper::validateClassExistence('coupon')) {
            return $validationResponse;
        }

        $fields = $this->nodeInfoProvider->getFieldMapData();
        $rules = [
            'coupon_id' => ['required', 'integer']
        ];

        if ($validation = LatePointHelper::validateFieldMap($fields, $rules)) {
            return $validation;
        }

        $coupon = new OsCouponModel((int) $fields['coupon_id']);

        if (!$coupon->id) {
            return [
                'response'    => __('Coupon not found.', 'bit-pi'),
                'payload'     => $fields,
                'status_code' => 404
            ];
        }

        $payload = $this->buildCouponPayload($fields, $coupon);
        $coupon->set_data($payload);

        if (!$coupon->save()) {
            return [
                'response'    => __('Coupon could not be updated.', 'bit-pi'),
                'payload'     => $fields,
                'status_code' => 400
            ];
        }

        return [
            'response'    => LatePointHelper::prepareData($coupon),
            'payload'     => $fields,
            'status_code' => 201
        ];
    }

    private function handleBooking(bool $isUpdate = false): array
    {
        if ($validationResponse = LatePointHelper::validateClassExistence(['booking', 'customer', 'order', 'order_item', 'order_helper'])) {
            return $validationResponse;
        }

        $fields = $this->nodeInfoProvider->getFieldMapData();

        if ($isUpdate) {
            $rules = ['booking_id' => ['required', 'integer']];
        } else {
            $rules = [
                'agent_id'      => ['required', 'integer'],
                'location_id'   => ['required', 'integer'],
                'start_date'    => ['required', 'date'],
                'start_time'    => ['required', 'string'],
                'customer_type' => ['required', 'string']
            ];
        }

        $rules['service_id'] = ['required', 'integer'];

        if ($validation = LatePointHelper::validateFieldMap($fields, $rules)) {
            return $validation;
        }

        try {
            $booking = $isUpdate ? $this->loadBooking($fields) : new OsBookingModel();
            if (LatePointHelper::isError($booking)) {
                return [
                    'response'    => $booking,
                    'payload'     => $fields,
                    'status_code' => $booking['status_code']
                ];
            }

            if ($isUpdate) {
                $oldBooking = clone $booking;
            }

            $bookingPayload = $this->buildBookingPayload($fields, $isUpdate);
            $booking->set_data($bookingPayload);

            if (!$isUpdate) {
                $customer = $this->resolveCustomer($fields, $isUpdate);
                if (LatePointHelper::isError($customer)) {
                    return [
                        'response'    => $customer,
                        'payload'     => $fields,
                        'status_code' => $customer['status_code']
                    ];
                }

                $order = $this->createOrderForBooking($fields, $customer);
                if (LatePointHelper::isError($order)) {
                    return [
                        'response'    => $order,
                        'payload'     => $fields,
                        'status_code' => $order['status_code']
                    ];
                }

                $orderItem = $this->createOrderItem($order, $fields);
                if (LatePointHelper::isError($orderItem)) {
                    return [
                        'response'    => $orderItem,
                        'payload'     => $fields,
                        'status_code' => $orderItem['status_code']
                    ];
                }

                $booking->customer_id = $order->customer_id;
                $booking->order_item_id = $orderItem->id;
                $booking->set_utc_datetimes();
            }

            if (!$booking->save()) {
                return LatePointHelper::modelErrorResponse(
                    $booking,
                    $fields,
                    $isUpdate
                    ? __('Booking could not be updated.', 'bit-pi')
                    : __('Booking could not be created.', 'bit-pi')
                );
            }

            $response = LatePointHelper::formatBookingData($booking);

            if (!$isUpdate) {
                $orderItem->item_data = $booking->generate_item_data();
                $orderItem->recalculate_prices();
                $order->total = $orderItem->total;
                $order->subtotal = $orderItem->subtotal;
                $order->save();
                $orderItem->save();

                $response['order'] = LatePointHelper::formatOrderData($order);

                do_action('latepoint_booking_created', $booking);
                do_action('latepoint_order_created', $order);
            } else {
                do_action('latepoint_booking_updated', $booking, $oldBooking);
            }

            return [
                'response'    => $response,
                'payload'     => $fields,
                'status_code' => $isUpdate ? 200 : 201
            ];
        } catch (Exception $e) {
            return [
                'response'    => $e->getMessage(),
                'payload'     => $fields,
                'status_code' => 500
            ];
        }
    }

    private function loadBooking(array $fields)
    {
        $booking = new OsBookingModel((int) $fields['booking_id']);

        if (empty($booking->id)) {
            return [
                'response'    => __('Booking not found.', 'bit-pi'),
                'payload'     => $fields,
                'status_code' => 404
            ];
        }

        return $booking;
    }

    private function resolveCustomer(array $fields, bool $isUpdate = false)
    {
        if (isset($fields['customer_type']) && $fields['customer_type'] === 'existing') {
            $customerId = (int) ($fields['customer_id'] ?? 0);

            if (!$customerId) {
                return [
                    'response'    => __('Customer ID is required for existing customers.', 'bit-pi'),
                    'payload'     => $fields,
                    'status_code' => 400
                ];
            }

            $customer = new OsCustomerModel($customerId);

            if (empty($customer->id)) {
                return [
                    'response'    => __('Customer not found.', 'bit-pi'),
                    'payload'     => $fields,
                    'status_code' => 404
                ];
            }

            return $customer;
        }

        if (!$isUpdate) {
            $customerRules = [
                'customer_first_name' => ['required', 'sanitize:text'],
                'customer_last_name'  => ['required', 'sanitize:text'],
                'customer_email'      => ['required', 'sanitize:email']
            ];

            if ($validation = LatePointHelper::validateFieldMap($fields, $customerRules)) {
                return $validation;
            }
        }

        $customerParams = [
            'first_name' => $fields['customer_first_name'] ?? '',
            'last_name'  => $fields['customer_last_name'] ?? '',
            'email'      => $fields['customer_email'] ?? '',
            'phone'      => $fields['customer_phone'] ?? '',
            'notes'      => $fields['customer_notes'] ?? ''
        ];

        $customer = new OsCustomerModel();
        $existing = $customer->where(['email' => $customerParams['email']])->set_limit(1)->get_results_as_models();

        if (isset($existing->id) && $existing->id) {
            return new OsCustomerModel($existing->id);
        }

        $customer->set_data($customerParams);

        if (!$customer->save()) {
            return LatePointHelper::modelErrorResponse($customer, $fields, __('Customer could not be saved.', 'bit-pi'));
        }

        return $customer;
    }

    private function buildBookingPayload(array $fields, bool $isUpdate = false): array
    {
        $defaults = [
            'agent_id'         => 0,
            'service_id'       => 0,
            'buffer_before'    => 0,
            'buffer_after'     => 0,
            'total_attendees'  => (!$isUpdate) ? 1 : 0,
            'status'           => '',
            'customer_comment' => '',
            'payment_status'   => (!$isUpdate) ? 'not_paid' : '',
            'location_id'      => null,
            'start_date'       => '',
            'start_time'       => null,
            'end_time'         => null,
        ];

        $fields = array_merge($defaults, $fields);

        $fields['start_time'] = LatePointHelper::convertTimeToMinutes($fields['start_time'] ?? null);
        $fields['end_time'] = LatePointHelper::convertTimeToMinutes($fields['end_time'] ?? null);

        if ($fields['start_date']) {
            $fields['start_date'] = gmdate('Y-m-d', strtotime($fields['start_date']));
        }

        $payload = [
            'agent_id'         => (int) $fields['agent_id'],
            'service_id'       => (int) $fields['service_id'],
            'buffer_before'    => (int) $fields['buffer_before'],
            'buffer_after'     => (int) $fields['buffer_after'],
            'total_attendees'  => (int) $fields['total_attendees'],
            'status'           => $fields['status'],
            'customer_comment' => $fields['customer_comment'],
            'payment_status'   => $fields['payment_status'],
            'location_id'      => $fields['location_id'] ? (int) $fields['location_id'] : null,
            'start_date'       => $fields['start_date'],
            'start_time'       => $fields['start_time'],
            'end_time'         => $fields['end_time'],
        ];

        if (!$isUpdate) {
            $payload['source_url'] = Config::get('SITE_URL');
        }

        return $isUpdate ? array_filter($payload) : $payload;
    }

    private function createOrderForBooking(array $fields, OsCustomerModel $customer)
    {
        $order = new OsOrderModel();

        $order->status = $fields['order_status'] ?? OsOrdersHelper::get_default_order_status();
        $order->fulfillment_status = $fields['fulfillment_status'] ?? $order->get_default_fulfillment_status();
        $order->customer_comment = $fields['customer_comment'] ?? '';
        $order->customer_id = $customer->id;
        $order->payment_status = $fields['payment_status'] ?? 'not_paid';
        if (!$order->save()) {
            return LatePointHelper::modelErrorResponse($order, $fields, __('Order could not be created.', 'bit-pi'));
        }

        return $order;
    }

    private function createOrderItem(OsOrderModel $order, array $payload)
    {
        $orderItem = new OsOrderItemModel();

        $orderItem->variant = 'booking';
        $orderItem->order_id = $order->id;

        if (!$orderItem->save()) {
            return LatePointHelper::modelErrorResponse($orderItem, $payload, __('Order item could not be created.', 'bit-pi'));
        }

        return $orderItem;
    }

    private function buildCouponPayload(array $fields, ?OsCouponModel $coupon = null): array
    {
        return [
            'code'           => $fields['code'] ?? ($coupon->code ?? ''),
            'name'           => $fields['name'] ?? ($coupon->name ?? ''),
            'discount_value' => $fields['discount_value'] ?? ($coupon->discount_value ?? ''),
            'discount_type'  => $fields['discount_type'] ?? ($coupon->discount_type ?? ''),
            'status'         => $fields['status'] ?? ($coupon->status ?? ''),
            'rules'          => wp_json_encode(
                [
                    'limit_per_customer' => $fields['limit_per_customer'] ?? ($coupon ? $coupon->get_rule('limit_per_customer') : ''),
                    'limit_total'        => $fields['limit_total'] ?? ($coupon ? $coupon->get_rule('limit_total') : ''),
                    'orders_more'        => $fields['orders_more'] ?? ($coupon ? $coupon->get_rule('orders_more') : ''),
                    'orders_less'        => $fields['orders_less'] ?? ($coupon ? $coupon->get_rule('orders_less') : ''),
                    'agent_ids'          => LatePointHelper::parseDelimitedValues($fields['agent_ids'] ?? ($coupon ? $coupon->get_rule('agent_ids') : '')),
                    'customer_ids'       => LatePointHelper::parseDelimitedValues($fields['customer_ids'] ?? ($coupon ? $coupon->get_rule('customer_ids') : '')),
                    'service_ids'        => LatePointHelper::parseDelimitedValues($fields['service_ids'] ?? ($coupon ? $coupon->get_rule('service_ids') : ''))
                ]
            )
        ];
    }

    private function findEntityByEmail(string $type): array
    {
        if ($validationResponse = LatePointHelper::validateClassExistence($type)) {
            return $validationResponse;
        }

        $fields = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'email' => ['required', 'sanitize:email']
        ];

        if ($validation = LatePointHelper::validateFieldMap($fields, $rules)) {
            return $validation;
        }

        $classMap = [
            'agent'    => OsAgentModel::class,
            'customer' => OsCustomerModel::class
        ];

        $modelClass = $classMap[$type] ?? null;

        if (!$modelClass) {
            return [
                'response'    => __('Invalid entity type.', 'bit-pi'),
                'payload'     => $fields,
                'status_code' => 400
            ];
        }

        $model = new $modelClass();
        $record = $model->where(['email' => $fields['email']])->set_limit(1)->get_results(ARRAY_A);

        if (!$record) {
            return [
                'response'    => __('No record found.', 'bit-pi'),
                'payload'     => $fields,
                'status_code' => 404
            ];
        }

        unset($record['password']);

        if ($type === 'customer') {
            $record['custom_fields'] = LatePointHelper::fetchCustomerMeta((int) $record['id']);
        }

        if ($type === 'agent') {
            $agent = new $modelClass($record['id']);
            $record['services'] = LatePointHelper::prepareData($agent->get_services());
        }

        return [
            'response'    => $record,
            'payload'     => $fields,
            'status_code' => 200
        ];
    }
}
