<?php

namespace App\Services;

use App\Enums\CparStatus;
use App\Enums\UserRole;
use App\Models\Cpar;
use App\Models\CparApproval;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class ApprovalService
{
    /**
     * Define valid state transitions
     * Format: current_status => [allowed_next_statuses]
     */
    protected array $allowedTransitions = [
        CparStatus::Draft->value => [CparStatus::Submitted->value],
        CparStatus::Submitted->value => [CparStatus::Reviewing->value, CparStatus::Rejected->value],
        CparStatus::Reviewing->value => [CparStatus::Investigating->value, CparStatus::Rejected->value],
        CparStatus::Investigating->value => [CparStatus::Verifying->value, CparStatus::Rejected->value],
        CparStatus::Verifying->value => [CparStatus::Approved->value, CparStatus::Rejected->value],
        CparStatus::Approved->value => [CparStatus::Closed->value],
        CparStatus::Closed->value => [],
        CparStatus::Rejected->value => [CparStatus::Draft->value, CparStatus::Submitted->value],
    ];

    /**
     * Define role requirements for each transition
     * Format: from_status => to_status => [allowed_roles]
     */
    protected array $roleTransitions = [
        CparStatus::Draft->value => [
            CparStatus::Submitted->value => [UserRole::Staff->value, UserRole::Coordinator->value],
        ],
        CparStatus::Submitted->value => [
            CparStatus::Reviewing->value => [UserRole::Coordinator->value, UserRole::Verifier->value, UserRole::Head->value],
            CparStatus::Rejected->value => [UserRole::Coordinator->value, UserRole::Verifier->value, UserRole::Head->value],
        ],
        CparStatus::Reviewing->value => [
            CparStatus::Investigating->value => [UserRole::Coordinator->value, UserRole::Verifier->value, UserRole::Head->value],
            CparStatus::Rejected->value => [UserRole::Coordinator->value, UserRole::Verifier->value, UserRole::Head->value],
        ],
        CparStatus::Investigating->value => [
            CparStatus::Verifying->value => [UserRole::Verifier->value, UserRole::Head->value],
            CparStatus::Rejected->value => [UserRole::Verifier->value, UserRole::Head->value],
        ],
        CparStatus::Verifying->value => [
            CparStatus::Approved->value => [UserRole::Head->value],
            CparStatus::Rejected->value => [UserRole::Head->value],
        ],
        CparStatus::Approved->value => [
            CparStatus::Closed->value => [UserRole::Coordinator->value, UserRole::Verifier->value, UserRole::Head->value],
        ],
        CparStatus::Rejected->value => [
            CparStatus::Draft->value => [UserRole::Staff->value, UserRole::Coordinator->value],
            CparStatus::Submitted->value => [UserRole::Staff->value, UserRole::Coordinator->value],
        ],
    ];

    /**
     * Process an approval decision for a CPAR
     *
     * @param  Cpar  $cpar  The CPAR to process
     * @param  User  $actor  The user making the decision
     * @param  string  $decision  The decision: 'approve', 'reject', 'revise'
     * @param  string|null  $comment  Optional comment for the decision
     * @param  CparStatus|null  $targetStatus  Optional target status (if null, will be determined automatically)
     * @return Cpar The updated CPAR
     *
     * @throws InvalidArgumentException
     * @throws RuntimeException
     */
    public function processApproval(
        Cpar $cpar,
        User $actor,
        string $decision,
        ?string $comment = null,
        ?CparStatus $targetStatus = null
    ): Cpar {
        // Validate decision
        if (! in_array($decision, ['approve', 'reject', 'revise'])) {
            throw new InvalidArgumentException("Invalid decision: {$decision}. Must be 'approve', 'reject', or 'revise'.");
        }

        // Determine target status based on decision
        if ($targetStatus === null) {
            $targetStatus = $this->determineTargetStatus($cpar->status, $decision);
        }

        // Validate transition
        if (! $this->canTransition($cpar->status, $targetStatus)) {
            throw new RuntimeException(
                "Invalid transition from {$cpar->status->value} to {$targetStatus->value}"
            );
        }

        // Validate actor access
        if (! $this->canActorPerformTransition($cpar->status, $targetStatus, $actor->role)) {
            throw new RuntimeException(
                "User with role {$actor->role->value} cannot perform transition from {$cpar->status->value} to {$targetStatus->value}"
            );
        }

        return DB::transaction(function () use ($cpar, $actor, $decision, $comment, $targetStatus) {
            $oldStatus = $cpar->status;

            // Update CPAR status
            $cpar->status = $targetStatus;
            $cpar->save();

            // Create approval record
            CparApproval::create([
                'cpar_id' => $cpar->id,
                'user_id' => $actor->id,
                'status' => $decision,
                'comments' => $comment,
                'approved_at' => now(),
            ]);

            // Refresh the model with relationships
            $cpar->refresh();
            $cpar->load(['approvals.user', 'reporter', 'category', 'department']);

            return $cpar;
        });
    }

    /**
     * Check if a transition from current status to target status is valid
     */
    public function canTransition(CparStatus $currentStatus, CparStatus $targetStatus): bool
    {
        $allowedStatuses = $this->allowedTransitions[$currentStatus->value] ?? [];

        return in_array($targetStatus->value, $allowedStatuses);
    }

    /**
     * Check if an actor with given role can perform a specific transition
     */
    public function canActorPerformTransition(
        CparStatus $currentStatus,
        CparStatus $targetStatus,
        UserRole $actorRole
    ): bool {
        $allowedRoles = $this->roleTransitions[$currentStatus->value][$targetStatus->value] ?? [];

        return in_array($actorRole->value, $allowedRoles);
    }

    /**
     * Determine the target status based on current status and decision
     */
    protected function determineTargetStatus(CparStatus $currentStatus, string $decision): CparStatus
    {
        return match ([$currentStatus, $decision]) {
            // Reject scenarios - go back one step or to rejected
            [CparStatus::Submitted, 'reject'] => CparStatus::Rejected,
            [CparStatus::Reviewing, 'reject'] => CparStatus::Rejected,
            [CparStatus::Investigating, 'reject'] => CparStatus::Rejected,
            [CparStatus::Verifying, 'reject'] => CparStatus::Rejected,

            // Revise scenarios - similar to reject but may go back to earlier states
            [CparStatus::Submitted, 'revise'] => CparStatus::Rejected,
            [CparStatus::Reviewing, 'revise'] => CparStatus::Rejected,
            [CparStatus::Investigating, 'revise'] => CparStatus::Rejected,
            [CparStatus::Verifying, 'revise'] => CparStatus::Rejected,

            // Approve scenarios - move forward
            [CparStatus::Draft, 'approve'] => CparStatus::Submitted,
            [CparStatus::Submitted, 'approve'] => CparStatus::Reviewing,
            [CparStatus::Reviewing, 'approve'] => CparStatus::Investigating,
            [CparStatus::Investigating, 'approve'] => CparStatus::Verifying,
            [CparStatus::Verifying, 'approve'] => CparStatus::Approved,
            [CparStatus::Approved, 'approve'] => CparStatus::Closed,
            [CparStatus::Rejected, 'approve'] => CparStatus::Submitted,

            default => throw new InvalidArgumentException(
                "Cannot determine target status for {$currentStatus->value} with decision '{$decision}'"
            ),
        };
    }

    /**
     * Get all possible next statuses for a given current status
     *
     * @return array<CparStatus>
     */
    public function getNextStatuses(CparStatus $currentStatus): array
    {
        $allowedValues = $this->allowedTransitions[$currentStatus->value] ?? [];

        return array_map(
            fn (string $value) => CparStatus::from($value),
            $allowedValues
        );
    }

    /**
     * Get next statuses that a specific user role can transition to
     *
     * @return array<CparStatus>
     */
    public function getNextStatusesForRole(CparStatus $currentStatus, UserRole $role): array
    {
        $nextStatuses = [];
        $transitions = $this->roleTransitions[$currentStatus->value] ?? [];

        foreach ($transitions as $targetStatus => $allowedRoles) {
            if (in_array($role->value, $allowedRoles)) {
                $nextStatuses[] = CparStatus::from($targetStatus);
            }
        }

        return $nextStatuses;
    }
}
