<?php

namespace BitApps\PiPro\src\Integrations\Paymattic;

use BitApps\Pi\Deps\BitApps\WPValidator\Validator;

// Prevent direct script access
if (!\defined('ABSPATH')) {
    exit;
}

final class PaymatticHelper
{
    public static function prepareData($data)
    {
        return (\is_object($data) && method_exists($data, 'toArray')) ? $data->toArray() : (array) $data;
    }

    public static function isPluginActive()
    {
        return \defined('WPPAYFORM_VERSION');
    }

    public static function validateFieldMap($fieldMappings, $validationRules, $payload = null)
    {
        $validator = new Validator();

        $validation = $validator->make($fieldMappings, $validationRules);

        if ($validation->fails()) {
            return [
                'response'    => $validation->errors(),
                'payload'     => $payload ?? $fieldMappings,
                'status_code' => 422
            ];
        }
    }
}
