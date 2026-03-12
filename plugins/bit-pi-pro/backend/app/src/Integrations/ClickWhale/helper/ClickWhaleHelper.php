<?php

namespace BitApps\PiPro\src\Integrations\ClickWhale\helper;

use BitApps\PiPro\Deps\BitApps\WPValidator\Validator;
use clickwhale\includes\helpers\Helper;

if (!\defined('ABSPATH')) {
    exit;
}

final class ClickWhaleHelper
{
    /**
     * Validate field mappings against given rules.
     *
     * @param array $fieldMappings
     * @param array $rules
     * @param null|array $payload
     *
     * @return null|array
     */
    public static function validateFieldMap($fieldMappings, $rules, $payload = null)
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

    public static function getLinkRecord(int $linkId): ?array
    {
        global $wpdb;
        $table = self::getTableName();

        return (array) $wpdb->get_row(
            $wpdb->prepare('SELECT * FROM %1s WHERE id = %d', $table, $linkId),
            ARRAY_A
        );
    }

    public static function getTableName(): string
    {
        global $wpdb;
        $tableName = $wpdb->prefix . 'clickwhale_links';

        if (class_exists('clickwhale\includes\helpers\Helper') && \is_callable(['\clickwhale\includes\helpers\Helper', 'get_db_table_name'])) {
            $tableName = Helper::get_db_table_name('links');
        }

        return $tableName;
    }
}
