<?php

namespace BitApps\PiPro\src\Integrations\FunnelKitAutomations\helper;

// Prevent direct script access
if (!\defined('ABSPATH')) {
    exit;
}


use BitApps\PiPro\Deps\BitApps\WPKit\Http\Response;
use BWFCRM_Lists;
use BWFCRM_Tag;

final class FunnelKitAutomationsHelper
{
    /**
     * Get List context data.
     *
     * @param int|string $listId list ID
     *
     * @return array
     */
    public static function getListInfo($listId)
    {
        if (!class_exists('BWFCRM_Lists')) {
            return [];
        }

        $lists = BWFCRM_Lists::get_lists([$listId]);

        return \count($lists) > 0 ? reset($lists) : [];
    }

    /**
     * Get Tag context data.
     *
     * @param int|string $tagId tag ID
     *
     * @return array
     */
    public static function getTagInfo($tagId)
    {
        if (!class_exists('BWFCRM_Tag')) {
            return [];
        }

        $tags = BWFCRM_Tag::get_tags([$tagId]);

        return \count($tags) > 0 ? reset($tags) : [];
    }

    /**
     * Retrieve contact details from the given contact object.
     *
     * @param object $contact autonami contact object
     *
     * @return array
     */
    public static function getContactData($contact)
    {
        $contactData = (array) $contact;

        $contactData['lists'] = array_map(
            function ($listId) {
                return self::getListInfo($listId);
            },
            $contact->get_lists() ?? []
        );

        $contactData['tags'] = array_map(
            function ($tagId) {
                return self::getTagInfo($tagId);
            },
            $contact->get_tags() ?? []
        );

        return $contactData;
    }

    /**
     * Get all lists.
     *
     * @return Response
     */
    public static function getLists()
    {
        if (!class_exists('BWFCRM_Lists')) {
            return Response::error(__('FunnelKit Automations plugin is not active.', 'bit-pi'));
        }

        $formattedLists = array_map(
            function ($list) {
                return [
                    'value' => $list['ID'],
                    'label' => $list['name'],
                ];
            },
            BWFCRM_Lists::get_lists()
        );

        return Response::success($formattedLists);
    }

    /**
     * Get all tags.
     *
     * @return Response
     */
    public static function getTags()
    {
        if (!class_exists('BWFCRM_Tag')) {
            return Response::error(__('FunnelKit Automations plugin is not active.', 'bit-pi'));
        }

        $formattedTags = array_map(
            function ($tag) {
                return [
                    'value' => $tag['ID'],
                    'label' => $tag['name'],
                ];
            },
            BWFCRM_Tag::get_tags()
        );

        return Response::success($formattedTags);
    }

    public static function isPluginInstalled()
    {
        return class_exists('BWFCRM_Contact');
    }
}
