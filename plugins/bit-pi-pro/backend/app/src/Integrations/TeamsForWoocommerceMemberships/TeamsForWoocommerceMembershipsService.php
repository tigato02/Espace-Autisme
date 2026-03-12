<?php

namespace BitApps\PiPro\src\Integrations\TeamsForWoocommerceMemberships;

use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\PiPro\src\Integrations\TeamsForWoocommerceMemberships\helper\TeamsForWoocommerceMembershipsHelper;
use Exception;

if (!\defined('ABSPATH')) {
    exit;
}

final class TeamsForWoocommerceMembershipsService
{
    private NodeInfoProvider $nodeInfoProvider;

    private array $fieldMappings = [];

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
        $this->fieldMappings = $this->nodeInfoProvider->getFieldMapData();
    }

    /**
     * Add member to team.
     */
    public function addMemberToTeam(): array
    {
        $rules = [
            'team_id'     => ['required', 'integer'],
            'user_email'  => ['required', 'email'],
            'member_role' => ['required', 'string']
        ];

        $validateFieldMapError = TeamsForWoocommerceMembershipsHelper::validateFieldMap($rules, $this->fieldMappings);
        if ($validateFieldMapError) {
            return $validateFieldMapError;
        }

        $requiredFunctions = 'wc_memberships_for_teams_get_team';
        $validateRequiredFunctionsError = TeamsForWoocommerceMembershipsHelper::validateRequiredFunctions($requiredFunctions, $this->fieldMappings);
        if ($validateRequiredFunctionsError) {
            return $validateRequiredFunctionsError;
        }

        $teamId = absint($this->fieldMappings['team_id']);
        $userEmail = $this->fieldMappings['user_email'];
        $memberRole = $this->fieldMappings['member_role'];

        $user = get_user_by('email', $userEmail);
        if (!$user) {
            return [
                'response'    => __('User not found with the provided email.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        $team = wc_memberships_for_teams_get_team($teamId);
        if (!$team) {
            return [
                'response'    => __('Team not found.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        try {
            $member = $team->add_member($user->ID, $memberRole);

            if (!$member) {
                return [
                    'response'    => __('Failed to add member to team.', 'bit-pi'),
                    'payload'     => $this->fieldMappings,
                    'status_code' => 500
                ];
            }

            return [
                'response'    => TeamsForWoocommerceMembershipsHelper::getTeamMemberData($member),
                'payload'     => $this->fieldMappings,
                'status_code' => 200
            ];
        } catch (Exception $e) {
            return [
                'response'    => $e->getMessage(),
                'payload'     => $this->fieldMappings,
                'status_code' => 500
            ];
        }
    }

    /**
     * Remove member from team.
     */
    public function removeMemberFromTeam(): array
    {
        $rules = [
            'team_id'    => ['required', 'integer'],
            'user_email' => ['required', 'email']
        ];

        $validateFieldMapError = TeamsForWoocommerceMembershipsHelper::validateFieldMap($rules, $this->fieldMappings);
        if ($validateFieldMapError) {
            return $validateFieldMapError;
        }

        $requiredFunction = 'wc_memberships_for_teams_get_team';
        $validateRequiredFunctionsError = TeamsForWoocommerceMembershipsHelper::validateRequiredFunctions($requiredFunction, $this->fieldMappings);

        if ($validateRequiredFunctionsError) {
            return $validateRequiredFunctionsError;
        }

        $teamId = absint($this->fieldMappings['team_id']);
        $userEmail = $this->fieldMappings['user_email'];

        $user = get_user_by('email', $userEmail);

        if (!$user) {
            return [
                'response'    => __('User not found with the provided email.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        $userId = $user->ID;

        $team = wc_memberships_for_teams_get_team($teamId);
        if (!$team) {
            return [
                'response'    => __('Team not found.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        try {
            $team->remove_member($userId);

            return [
                'response'    => __('Member removed from team successfully.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 200
            ];
        } catch (Exception $e) {
            return [
                'response'    => $e->getMessage(),
                'payload'     => $this->fieldMappings,
                'status_code' => 500
            ];
        }
    }

    /**
     * Get team by ID.
     */
    public function getTeamById(): array
    {
        $rules = ['team_id' => ['required', 'integer']];

        $validateFieldMapError = TeamsForWoocommerceMembershipsHelper::validateFieldMap($rules, $this->fieldMappings);
        if ($validateFieldMapError) {
            return $validateFieldMapError;
        }

        $requiredFunction = 'wc_memberships_for_teams_get_team';
        $validateRequiredFunctionsError = TeamsForWoocommerceMembershipsHelper::validateRequiredFunctions($requiredFunction, $this->fieldMappings);

        if ($validateRequiredFunctionsError) {
            return $validateRequiredFunctionsError;
        }

        $team = wc_memberships_for_teams_get_team(absint($this->fieldMappings['team_id']));

        if (!$team) {
            return [
                'response'    => __('Team not found.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        return [
            'response'    => TeamsForWoocommerceMembershipsHelper::getTeamData($team),
            'payload'     => $this->fieldMappings,
            'status_code' => 200
        ];
    }

    /**
     * Get all teams.
     */
    public function getAllTeams(): array
    {
        $teams = TeamsForWoocommerceMembershipsHelper::getAllTeams();

        return [
            'response'    => $teams,
            'payload'     => [],
            'status_code' => 200
        ];
    }

    /**
     * Get team members.
     */
    public function getTeamMembers(): array
    {
        $rules = ['team_id' => ['required', 'integer']];

        $validateFieldMapError = TeamsForWoocommerceMembershipsHelper::validateFieldMap($rules, $this->fieldMappings);
        if ($validateFieldMapError) {
            return $validateFieldMapError;
        }

        $requiredFunction = 'wc_memberships_for_teams_get_team';
        $validateRequiredFunctionsError = TeamsForWoocommerceMembershipsHelper::validateRequiredFunctions($requiredFunction, $this->fieldMappings);

        if ($validateRequiredFunctionsError) {
            return $validateRequiredFunctionsError;
        }

        $teamId = absint($this->fieldMappings['team_id']);
        $team = wc_memberships_for_teams_get_team($teamId);

        if (!$team) {
            return [
                'response'    => __('Team not found.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        $members = TeamsForWoocommerceMembershipsHelper::getTeamMembers($teamId);

        return [
            'response'    => $members,
            'payload'     => $this->fieldMappings,
            'status_code' => 200
        ];
    }

    /**
     * Invite user to team.
     */
    public function inviteUserToTeam(): array
    {
        $rules = [
            'team_id'     => ['required', 'integer'],
            'user_email'  => ['required', 'email'],
            'member_role' => ['required', 'string']
        ];

        $validateFieldMapError = TeamsForWoocommerceMembershipsHelper::validateFieldMap($rules, $this->fieldMappings);
        if ($validateFieldMapError) {
            return $validateFieldMapError;
        }

        $requiredFunction = 'wc_memberships_for_teams_get_team';
        $validateRequiredFunctionsError = TeamsForWoocommerceMembershipsHelper::validateRequiredFunctions($requiredFunction, $this->fieldMappings);

        if ($validateRequiredFunctionsError) {
            return $validateRequiredFunctionsError;
        }

        $teamId = absint($this->fieldMappings['team_id']);
        $userEmail = $this->fieldMappings['user_email'];
        $memberRole = $this->fieldMappings['member_role'];

        $team = wc_memberships_for_teams_get_team($teamId);
        if (!$team) {
            return [
                'response'    => __('Team not found.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        try {
            $invitation = $team->invite($userEmail, $memberRole);

            if (!$invitation) {
                return [
                    'response'    => __('Failed to invite user to team.', 'bit-pi'),
                    'payload'     => $this->fieldMappings,
                    'status_code' => 500
                ];
            }

            return [
                'response'    => TeamsForWoocommerceMembershipsHelper::getInvitationData($invitation),
                'payload'     => $this->fieldMappings,
                'status_code' => 200
            ];
        } catch (Exception $e) {
            return [
                'response'    => $e->getMessage(),
                'payload'     => $this->fieldMappings,
                'status_code' => 500
            ];
        }
    }

    /**
     * Update team member role.
     */
    public function updateMemberRole(): array
    {
        $rules = [
            'team_id'     => ['required', 'integer'],
            'user_email'  => ['required', 'email'],
            'member_role' => ['required', 'string']
        ];

        $validateFieldMapError = TeamsForWoocommerceMembershipsHelper::validateFieldMap($rules, $this->fieldMappings);
        if ($validateFieldMapError) {
            return $validateFieldMapError;
        }

        $requiredFunctions = [
            'wc_memberships_for_teams_get_team',
            'wc_memberships_for_teams_get_team_member',
        ];

        $validateRequiredFunctionsError = TeamsForWoocommerceMembershipsHelper::validateRequiredFunctions($requiredFunctions, $this->fieldMappings);
        if ($validateRequiredFunctionsError) {
            return $validateRequiredFunctionsError;
        }

        $teamId = absint($this->fieldMappings['team_id']);
        $userEmail = $this->fieldMappings['user_email'];
        $memberRole = $this->fieldMappings['member_role'];

        $user = get_user_by('email', $userEmail);
        if (!$user) {
            return [
                'response'    => __('User not found with the provided email.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        $team = wc_memberships_for_teams_get_team($teamId);
        if (!$team) {
            return [
                'response'    => __('Team not found.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        $member = wc_memberships_for_teams_get_team_member($team, $user->ID);
        if (!$member) {
            return [
                'response'    => __('User is not a member of this team.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        try {
            $member->set_role($memberRole);

            return [
                'response'    => __('Member role updated successfully.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 200
            ];
        } catch (Exception $e) {
            return [
                'response'    => $e->getMessage(),
                'payload'     => $this->fieldMappings,
                'status_code' => 500
            ];
        }
    }

    /**
     * Get team invitations.
     */
    public function getTeamInvitations(): array
    {
        $rules = ['team_id' => ['required', 'integer']];

        $validateFieldMapError = TeamsForWoocommerceMembershipsHelper::validateFieldMap($rules, $this->fieldMappings);
        if ($validateFieldMapError) {
            return $validateFieldMapError;
        }

        $requiredFunction = 'wc_memberships_for_teams_get_team';
        $validateRequiredFunctionsError = TeamsForWoocommerceMembershipsHelper::validateRequiredFunctions($requiredFunction, $this->fieldMappings);

        if ($validateRequiredFunctionsError) {
            return $validateRequiredFunctionsError;
        }

        $teamId = absint($this->fieldMappings['team_id']);
        $team = wc_memberships_for_teams_get_team($teamId);
        if (!$team) {
            return [
                'response'    => __('Team not found.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        $invitations = TeamsForWoocommerceMembershipsHelper::getTeamInvitations($teamId);

        return [
            'response'    => $invitations,
            'payload'     => $this->fieldMappings,
            'status_code' => 200
        ];
    }

    /**
     * Cancel/Delete invitation.
     */
    public function cancelInvitation(): array
    {
        $rules = ['invitation_id' => ['required', 'integer']];

        $validateFieldMapError = TeamsForWoocommerceMembershipsHelper::validateFieldMap($rules, $this->fieldMappings);
        if ($validateFieldMapError) {
            return $validateFieldMapError;
        }

        $requiredFunction = 'wc_memberships_for_teams_get_invitation';
        $validateRequiredFunctionsError = TeamsForWoocommerceMembershipsHelper::validateRequiredFunctions($requiredFunction, $this->fieldMappings);

        if ($validateRequiredFunctionsError) {
            return $validateRequiredFunctionsError;
        }

        $invitationId = absint($this->fieldMappings['invitation_id']);
        $invitation = wc_memberships_for_teams_get_invitation($invitationId);

        if (!$invitation) {
            return [
                'response'    => __('Invitation not found.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 404
            ];
        }

        try {
            $invitation->cancel();

            return [
                'response'    => __('Invitation cancelled successfully.', 'bit-pi'),
                'payload'     => $this->fieldMappings,
                'status_code' => 200
            ];
        } catch (Exception $e) {
            return [
                'response'    => $e->getMessage(),
                'payload'     => $this->fieldMappings,
                'status_code' => 500
            ];
        }
    }
}
