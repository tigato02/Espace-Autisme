<?php

namespace BitApps\PiPro\src\Integrations\Paymattic;

use BitApps\Pi\src\Flow\NodeInfoProvider;
use WPPayForm\App\Models\Submission;

if (!\defined('ABSPATH')) {
    exit;
}

final class PaymatticService
{
    private $nodeInfoProvider;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function changePaymentStatus()
    {
        $fieldMappings = $this->nodeInfoProvider->getFieldMapData();

        $rules = [
            'submission_id' => ['required', 'integer'],
            'new_status'    => ['required', 'string']
        ];

        $validationErrors = PaymatticHelper::validateFieldMap($fieldMappings, $rules);

        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        if (!class_exists('WPPayForm\App\Models\Submission')) {
            return [
                'response'    => __('Paymattic Submission class not found.', 'bit-pi'),
                'payload'     => $fieldMappings,
                'status_code' => 400,
            ];
        }

        $submissionId = (int) $fieldMappings['submission_id'];
        $newStatus = $fieldMappings['new_status'];

        $submissionModel = new Submission();
        $updated = $submissionModel->updateSubmission(
            $submissionId,
            ['payment_status' => $newStatus]
        );

        if (!$updated) {
            return [
                'status_code' => 400,
                'payload'     => $fieldMappings,
                'response'    => __('Failed to update payment status.', 'bit-pi')
            ];
        }

        do_action('wppayform/after_payment_status_change', $submissionId, $newStatus);

        $submission = $submissionModel->getSubmission($submissionId);

        return [
            'response'    => PaymatticHelper::prepareData($submission),
            'payload'     => $fieldMappings,
            'status_code' => 200,
        ];
    }
}
