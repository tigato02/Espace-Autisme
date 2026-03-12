<?php

namespace BitApps\PiPro\src\Integrations\ClickWhale;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\Services\FlowService;
use BitApps\Pi\src\Integrations\IntegrationHelper;

if (!\defined('ABSPATH')) {
    exit;
}

class ClickWhaleTrigger
{
    public static function linkClicked($linkData, $linkId, $userId)
    {
        if (empty($linkData) || empty($linkId)) {
            return;
        }

        $data = [
            'link_id'     => (int) $linkId,
            'user_id'     => (int) $userId,
            'link_data'   => $linkData,
            'link_author' => self::getAuthorInfo($linkId)
        ];

        self::execute($data, __FUNCTION__);
    }

    public static function linkCreated($linkId, $linkData)
    {
        if (empty($linkId) || empty($linkData)) {
            return;
        }

        unset($linkData['action'], $linkData['nonce'], $linkData['submit']);

        $data = [
            'link_id'   => (int) $linkId,
            'author'    => self::getAuthorInfo($linkId),
            'link_data' => $linkData
        ];

        self::execute($data, __FUNCTION__);
    }

    public static function linkUpdated($linkId, $linkData)
    {
        if (empty($linkId) || empty($linkData)) {
            return;
        }

        unset($linkData['action'], $linkData['nonce'], $linkData['submit']);

        $data = [
            'link_id'   => (int) $linkId,
            'author'    => self::getAuthorInfo($linkId),
            'link_data' => $linkData
        ];

        self::execute($data, __FUNCTION__);
    }

    public static function linkDeleted($linkIds)
    {
        if (empty($linkIds) || !\is_array($linkIds)) {
            return;
        }

        foreach ($linkIds as $linkId) {
            $data = [
                'link_id'    => (int) $linkId,
                'deleted_at' => current_time('mysql'),
            ];

            self::execute($data, __FUNCTION__);
        }
    }

    private static function getAuthorInfo(int $linkId): array
    {
        global $wpdb;

        $authorId = $wpdb->get_var(
            $wpdb->prepare(
                'SELECT author FROM %1s WHERE id = %d',
                "{$wpdb->prefix}clickwhale_links",
                $linkId
            )
        );

        if (!$authorId) {
            return [];
        }

        $user = Utility::getUserInfo($authorId);

        return empty($user) ? ['author_id' => (int) $authorId] : $user;
    }

    private static function execute($formData, $machineSlug)
    {
        $flows = FlowService::exists('ClickWhale', $machineSlug);

        if (!$flows) {
            return;
        }

        IntegrationHelper::handleFlowForForm($flows, $formData);
    }
}
