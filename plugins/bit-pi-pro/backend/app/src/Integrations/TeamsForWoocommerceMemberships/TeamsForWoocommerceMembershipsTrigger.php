<?php

namespace BitApps\PiPro\src\Integrations\TeamsForWoocommerceMemberships;

use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\Services\FlowService;
use BitApps\Pi\src\Integrations\IntegrationHelper;
use BitApps\PiPro\Deps\BitApps\WPKit\Http\Response;
use BitApps\PiPro\src\Integrations\TeamsForWoocommerceMemberships\helper\TeamsForWoocommerceMembershipsHelper;

if (!\defined('ABSPATH')) {
    exit;
}

final class TeamsForWoocommerceMembershipsTrigger
{
    /**
     * Trigger when a team is created.
     *
     * @param object $team Team object
     * @param bool $updating Whether team is being updated
     */
    public static function teamCreated($team, $updating)
    {
        if ($updating) {
            return;
        }

        $teamData = TeamsForWoocommerceMembershipsHelper::getTeamData($team);

        return self::execute(__FUNCTION__, $teamData);
    }

    /**
     * Trigger when a team is updated.
     *
     * @param object $team Team object
     * @param bool $update Whether this is an update
     */
    public static function teamUpdated($team, $update)
    {
        if (!$update) {
            return;
        }

        $teamData = TeamsForWoocommerceMembershipsHelper::getTeamData($team);

        return self::execute(__FUNCTION__, $teamData);
    }

    /**
     * Trigger when a member is added to a team.
     *
     * @param object $member Team member object
     * @param object $team Team object
     * @param object $userMembership User membership object
     */
    public static function memberAddedToTeam($member, $team, $userMembership)
    {
        $data = [
            'team_data'            => TeamsForWoocommerceMembershipsHelper::getTeamData($team),
            'member_data'          => TeamsForWoocommerceMembershipsHelper::getTeamMemberData($member),
            'user_membership_data' => $userMembership,
        ];

        return self::execute(__FUNCTION__, $data);
    }

    /**
     * Trigger before a member is added to a team.
     *
     * @param int $userId User ID
     * @param string $role Member role
     * @param object $team Team object
     */
    public static function beforeAddMemberToTeam($userId, $role, $team)
    {
        $data = [
            'team_data' => TeamsForWoocommerceMembershipsHelper::getTeamData($team),
            'role'      => $role,
            'user_data' => Utility::getUserInfo($userId)
        ];

        return self::execute(__FUNCTION__, $data);
    }

    /**
     * Trigger when a member is removed from a team.
     *
     * @param int $userId User ID
     * @param object $team Team object
     */
    public static function memberRemovedFromTeam($userId, $team)
    {
        $data = [
            'team_data' => TeamsForWoocommerceMembershipsHelper::getTeamData($team),
            'user_data' => Utility::getUserInfo($userId)
        ];

        return self::execute(__FUNCTION__, $data);
    }

    /**
     * Trigger before a member is removed from a team.
     *
     * @param int $userId User ID
     * @param object $member Team member object
     * @param object $team Team object
     */
    public static function beforeRemoveMemberFromTeam($userId, $member, $team)
    {
        $data = [
            'user_data'   => Utility::getUserInfo($userId),
            'member_data' => TeamsForWoocommerceMembershipsHelper::getTeamMemberData($member),
            'team_data'   => TeamsForWoocommerceMembershipsHelper::getTeamData($team),
        ];

        return self::execute(__FUNCTION__, $data);
    }

    /**
     * Trigger when a team member's role is updated.
     *
     * @param string $newRole New role
     * @param string $oldRole Old role
     * @param object $member Team member object
     */
    public static function memberRoleUpdated($newRole, $oldRole, $member)
    {
        if (!\is_object($member) || !method_exists($member, 'get_team_id')) {
            return;
        }

        $teamId = $member->get_team_id();

        if ($teamId && \function_exists('wc_memberships_for_teams_get_team')) {
            $team = wc_memberships_for_teams_get_team($teamId);
        }

        $data = [
            'old_role'    => $oldRole,
            'new_role'    => $newRole,
            'member_data' => TeamsForWoocommerceMembershipsHelper::getTeamMemberData($member),
            'team_data'   => isset($team) && \is_object($team) ? TeamsForWoocommerceMembershipsHelper::getTeamData($team) : [],
        ];

        return self::execute(__FUNCTION__, $data);
    }

    /**
     * Trigger when a user is invited to a team.
     *
     * @param string $email Email address
     * @param object $invitation Invitation object
     * @param object $team Team object
     */
    public static function userInvitedToTeam($email, $invitation, $team)
    {
        $data = [
            'invited_email'   => $email,
            'invitation_data' => TeamsForWoocommerceMembershipsHelper::getInvitationData($invitation),
            'team_data'       => TeamsForWoocommerceMembershipsHelper::getTeamData($team),
        ];

        return self::execute(__FUNCTION__, $data);
    }

    /**
     * Trigger before a user is invited to a team.
     *
     * @param string $email Email address
     * @param string $role Member role
     * @param object $team Team object
     */
    public static function beforeInviteUserToTeam($email, $role, $team)
    {
        $data = [
            'invited_email' => $email,
            'invited_role'  => $role,
            'team_data'     => TeamsForWoocommerceMembershipsHelper::getTeamData($team),
        ];

        return self::execute(__FUNCTION__, $data);
    }

    /**
     * Trigger when an invitation is created.
     *
     * @param object $invitation Invitation object
     */
    public static function invitationCreated($invitation)
    {
        if (!\is_object($invitation) || !method_exists($invitation, 'get_team_id')) {
            return;
        }

        $teamId = $invitation->get_team_id();
        if ($teamId && \function_exists('wc_memberships_for_teams_get_team')) {
            $team = wc_memberships_for_teams_get_team($teamId);
        }

        $data = [
            'invitation_data' => TeamsForWoocommerceMembershipsHelper::getInvitationData($invitation),
            'team_data'       => isset($team) && \is_object($team) ? TeamsForWoocommerceMembershipsHelper::getTeamData($team) : [],
        ];

        return self::execute(__FUNCTION__, $data);
    }

    /**
     * Trigger when a user joins a team.
     *
     * @param int $userId User ID
     * @param object $team Team object
     */
    public static function userJoinedTeam($userId, $team)
    {
        $data = [
            'team_data' => TeamsForWoocommerceMembershipsHelper::getTeamData($team),
            'user_data' => Utility::getUserInfo($userId)
        ];

        return self::execute(__FUNCTION__, $data);
    }

    /**
     * Trigger before a user joins a team.
     *
     * @param int $userId User ID
     * @param object $team Team object
     */
    public static function beforeUserJoinsTeam($userId, $team)
    {
        $data = [
            'team_data' => TeamsForWoocommerceMembershipsHelper::getTeamData($team),
            'user_data' => Utility::getUserInfo($userId)
        ];

        return self::execute(__FUNCTION__, $data);
    }

    /**
     * Trigger when a team is created from an order.
     *
     * @param object $team Team object
     * @param array $args Context arguments
     */
    public static function teamCreatedFromOrder($team, $args)
    {
        $data = [
            'team_data' => TeamsForWoocommerceMembershipsHelper::getTeamData($team),
            'args'      => $args,
        ];

        return self::execute(__FUNCTION__, $data);
    }

    /**
     * Trigger when team meta is processed.
     *
     * @param int $postId Post ID (team ID)
     * @param object $post Post object
     */
    public static function teamMetaProcessed($postId, $post)
    {
        if (!\function_exists('wc_memberships_for_teams_get_team')) {
            return;
        }

        $team = wc_memberships_for_teams_get_team($postId);

        if (!$team) {
            return;
        }

        $data = [
            'team_data' => TeamsForWoocommerceMembershipsHelper::getTeamData($team),
            'post_data' => $post,
        ];

        return self::execute(__FUNCTION__, $data);
    }

    /**
     * Get all teams for API endpoint.
     *
     * @return Response
     */
    public static function getAllTeams()
    {
        if (!TeamsForWoocommerceMembershipsHelper::isPluginInstalled() || !\function_exists('wc_memberships_for_teams_get_teams')) {
            return Response::error(__('Teams for WooCommerce Memberships plugin is not active.', 'bit-pi'));
        }

        $args = [
            'post_status' => 'any',
            'per_page'    => -1,
        ];

        $teams = array_map(
            function ($team) {
                return [
                    'value' => $team->get_id(),
                    'label' => $team->get_name(),
                ];
            },
            wc_memberships_for_teams_get_teams(null, $args)
        );

        return Response::success($teams);
    }

    /**
     * Get team member roles for API endpoint.
     *
     * @return Response
     */
    public static function getTeamMemberRoles()
    {
        if (!TeamsForWoocommerceMembershipsHelper::isPluginInstalled() || !\function_exists('wc_memberships_for_teams_get_team_member_roles')) {
            return Response::error(__('Teams for WooCommerce Memberships plugin is not active.', 'bit-pi'));
        }

        $rolesData = [];
        $roles = wc_memberships_for_teams_get_team_member_roles();

        foreach ($roles as $value => $label) {
            $rolesData[] = [
                'label' => $label,
                'value' => $value,
            ];
        }

        return Response::success($rolesData);
    }

    /**
     * Execute trigger.
     *
     * @param string $machineSlug Machine slug
     * @param array $data Trigger data
     */
    private static function execute($machineSlug, $data)
    {
        if (empty($data)) {
            return;
        }

        $flows = FlowService::exists('teamsForWoocommerceMemberships', $machineSlug);

        if (!$flows) {
            return;
        }

        IntegrationHelper::handleFlowForForm($flows, $data);
    }
}
