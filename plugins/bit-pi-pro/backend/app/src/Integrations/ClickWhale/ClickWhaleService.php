<?php

namespace BitApps\PiPro\src\Integrations\ClickWhale;

use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\PiPro\src\Integrations\ClickWhale\helper\ClickWhaleHelper;

if (!\defined('ABSPATH')) {
    exit;
}

final class ClickWhaleService
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function createLink()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'title' => ['required', 'string'],
            'url'   => ['required', 'url']
        ];

        if ($validationError = ClickWhaleHelper::validateFieldMap($fieldMappings, $rules)) {
            return $validationError;
        }

        global $wpdb;

        $tableName = ClickWhaleHelper::getTableName();
        $linkData = [
            'title'       => $fieldMappings['title'],
            'url'         => esc_url_raw($fieldMappings['url']),
            'slug'        => $fieldMappings['slug'] ?? '',
            'description' => $fieldMappings['description'] ?? '',
            'redirection' => 301,
            'author'      => get_current_user_id(),
            'created_at'  => current_time('mysql'),
            'updated_at'  => current_time('mysql'),
        ];

        if (!$wpdb->insert($tableName, $linkData)) {
            return [
                'response'    => __('Failed to create link in ClickWhale.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400,
            ];
        }

        return [
            'response'    => ClickWhaleHelper::getLinkRecord($wpdb->insert_id),
            'payload'     => $fieldMappings,
            'status_code' => 200,
        ];
    }

    public function updateLink()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'link_id' => ['required', 'integer'],
        ];

        if ($validationError = ClickWhaleHelper::validateFieldMap($fieldMappings, $rules)) {
            return $validationError;
        }

        $existingRecord = ClickWhaleHelper::getLinkRecord($fieldMappings['link_id']);

        if (empty($existingRecord)) {
            return [
                'response'    => __('Link not found.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 404,
            ];
        }

        $fields = [
            'title'       => $existingRecord['title'] ?? '',
            'url'         => esc_url_raw($fieldMappings['url'] ?? $existingRecord['url']),
            'slug'        => $existingRecord['slug'] ?? '',
            'description' => $existingRecord['description'] ?? '',
            'updated_at'  => current_time('mysql'),
        ];

        global $wpdb;

        $tableName = ClickWhaleHelper::getTableName();
        $isUpdated = $wpdb->update($tableName, $fields, ['id' => $fieldMappings['link_id']]);

        if ($isUpdated === false) {
            return [
                'response'    => __('Failed to update link.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 500,
            ];
        }

        return [
            'response'    => ClickWhaleHelper::getLinkRecord($fieldMappings['link_id']),
            'payload'     => $fieldMappings,
            'status_code' => 200,
        ];
    }

    public function deleteLink()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'link_id' => ['required', 'integer'],
        ];

        if ($validationError = ClickWhaleHelper::validateFieldMap($fieldMappings, $rules)) {
            return $validationError;
        }

        if (empty(ClickWhaleHelper::getLinkRecord($fieldMappings['link_id']))) {
            return [
                'response'    => __('Link not found.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 404,
            ];
        }

        global $wpdb;

        $deleted = $wpdb->delete(ClickWhaleHelper::getTableName(), ['id' => $fieldMappings['link_id']]);

        if ($deleted === false) {
            return [
                'response'    => __('Failed to delete link.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 500,
            ];
        }

        return [
            'response'    => __('Link deleted successfully.', 'bit-pi'),
            'payload'     => $fieldMappings,
            'status_code' => 200,
        ];
    }

    public function getLinkDetails()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'link_id' => ['required', 'integer'],
        ];

        if ($validationError = ClickWhaleHelper::validateFieldMap($fieldMappings, $rules)) {
            return $validationError;
        }

        $linkDetails = ClickWhaleHelper::getLinkRecord($fieldMappings['link_id']);

        return [
            'response'    => empty($linkDetails) ? __('Link not found.', 'bit-pi') : $linkDetails,
            'payload'     => $fieldMappings,
            'status_code' => empty($linkDetails) ? 400 : 200,
        ];
    }
}
