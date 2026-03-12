<?php

namespace BitApps\PiPro\src\Integrations\MemberpressCourse;

use BitApps\Pi\Deps\BitApps\WPValidator\Validator;
use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use memberpress\courses\helpers\Lessons;
use memberpress\courses\lib\Utils;
use memberpress\courses\models\Lesson;
use memberpress\courses\models\UserProgress;
use WP_Post;

if (!\defined('ABSPATH')) {
    exit;
}


final class MemberpressCourseService
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function completeCourse()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'user_id'   => ['required', 'integer'],
            'course_id' => ['required', 'integer'],
        ];

        if ($validationError = self::validateFieldMap($fieldMappings, $rules)) {
            return $validationError;
        }

        $error = self::checkMemberpressCourseDependencies(['userProgress', 'lessons', 'utils', 'lesson']);
        if ($error) {
            return $error;
        }

        $courseId = (int) $fieldMappings['course_id'];
        $userId = (int) $fieldMappings['user_id'];

        $error = self::checkUserHasCompletedCourse($userId, $courseId);

        if (isset($error)) {
            return $error;
        }
        $sectionIds = $this->findSectionsByCourseId($courseId);
        foreach ($sectionIds as $sectionId) {
            $lessons = $this->findLessonsBySectionId($sectionId);

            foreach ($lessons as $lesson) {
                $this->markLessonCompleted($userId, $courseId, (int) $lesson, (int) $sectionId);
            }
        }

        $response = [
            'user'   => Utility::getUserInfo($userId),
            'course' => self::getPostData($courseId, 'course'),
        ];

        return [
            'response'    => $response,
            'payload'     => $fieldMappings,
            'status_code' => 200,
        ];
    }

    public function completeLesson()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'user_id'   => ['required', 'integer'],
            'course_id' => ['required', 'integer'],
            'lesson_id' => ['required', 'integer'],
        ];

        if ($validationError = self::validateFieldMap($fieldMappings, $rules)) {
            return $validationError;
        }

        $error = self::checkMemberpressCourseDependencies(['userProgress', 'lessons', 'utils', 'lesson']);
        if ($error) {
            return $error;
        }

        $courseId = (int) $fieldMappings['course_id'];
        $lessonId = (int) $fieldMappings['lesson_id'];
        $userId = (int) $fieldMappings['user_id'];

        $error = $this->markLessonCompleted($userId, $courseId, $lessonId, 0);
        if ($error) {
            return $error;
        }

        $error = self::checkUserHasCompletedCourse($userId, $courseId);
        if (isset($error)) {
            return $error;
        }

        $response = [
            'user'   => Utility::getUserInfo($userId),
            'course' => self::getPostData($courseId, 'course'),
            'lesson' => self::getPostData($lessonId, 'lesson'),
        ];

        return [
            'response'    => $response,
            'payload'     => $fieldMappings,
            'status_code' => 200,
        ];
    }

    public function resetUserProgress()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'user_id'   => ['required', 'integer'],
            'course_id' => ['required', 'integer'],
        ];

        if ($validationError = self::validateFieldMap($fieldMappings, $rules)) {
            return $validationError;
        }

        $error = self::checkMemberpressCourseDependencies('userProgress');
        if ($error) {
            return $error;
        }

        $courseId = (int) $fieldMappings['course_id'];
        $userId = (int) $fieldMappings['user_id'];

        $userProgresses = (array) UserProgress::find_all_by_user_and_course($userId, $courseId);

        if (empty($userProgresses)) {
            return [
                'response'    => __('No progress found for this course.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 404,
            ];
        }

        foreach ($userProgresses as $progress) {
            $progress->destroy();
        }

        $coursePost = get_post($courseId);

        $response = [
            'user_id'      => $userId,
            'course_id'    => $courseId,
            'course_title' => $coursePost instanceof WP_Post ? $coursePost->post_title : '',
            'course_url'   => get_permalink($courseId),
        ];

        return [
            'response'    => $response,
            'payload'     => $fieldMappings,
            'status_code' => 200,
        ];
    }

    /**
     * Validate field mappings against given rules.
     *
     * @param array $fieldMappings
     * @param array $rules
     * @param null|array $payload
     *
     * @return null|array
     */
    private static function validateFieldMap($fieldMappings, $rules, $payload = null)
    {
        $validator = new Validator();
        $validation = $validator->make($fieldMappings, $rules);

        if ($validation->fails()) {
            return [
                'response'    => $validation->errors(),
                'payload'     => $payload ?? $fieldMappings,
                'status_code' => 400
            ];
        }
    }

    private function markLessonCompleted(int $userId, int $courseId, int $lessonId, int $section)
    {
        $error = self::checkValidLessonId($lessonId);
        if (isset($error)) {
            return $error;
        }

        $userProgress = new UserProgress();
        $userProgress->lesson_id = $lessonId;
        $userProgress->course_id = $courseId;
        $userProgress->user_id = $userId;

        $userProgress->created_at = Utils::ts_to_mysql_date(time());
        $userProgress->completed_at = Utils::ts_to_mysql_date(time());
        $userProgress->store();

        do_action('mpcs_completed_lesson', $userProgress);

        if (UserProgress::has_completed_course($userId, $courseId)) {
            do_action('mpcs_completed_course', $userProgress);
        }

        if (UserProgress::has_completed_section($userId, $section)) {
            do_action('mpcs_completed_section', $userProgress);
        }
    }

    private function findSectionsByCourseId(int $courseId): array
    {
        global $wpdb;

        $sections = $wpdb->get_results(
            $wpdb->prepare(
                'SELECT id FROM %1s WHERE course_id = %d',
                "{$wpdb->prefix}mpcs_sections",
                $courseId
            )
        );

        return array_map(
            function ($section) {
                return (int) $section->id;
            },
            $sections
        );
    }

    private function findLessonsBySectionId(int $sectionId): array
    {
        global $wpdb;

        $lessonCpts = Lesson::lesson_cpts();
        $postTypes = implode("','", $lessonCpts);
        $sectionKey = Lesson::$section_id_str;


        $query = $wpdb->prepare(
            "SELECT ID FROM %1s AS post
             JOIN %2s AS meta ON post.ID = meta.post_id AND meta.meta_key = %s AND meta.meta_value = %d
             WHERE post.post_type IN (%s) AND post.post_status <> 'trash'
             ORDER BY meta.meta_value * 1",
            "{$wpdb->posts}",
            "{$wpdb->postmeta}",
            $sectionKey,
            $sectionId,
            $postTypes
        );

        $lessons = $wpdb->get_col(stripslashes($query));

        return array_map('intval', $lessons);
    }

    private static function checkValidLessonId($lessonId)
    {
        $post = get_post($lessonId);
        $lesson = Lessons::get_lesson($post);

        if (!$lesson) {
            return [
                'response'    => __('Lesson not found.', 'bit-pi'),
                'payload'     => [],
                'status_code' => 404,
            ];
        }
    }

    private static function checkUserHasCompletedCourse($userId, $courseId)
    {
        if (UserProgress::has_completed_course($userId, $courseId)) {
            return [
                'response'    => __('User has already completed the course.', 'bit-pi'),
                'payload'     => [],
                'status_code' => 200,
            ];
        }
    }

    private static function checkMemberpressCourseDependencies(array|string $classNames)
    {
        $classes = [
            'userProgress' => '\memberpress\courses\models\UserProgress',
            'lessons'      => '\memberpress\courses\helpers\Lessons',
            'utils'        => '\memberpress\courses\lib\Utils',
            'lesson'       => '\memberpress\courses\models\Lesson',
        ];

        if (\is_string($classNames)) {
            $classNames = [$classNames];
        }

        foreach ($classNames as $className) {
            if (!class_exists($classes[$className])) {
                return [
                    // translators: %s is the class name
                    'response'    => \sprintf(__('MemberPress Course dependency %s is unavailable.', 'bit-pi'), $className),
                    'payload'     => [],
                    'status_code' => 500,
                ];
            }
        }
    }

    private static function getPostData($postId, $prefix)
    {
        return [
            "{$prefix}_id"       => $postId,
            "{$prefix}_title"    => get_the_title($postId),
            "{$prefix}_date"     => get_the_date('', $postId),
            "{$prefix}_modified" => get_the_modified_date('', $postId),
            "{$prefix}_meta"     => get_post_meta($postId),
            "{$prefix}_url"      => get_permalink($postId),
            "{$prefix}_image"    => get_the_post_thumbnail_url($postId),
        ];
    }
}
