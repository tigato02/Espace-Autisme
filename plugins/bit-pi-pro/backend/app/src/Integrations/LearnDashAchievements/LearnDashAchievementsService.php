<?php

namespace BitApps\PiPro\src\Integrations\LearnDashAchievements;

use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\PiPro\src\Integrations\LearnDashAchievements\helper\LearnDashAchievementsHelper;
use LearnDash\Achievements\Achievement;

if (!\defined('ABSPATH')) {
    exit;
}


final class LearnDashAchievementsService
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    /**
     * Award Achievement to User.
     *
     * @return array
     */
    public function awardAchievement()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'user_email'     => ['required', 'email'],
            'achievement_id' => ['required', 'integer'],
        ];

        $errors = LearnDashAchievementsHelper::validateFieldMap($fieldMappings, $rules);

        if ($errors) {
            return $errors;
        }

        $email = $fieldMappings['user_email'];
        $achievementId = (int) $fieldMappings['achievement_id'];

        $user = get_user_by('email', $email);

        if (!$user) {
            return [
                'response'    => __('User not found.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 404
            ];
        }

        $userId = $user->ID;
        $award = get_post($achievementId);

        if (!$award) {
            return [
                'response'    => __('Achievement not found.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 404
            ];
        }

        if (!method_exists('\LearnDash\Achievements\Achievement', 'store')) {
            return [
                'response'    => __('Achievement store method not found.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 500
            ];
        }

        if (!Achievement::store($award, $userId)) {
            return [
                'response'    => __('Failed to award achievement.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 500
            ];
        }

        $response = [
            'user'              => $user,
            'award'             => $award,
            'achievement_id'    => $achievementId,
            'achievement_title' => get_the_title($achievementId),
        ];

        return [
            'response'    => $response,
            'payload'     => $fieldMappings,
            'status_code' => 200
        ];
    }
}
