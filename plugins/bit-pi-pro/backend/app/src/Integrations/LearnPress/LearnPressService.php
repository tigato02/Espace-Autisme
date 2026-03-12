<?php

namespace BitApps\PiPro\src\Integrations\LearnPress;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\PiPro\Deps\BitApps\WPValidator\Validator;
use LP_Order;
use LP_User_Item_Course;

if (!\defined('ABSPATH')) {
    exit;
}

final class LearnPressService
{
    private $nodeInfoProvider;

    private $fieldMappings;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
        $this->fieldMappings = $this->nodeInfoProvider->getFieldMapData();
    }

    /**
     * Enroll User to Course.
     *
     * @return array
     */
    public function enrollUserToCourse()
    {
        $validationError = $this->validateFieldMap();
        if ($validationError) {
            return $validationError;
        }

        $courseId = (int) $this->fieldMappings['course_id'];
        $user = get_user_by('email', $this->fieldMappings['user_email']);

        if (!$user) {
            return [
                'response'    => __('User not found.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        $userId = $user->ID;
        $learnPressUser = learn_press_get_user($userId);
        $course = learn_press_get_course($courseId);

        if (!$course || !$course->exists()) {
            return [
                'response'    => __('Course not found.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        if ($learnPressUser->has_enrolled_course($courseId)) {
            return [
                'response'    => __('User already enrolled in course.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 400
            ];
        }

        $orderId = $this->createOrder($userId);
        if (!$this->enrollUserInCourse($userId, $courseId, $orderId)) {
            return [
                'response'    => __('Cannot enroll user to course.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 500
            ];
        }

        do_action('learnpress/user/course-enrolled', $orderId, $courseId, $userId);

        $response = $this->buildResponse($userId, $courseId, $orderId);

        return [
            'response'    => $response,
            'payload'     => $this->fieldMappings,
            'status_code' => 200
        ];
    }

    /**
     * Unenroll User from Course.
     *
     * @return array
     */
    public function unenrollUserFromCourse()
    {
        $validationError = $this->validateFieldMap();
        if ($validationError) {
            return $validationError;
        }

        $courseId = (int) $this->fieldMappings['course_id'];
        $user = get_user_by('email', $this->fieldMappings['user_email']);

        if (!$user) {
            return [
                'response'    => __('User not found.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        $userId = $user->ID;
        $learnPressUser = learn_press_get_user($userId);
        $course = learn_press_get_course($courseId);

        if (!$course || !$course->exists()) {
            return [
                'response'    => __('Course not found.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        if (!$learnPressUser->has_enrolled_course($courseId)) {
            return [
                'response'    => __('User is not enrolled in course.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 400
            ];
        }

        learn_press_delete_user_data($userId, $courseId);

        $response = $this->buildResponse($userId, $courseId);

        return [
            'response'    => $response,
            'payload'     => $this->fieldMappings,
            'status_code' => 200
        ];
    }

    /**
     * Validate field map.
     *
     * @return null|array
     */
    private function validateFieldMap()
    {
        $validationRules = [
            'user_email' => ['required', 'email'],
            'course_id'  => ['required', 'integer'],
        ];

        $validator = new Validator();
        $validation = $validator->make($this->fieldMappings, $validationRules);

        if ($validation->fails()) {
            return [
                'response'    => $validation->errors(),
                'payload'     => $this->fieldMappings,
                'status_code' => 400
            ];
        }
    }

    /**
     * Create Order for Enrollment.
     *
     * @param int $userId
     *
     * @return int $orderId
     */
    private function createOrder($userId)
    {
        $order = new LP_Order();
        $order->set_customer_note(__('Order created Successfully', 'bit-pi'));
        $order->set_status('pending');
        $order->set_total(0);
        $order->set_subtotal(0);
        $order->set_user_ip_address(learn_press_get_ip());
        $order->set_user_agent(learn_press_get_user_agent());
        $order->set_user_id($userId);

        return $order->save();
    }

    /**
     * Enroll user in course.
     *
     * @param int $userId
     * @param int $courseId
     * @param int $orderId
     *
     * @return bool
     */
    private function enrollUserInCourse($userId, $courseId, $orderId)
    {
        $userItemData = [
            'user_id'    => $userId,
            'item_id'    => $courseId,
            'ref_id'     => $orderId,
            'status'     => 'enrolled',
            'graduation' => 'in-progress',
            'start_time' => current_time('mysql', true),
        ];

        $userItemNew = new LP_User_Item_Course($userItemData);

        return $userItemNew->update();
    }

    /**
     * Success response after enrollment.
     *
     * @param int $userId
     * @param int $courseId
     * @param null|int $orderId
     *
     * @return array
     */
    private function buildResponse($userId, $courseId, $orderId = null)
    {
        $response = [
            'user_id'    => $userId,
            'course_id'  => $courseId,
            'user'       => Utility::getUserInfo($userId),
            'course'     => get_post($courseId),
            'course_url' => get_permalink($courseId),
        ];

        if ($orderId) {
            $response['order_id'] = $orderId;
        }

        return $response;
    }
}
