<?php

namespace BitApps\PiPro\src\Integrations\AcademyLms;

use Academy\Helper;
use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;

if (!\defined('ABSPATH')) {
    exit;
}


final class AcademyLmsService
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    /**
     * Enroll User to Course.
     *
     * @return array
     */
    public function enrollUserToCourse()
    {
        return $this->handleCourseEnrollment('enroll');
    }

    /**
     * Unenroll User from Course.
     *
     * @return array
     */
    public function unenrollUserFromCourse()
    {
        return $this->handleCourseEnrollment('unenroll');
    }

    /**
     * Handle Course Enrollment and Unenrollment.
     *
     * @param string $enrollmentType
     *
     * @return array
     */
    private function handleCourseEnrollment($enrollmentType)
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'course_id'  => ['required', 'integer'],
            'user_email' => ['required', 'email'],
        ];

        $errors = AcademyLmsHelper::validateFieldMap($fieldMappings, $rules);

        if ($errors) {
            return $errors;
        }

        $courseId = (int) $fieldMappings['course_id'];
        $userId = email_exists($fieldMappings['user_email']);

        if (!$userId) {
            return [
                'response'    => __('User not found with the provided email.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 404
            ];
        }

        $isEnrolled = Helper::is_enrolled($courseId, $userId);

        switch ($enrollmentType) {
            case 'enroll':
                if ($isEnrolled) {
                    return [
                        'response'    => __('User already enrolled in course.', 'bit-pi'),
                        'payload'     => $fieldMappings,
                        'status_code' => 400
                    ];
                }
                if (!Helper::do_enroll($courseId, $userId)) {
                    return [
                        'response'    => __('Failed to enroll user in course.', 'bit-pi'),
                        'payload'     => $fieldMappings,
                        'status_code' => 500
                    ];
                }

                break;

            case 'unenroll':
                if (!$isEnrolled) {
                    return [
                        'response'    => __('User is not enrolled in course.', 'bit-pi'),
                        'payload'     => $fieldMappings,
                        'status_code' => 400
                    ];
                }

                Helper::cancel_course_enroll($courseId, $userId);

                if (Helper::is_enrolled($courseId, $userId)) {
                    return [
                        'response'    => __('Failed to unenroll user from course.', 'bit-pi'),
                        'payload'     => $fieldMappings,
                        'status_code' => 500
                    ];
                }

                break;
        }


        $response = [
            'user_id'   => $userId,
            'course_id' => $courseId,
            'user'      => Utility::getUserInfo($userId),
        ];

        return [
            'response'    => $response,
            'payload'     => $fieldMappings,
            'status_code' => 200
        ];
    }
}
