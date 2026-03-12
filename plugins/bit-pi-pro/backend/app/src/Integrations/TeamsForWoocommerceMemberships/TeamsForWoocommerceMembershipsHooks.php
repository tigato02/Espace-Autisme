<?php

namespace BitApps\PiPro\src\Integrations\TeamsForWoocommerceMemberships;

use BitApps\Pi\src\Integrations\HookRegisterInterface;

if (!\defined('ABSPATH')) {
    exit;
}

class TeamsForWoocommerceMembershipsHooks implements HookRegisterInterface
{
    public function register(): array
    {
        return [
            'teamCreated' => [
                'hook'          => 'wc_memberships_for_teams_team_saved',
                'callback'      => [TeamsForWoocommerceMembershipsTrigger::class, 'teamCreated'],
                'priority'      => 20,
                'accepted_args' => 2,
            ],
            'teamUpdated' => [
                'hook'          => 'wc_memberships_for_teams_team_saved',
                'callback'      => [TeamsForWoocommerceMembershipsTrigger::class, 'teamUpdated'],
                'priority'      => 20,
                'accepted_args' => 2,
            ],
            'memberAddedToTeam' => [
                'hook'          => 'wc_memberships_for_teams_add_team_member',
                'callback'      => [TeamsForWoocommerceMembershipsTrigger::class, 'memberAddedToTeam'],
                'priority'      => 20,
                'accepted_args' => 3,
            ],
            'beforeAddMemberToTeam' => [
                'hook'          => 'wc_memberships_for_teams_before_add_team_member',
                'callback'      => [TeamsForWoocommerceMembershipsTrigger::class, 'beforeAddMemberToTeam'],
                'priority'      => 20,
                'accepted_args' => 3,
            ],
            'memberRemovedFromTeam' => [
                'hook'          => 'wc_memberships_for_teams_after_remove_team_member',
                'callback'      => [TeamsForWoocommerceMembershipsTrigger::class, 'memberRemovedFromTeam'],
                'priority'      => 20,
                'accepted_args' => 2,
            ],
            'beforeRemoveMemberFromTeam' => [
                'hook'          => 'wc_memberships_for_teams_before_remove_team_member',
                'callback'      => [TeamsForWoocommerceMembershipsTrigger::class, 'beforeRemoveMemberFromTeam'],
                'priority'      => 20,
                'accepted_args' => 3,
            ],
            'userInvitedToTeam' => [
                'hook'          => 'wc_memberships_for_teams_invite_to_team',
                'callback'      => [TeamsForWoocommerceMembershipsTrigger::class, 'userInvitedToTeam'],
                'priority'      => 20,
                'accepted_args' => 3,
            ],
            'beforeInviteUserToTeam' => [
                'hook'          => 'wc_memberships_for_teams_before_invite_to_team',
                'callback'      => [TeamsForWoocommerceMembershipsTrigger::class, 'beforeInviteUserToTeam'],
                'priority'      => 20,
                'accepted_args' => 3,
            ],
            'invitationCreated' => [
                'hook'     => 'wc_memberships_for_teams_invitation_created',
                'callback' => [TeamsForWoocommerceMembershipsTrigger::class, 'invitationCreated'],
                'priority' => 20,
            ],
            'userJoinedTeam' => [
                'hook'          => 'woocommerce_memberships_for_teams_joined_team',
                'callback'      => [TeamsForWoocommerceMembershipsTrigger::class, 'userJoinedTeam'],
                'priority'      => 20,
                'accepted_args' => 2,
            ],
            'beforeUserJoinsTeam' => [
                'hook'          => 'woocommerce_memberships_for_teams_before_join_team',
                'callback'      => [TeamsForWoocommerceMembershipsTrigger::class, 'beforeUserJoinsTeam'],
                'priority'      => 20,
                'accepted_args' => 2,
            ],
            'memberRoleUpdated' => [
                'hook'          => 'wc_memberships_for_teams_team_member_role_updated',
                'callback'      => [TeamsForWoocommerceMembershipsTrigger::class, 'memberRoleUpdated'],
                'priority'      => 20,
                'accepted_args' => 3,
            ],
            'teamCreatedFromOrder' => [
                'hook'          => 'wc_memberships_for_teams_create_team_from_order',
                'callback'      => [TeamsForWoocommerceMembershipsTrigger::class, 'teamCreatedFromOrder'],
                'priority'      => 20,
                'accepted_args' => 2,
            ],
            'teamMetaProcessed' => [
                'hook'          => 'wc_memberships_for_teams_process_team_meta',
                'callback'      => [TeamsForWoocommerceMembershipsTrigger::class, 'teamMetaProcessed'],
                'priority'      => 20,
                'accepted_args' => 2,
            ],
        ];
    }
}
