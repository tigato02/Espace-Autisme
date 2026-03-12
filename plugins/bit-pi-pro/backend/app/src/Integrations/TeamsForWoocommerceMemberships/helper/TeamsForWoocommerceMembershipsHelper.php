<?php

namespace BitApps\PiPro\src\Integrations\TeamsForWoocommerceMemberships\helper;

use BitApps\PiPro\Deps\BitApps\WPValidator\Validator;

if (!\defined('ABSPATH')) {
    exit;
}

final class TeamsForWoocommerceMembershipsHelper
{
    /**
     * Check if Teams for WooCommerce Memberships plugin is installed.
     *
     * @return bool
     */
    public static function isPluginInstalled()
    {
        return \function_exists('wc_memberships_for_teams');
    }

    /**
     * Get team data from team object.
     *
     * @param object $team Team object
     *
     * @return array
     */
    public static function getTeamData($team)
    {
        if (!$team || !\is_object($team)) {
            return [];
        }

        $product = $team->get_product();
        $order = $team->get_order();

        return [
            'id'                            => $team->get_id(),
            'name'                          => $team->get_name(),
            'formatted_name'                => $team->get_formatted_name(),
            'slug'                          => $team->get_slug(),
            'owner_id'                      => $team->get_owner_id(),
            'owner'                         => $team->get_owner(),
            'plan_id'                       => $team->get_plan_id(),
            'plan'                          => self::getMembershipPlanData($team->get_plan()),
            'date'                          => $team->get_date('mysql'),
            'date_timestamp'                => $team->get_date('timestamp'),
            'local_date'                    => $team->get_local_date('mysql'),
            'membership_end_date'           => $team->get_membership_end_date('mysql'),
            'membership_end_date_timestamp' => $team->get_membership_end_date('timestamp'),
            'local_membership_end_date'     => $team->get_local_membership_end_date('mysql'),
            'is_membership_expired'         => $team->is_membership_expired(),
            'seat_count'                    => $team->get_seat_count(),
            'used_seat_count'               => $team->get_used_seat_count(),
            'remaining_seat_count'          => $team->get_remaining_seat_count(),
            'member_count'                  => $team->get_member_count(),
            'member_ids'                    => $team->get_member_ids(),
            'invitation_count'              => $team->get_invitation_count(),
            'product_id'                    => $team->get_product_id(),
            'product_name'                  => $product ? $product->get_name() : null,
            'order_id'                      => $team->get_order_id(),
            'order_number'                  => $order ? $order->get_order_number() : null,
            'is_order_refunded'             => $team->is_order_refunded(),
        ];
    }

    /**
     * Get membership plan data.
     *
     * @param object $plan Membership plan object
     *
     * @return array
     */
    public static function getMembershipPlanData($plan)
    {
        if (!$plan || !\is_object($plan)) {
            return [];
        }

        $data = [
            'id'                       => $plan->get_id(),
            'name'                     => $plan->get_name(),
            'slug'                     => $plan->get_slug(),
            'status'                   => get_post_status($plan->get_id()),
            'access_method'            => $plan->get_access_method(),
            'access_length_type'       => $plan->get_access_length_type(),
            'access_length'            => $plan->get_access_length(),
            'access_length_amount'     => $plan->get_access_length_amount(),
            'access_length_period'     => $plan->get_access_length_period(),
            'access_length_in_seconds' => $plan->get_access_length_in_seconds(),
            'human_access_length'      => $plan->get_human_access_length(),
            'product_ids'              => $plan->get_product_ids(),
            'has_products'             => $plan->has_products(),
            'members_area_sections'    => $plan->get_members_area_sections(),
            'memberships_count'        => $plan->get_memberships_count(),
            'active_memberships_count' => $plan->get_memberships_count('active'),
            'is_public'                => $plan->is_public(),
        ];

        // Add access dates if applicable
        if ($plan->is_access_length_type(['fixed', 'specific'])) {
            $data['access_start_date'] = $plan->get_access_start_date('mysql');
            $data['access_start_date_local'] = $plan->get_local_access_start_date('mysql');
        }

        if ($plan->is_access_length_type('fixed')) {
            $data['access_end_date'] = $plan->get_access_end_date('mysql');
            $data['access_end_date_local'] = $plan->get_local_access_end_date('mysql');
        }

        return $data;
    }

    /**
     * Get team member data.
     *
     * @param object $member Team member object
     *
     * @return array
     */
    public static function getTeamMemberData($member)
    {
        if (!$member || !\is_object($member)) {
            return [];
        }

        return [
            'id'                   => $member->get_id(),
            'name'                 => $member->get_name(),
            'email'                => $member->get_email(),
            'team_id'              => $member->get_team_id(),
            'is_team_owner'        => $member->is_team_owner(),
            'role'                 => $member->get_role(),
            'role_label'           => $member->get_role('label'),
            'added_date'           => $member->get_added_date('mysql'),
            'added_date_timestamp' => $member->get_added_date('timestamp'),
            'local_added_date'     => $member->get_local_added_date('mysql'),
            'user_membership_id'   => $member->get_user_membership_id(),
            'user'                 => $member->get_user(),
        ];
    }

    /**
     * Get invitation data.
     *
     * @param object $invitation Invitation object
     *
     * @return array
     */
    public static function getInvitationData($invitation)
    {
        if (!$invitation || !\is_object($invitation)) {
            return [];
        }

        $team = $invitation->get_team();
        $plan = $invitation->get_plan();

        return [
            'id'                => $invitation->get_id(),
            'email'             => $invitation->get_email(),
            'name'              => $invitation->get_name(),
            'team_id'           => $invitation->get_team_id(),
            'team_name'         => $team ? $team->get_name() : null,
            'sender_id'         => $invitation->get_sender_id(),
            'sender'            => $invitation->get_sender(),
            'member_role'       => $invitation->get_member_role(),
            'member_role_label' => $invitation->get_member_role('label'),
            'status'            => $invitation->get_status(),
            'date'              => $invitation->get_date('mysql'),
            'date_timestamp'    => $invitation->get_date('timestamp'),
            'local_date'        => $invitation->get_local_date('mysql'),
            'token'             => $invitation->get_token(),
            'accept_url'        => $invitation->get_accept_url(),
            'plan_id'           => $plan ? $plan->get_id() : null,
            'plan_name'         => $plan ? $plan->get_name() : null,
            'user'              => $invitation->get_user(),
        ];
    }

    /**
     * Get all teams.
     *
     * @return array
     */
    public static function getAllTeams()
    {
        if (!self::isPluginInstalled() || !\function_exists('wc_memberships_for_teams_get_teams')) {
            return [];
        }

        $args = [
            'post_status' => 'any',
            'per_page'    => -1,
        ];

        $teams = wc_memberships_for_teams_get_teams(null, $args);

        if (empty($teams)) {
            return [];
        }

        return array_map(
            function ($team) {
                return self::getTeamData($team);
            },
            $teams
        );
    }

    /**
     * Get team members.
     *
     * @param int $teamId Team ID
     *
     * @return array
     */
    public static function getTeamMembers($teamId)
    {
        if (!self::isPluginInstalled() || !\function_exists('wc_memberships_for_teams_get_team_members')) {
            return [];
        }

        $members = wc_memberships_for_teams_get_team_members($teamId);

        if (empty($members)) {
            return [];
        }

        return array_map(
            function ($member) {
                return self::getTeamMemberData($member);
            },
            $members
        );
    }

    /**
     * Get team invitations.
     *
     * @param int $teamId Team ID
     *
     * @return array
     */
    public static function getTeamInvitations($teamId)
    {
        if (!self::isPluginInstalled() || !\function_exists('wc_memberships_for_teams_get_team')) {
            return [];
        }

        $team = wc_memberships_for_teams_get_team($teamId);

        if (!$team) {
            return [];
        }

        $invitations = $team->get_invitations();

        if (empty($invitations)) {
            return [];
        }

        return array_map(
            function ($invitation) {
                return self::getInvitationData($invitation);
            },
            $invitations
        );
    }

    /**
     * Validate field map.
     *
     * @param array $validationRules
     * @param null|array $payload
     *
     * @return null|array
     */
    public static function validateFieldMap($validationRules, $payload = null)
    {
        $validator = new Validator();

        $validation = $validator->make($payload, $validationRules);

        if ($validation->fails()) {
            return [
                'response'    => $validation->errors(),
                'payload'     => $payload,
                'status_code' => 422
            ];
        }
    }

    /**
     * Validate required function(s).
     *
     * @param array|string $functionNames
     * @param null|mixed $payload
     *
     * @return null|array
     */
    public static function validateRequiredFunctions($functionNames, $payload = null)
    {
        if (\is_string($functionNames)) {
            $functionNames = [$functionNames];
        }

        foreach ($functionNames as $functionName) {
            if (!\function_exists($functionName)) {
                return [
                    // translators: %s is a function name.
                    'response'    => \sprintf('Required function %s does not exist.', $functionName),
                    'payload'     => $payload,
                    'status_code' => 500
                ];
            }
        }
    }
}
