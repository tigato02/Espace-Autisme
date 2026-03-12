<?php

namespace BitApps\PiPro\src\Integrations\TutorLms;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use Tutor\Models\CourseModel;

if (!\defined('ABSPATH')) {
    exit;
}

final class TutorLmsServices
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    /**
     * Enroll user in a course.
     */
    public function enrollUserInCourse()
    {
        if (!self::isPluginActive()) {
            // translators: %s: Plugin name
            return Utility::formatResponseData(400, [], \sprintf(__('%s is not installed or activated', 'bit-pi'), 'Tutor LMS'));
        }

        $courseId = $this->nodeInfoProvider->getFieldMapConfigs('course-id.value') ?? '';

        $fields = $this->nodeInfoProvider->getFieldMapData();

        $userEmail = $fields['userEmail'] ?? '';

        if (empty($courseId)) {
            return Utility::formatResponseData(422, $fields, 'Course ID is required');
        }

        // If no email provided, use current user's email
        if (empty($userEmail)) {
            $currentUser = wp_get_current_user();

            if (!$currentUser || !$currentUser->user_email) {
                return Utility::formatResponseData(422, $fields, 'No user email provided and no current user found');
            }

            $userEmail = $currentUser->user_email;
        }

        // Get user by email
        $user = get_user_by('email', $userEmail);

        if (!$user) {
            return Utility::formatResponseData(404, $fields, 'User not found with the provided email');
        }

        $userId = $user->ID;

        // Check if course exists
        $course = get_post($courseId);

        if (!$course || $course->post_type !== 'courses') {
            return Utility::formatResponseData(404, $fields, 'Course not found');
        }

        $enrollmentId = tutor_utils()->do_enroll($courseId, false, $userId);

        if (is_wp_error($enrollmentId)) {
            return Utility::formatResponseData(400, $fields, $enrollmentId->get_error_message());
        }

        return Utility::formatResponseData(
            200,
            $fields,
            [
                'enrollment_id' => $enrollmentId,
                'user_id'       => $userId,
                'user_email'    => $userEmail,
                'course_id'     => $courseId,
                'message'       => __('User enrolled successfully', 'bit-pi')
            ],
            $fields
        );
    }

    /**
     * Unenroll user from a course.
     */
    public function unenrollUserFromCourse()
    {
        if (!self::isPluginActive()) {
            // translators: %s: Plugin name
            return Utility::formatResponseData(400, [], \sprintf(__('%s is not installed or activated', 'bit-pi'), 'Tutor LMS'));
        }

        $courseId = $this->nodeInfoProvider->getFieldMapConfigs('course-id.value') ?? '';

        $fields = $this->nodeInfoProvider->getFieldMapData();

        $userEmail = $fields['userEmail'] ?? '';

        if (empty($courseId)) {
            return Utility::formatResponseData(422, $fields, __('Course ID is required', 'bit-pi'));
        }

        if (empty($userEmail)) {
            $currentUser = wp_get_current_user();
            if (!$currentUser || !$currentUser->user_email) {
                return Utility::formatResponseData(422, $fields, 'No user email provided and no current user found');
            }
            $userEmail = $currentUser->user_email;
        }

        $user = get_user_by('email', $userEmail);

        if (!$user) {
            return Utility::formatResponseData(404, $fields, 'User not found with the provided email');
        }

        $userId = $user->ID;

        $isEnrollment = tutor_utils()->is_enrolled($courseId, $userId);

        if (!$isEnrollment) {
            return Utility::formatResponseData(404, $fields, 'User is not enrolled in this course');
        }

        tutor_utils()->cancel_course_enrol($courseId, $userId);

        return Utility::formatResponseData(
            200,
            $fields,
            [
                'user_id'    => $userId,
                'user_email' => $userEmail,
                'course_id'  => $courseId,
                'message'    => __('User unenrolled successfully', 'bit-pi')
            ]
        );
    }

    /**
     * Mark course as complete.
     */
    public function markCourseComplete()
    {
        if (!self::isPluginActive()) {
            // translators: %s: Plugin name
            return Utility::formatResponseData(400, [], \sprintf(__('%s is not installed or activated', 'bit-pi'), 'Tutor LMS'));
        }

        $fields = $this->nodeInfoProvider->getFieldMapData();

        $userId = $fields['userId'] ?? '';

        $courseId = $fields['courseId'] ?? '';

        if (empty($userId) || empty($courseId)) {
            return Utility::formatResponseData(422, $fields, 'User ID and Course ID are required');
        }


        $courseCompletionProcess = tutils()->get_option('course_completion_process');

        if ($courseId === 'any') {
            $courses = tutils()->get_active_courses_by_user($userId);

            if ($courses && isset($courses->posts)) {
                foreach ($courses->posts as $course) {
                    $this->courseComplete($course->ID, $userId, $courseCompletionProcess);
                }
            }
        } else {
            $this->courseComplete($courseId, $userId, $courseCompletionProcess);
        }

        return Utility::formatResponseData(
            200,
            $fields,
            [
                'user_id' => $userId,
                'message' => __('Course marked as complete successfully', 'bit-pi')
            ]
        );
    }

    /**
     * List enrolled users for a course.
     */
    public function listEnrolledUsers()
    {
        if (!self::isPluginActive()) {
            // translators: %s: Plugin name
            return Utility::formatResponseData(400, [], \sprintf(__('%s is not installed or activated', 'bit-pi'), 'Tutor LMS'));
        }

        $courseId = (string) $this->nodeInfoProvider->getFieldMapConfigs('course-id.value');

        if (empty($courseId)) {
            return Utility::formatResponseData(422, $courseId, 'Course ID is required');
        }

        if ($courseId === 'any') {
            $courseId = '';
        }

        // Get enrolled users using Tutor LMS function
        $enrolledUsers = tutor_utils()->get_students(0, 10, '', $courseId);

        if (is_wp_error($enrolledUsers)) {
            return Utility::formatResponseData(400, $courseId, $enrolledUsers->get_error_message());
        }
        // Format user data
        $formattedUsers = [];

        if (\is_array($enrolledUsers)) {
            foreach ($enrolledUsers as $enrolledUser) {
                $formattedUsers[] = [
                    'user_id'      => $enrolledUser->ID,
                    'username'     => $enrolledUser->user_login,
                    'display_name' => $enrolledUser->display_name,
                    'email'        => $enrolledUser->user_email,
                    'first_name'   => $enrolledUser->first_name ?? '',
                    'last_name'    => $enrolledUser->last_name ?? ''
                ];
            }
        }

        return Utility::formatResponseData(
            200,
            $courseId,
            [
                'course_id' => $courseId,
                'users'     => $formattedUsers,
                'message'   => __('Enrolled users retrieved successfully', 'bit-pi')
            ]
        );
    }

    /**
     * Mark a lesson as complete for a user.
     *
     * @return array
     */
    public function markLessonComplete()
    {
        if (!self::isPluginActive()) {
            // translators: %s: Plugin name
            return Utility::formatResponseData(400, [], \sprintf(__('%s is not installed or activated', 'bit-pi'), 'Tutor LMS'));
        }

        $fields = $this->nodeInfoProvider->getFieldMapData();

        $courseId = $fields['courseId'] ?? '';

        $lessonId = $fields['lessonId'] ?? '';

        $userEmail = $fields['userEmail'] ?? '';

        if (empty($courseId)) {
            return Utility::formatResponseData(422, $fields, 'Course ID is required');
        }

        if (empty($lessonId)) {
            return Utility::formatResponseData(422, $fields, 'Lesson ID is required');
        }

        if (empty($userEmail)) {
            $currentUser = wp_get_current_user();

            if (!$currentUser || !$currentUser->user_email) {
                return Utility::formatResponseData(422, $fields, 'No user email provided and no current user found');
            }

            $userEmail = $currentUser->user_email;
        }

        $user = get_user_by('email', $userEmail);
        if (!$user) {
            return Utility::formatResponseData(404, $fields, 'User not found with the provided email');
        }

        $course = get_post($courseId);

        if (!$course || $course->post_type !== 'courses') {
            return Utility::formatResponseData(404, $fields, 'Course not found');
        }

        $lesson = get_post($lessonId);
        if (!$lesson || $lesson->post_type !== 'lesson') {
            return Utility::formatResponseData(404, $fields, 'Lesson not found');
        }

        $isEnrolled = tutor_utils()->is_enrolled($courseId, $user->ID);

        if (!$isEnrolled) {
            return Utility::formatResponseData(400, $fields, 'User is not enrolled in this course');
        }

        $result = tutor_utils()->mark_lesson_complete($lessonId, $user->ID);

        if (is_wp_error($result)) {
            return Utility::formatResponseData(400, $fields, $result->get_error_message());
        }

        return Utility::formatResponseData(
            200,
            $fields,
            [
                'course_id'    => $courseId,
                'course_title' => $course->post_title,
                'lesson_id'    => $lessonId,
                'lesson_title' => $lesson->post_title,
                'user_id'      => $user->ID,
                'user_email'   => $userEmail,
                'message'      => __('Lesson marked as complete successfully', 'bit-pi')
            ]
        );
    }

    /**
     * Reset user course progress.
     *
     * @return array
     */
    public function resetUserCourseProgress()
    {
        if (!self::isPluginActive()) {
            // translators: %s: Plugin name
            return Utility::formatResponseData(400, [], \sprintf(__('%s is not installed or activated', 'bit-pi'), 'Tutor LMS'));
        }

        $fields = $this->nodeInfoProvider->getFieldMapData();

        $courseId = $fields['courseId'] ?? '';

        $userEmail = $fields['userEmail'] ?? '';

        if (empty($courseId)) {
            return Utility::formatResponseData(422, $fields, 'Course ID is required');
        }

        // If no email provided, use current user's email
        if (empty($userEmail)) {
            $currentUser = wp_get_current_user();

            if (!$currentUser || !$currentUser->user_email) {
                return Utility::formatResponseData(422, $fields, 'No user email provided and no current user found');
            }

            $userEmail = $currentUser->user_email;
        }

        $user = get_user_by('email', $userEmail);

        if (!$user) {
            return Utility::formatResponseData(404, $fields, 'User not found with the provided email');
        }

        if ($courseId === 'any') {
            $coursesEnrolled = tutils()->get_enrolled_courses_ids_by_user((int) $user->ID);

            if ($coursesEnrolled) {
                foreach ($coursesEnrolled as $courseId) {
                    tutils()->delete_course_progress($courseId, (int) $user->ID);
                }
            }
        } else {
            $course = get_post($courseId);

            if (!$course || $course->post_type !== 'courses') {
                return Utility::formatResponseData(404, $fields, 'Course not found');
            }

            tutils()->delete_course_progress((int) $courseId, (int) $user->ID);
        }


        return Utility::formatResponseData(
            200,
            $fields,
            [
                'user_id' => $user->ID,
                'message' => __('Course progress reset successfully', 'bit-pi')
            ]
        );
    }

    private function courseComplete($courseId, $userId, $courseCompletionProcess = '')
    {
        if ($courseCompletionProcess === 'strict') {
            $this->lessonComplete($courseId, 'all', $userId);
        }

        CourseModel::mark_course_as_completed((int) $courseId, (int) $userId);
    }

    private function lessonComplete($courseId, $lessonId, $userId)
    {
        if ($lessonId === 'all') {
            $lessonIds = tutils()->get_course_content_ids_by(tutor()->lesson_post_type, tutor()->course_post_type, (int) $courseId);

            if (\count($lessonIds) > 0) {
                foreach ($lessonIds as $lessonId) {
                    tutils()->mark_lesson_complete((int) $lessonId, (int) $userId);
                }
            }
        } else {
            tutils()->mark_lesson_complete((int) $lessonId, (int) $userId);
        }
    }

    /**
     * Check if Tutor LMS plugin is active.
     */
    private static function isPluginActive()
    {
        return \function_exists('tutor');
    }
}
