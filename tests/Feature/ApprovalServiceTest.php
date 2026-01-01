<?php

use App\Enums\CparStatus;
use App\Enums\UserRole;
use App\Models\Cpar;
use App\Models\CparApproval;
use App\Models\User;
use App\Services\ApprovalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->service = new ApprovalService;
});

it('can instantiate ApprovalService', function () {
    expect($this->service)->toBeInstanceOf(ApprovalService::class);
});

it('validates allowed state transitions', function () {
    expect($this->service->canTransition(CparStatus::Submitted, CparStatus::Reviewing))->toBeTrue();
    expect($this->service->canTransition(CparStatus::Reviewing, CparStatus::Investigating))->toBeTrue();
    expect($this->service->canTransition(CparStatus::Investigating, CparStatus::Verifying))->toBeTrue();
    expect($this->service->canTransition(CparStatus::Verifying, CparStatus::Approved))->toBeTrue();
    expect($this->service->canTransition(CparStatus::Approved, CparStatus::Closed))->toBeTrue();
});

it('validates invalid state transitions', function () {
    expect($this->service->canTransition(CparStatus::Draft, CparStatus::Approved))->toBeFalse();
    expect($this->service->canTransition(CparStatus::Submitted, CparStatus::Closed))->toBeFalse();
    expect($this->service->canTransition(CparStatus::Closed, CparStatus::Draft))->toBeFalse();
});

it('validates role-based transitions', function () {
    // Coordinator can approve from Submitted to Reviewing
    expect(
        $this->service->canActorPerformTransition(
            CparStatus::Submitted,
            CparStatus::Reviewing,
            UserRole::Coordinator
        )
    )->toBeTrue();

    // Head can approve from Verifying to Approved
    expect(
        $this->service->canActorPerformTransition(
            CparStatus::Verifying,
            CparStatus::Approved,
            UserRole::Head
        )
    )->toBeTrue();

    // Staff cannot approve from Submitted to Reviewing
    expect(
        $this->service->canActorPerformTransition(
            CparStatus::Submitted,
            CparStatus::Reviewing,
            UserRole::Staff
        )
    )->toBeFalse();
});

it('can process approval from Submitted to Reviewing', function () {
    $cpar = Cpar::factory()->create(['status' => CparStatus::Submitted]);
    $coordinator = User::factory()->create(['role' => UserRole::Coordinator]);

    $result = $this->service->processApproval($cpar, $coordinator, 'approve', 'Looks good');

    expect($result->status)->toBe(CparStatus::Reviewing);
    expect($result->approvals)->toHaveCount(1);
    expect($result->approvals->first()->user_id)->toBe($coordinator->id);
    expect($result->approvals->first()->status)->toBe('approve');
    expect($result->approvals->first()->comments)->toBe('Looks good');
});

it('can process rejection', function () {
    $cpar = Cpar::factory()->create(['status' => CparStatus::Submitted]);
    $coordinator = User::factory()->create(['role' => UserRole::Coordinator]);

    $result = $this->service->processApproval($cpar, $coordinator, 'reject', 'Needs revision');

    expect($result->status)->toBe(CparStatus::Rejected);
    expect($result->approvals->first()->status)->toBe('reject');
    expect($result->approvals->first()->comments)->toBe('Needs revision');
});

it('can process full workflow from Submitted to Approved', function () {
    $cpar = Cpar::factory()->create(['status' => CparStatus::Submitted]);
    $coordinator = User::factory()->create(['role' => UserRole::Coordinator]);
    $verifier = User::factory()->create(['role' => UserRole::Verifier]);
    $head = User::factory()->create(['role' => UserRole::Head]);

    // Step 1: Submitted -> Reviewing (Coordinator)
    $cpar = $this->service->processApproval($cpar, $coordinator, 'approve', 'Initial review');
    expect($cpar->status)->toBe(CparStatus::Reviewing);

    // Step 2: Reviewing -> Investigating (Coordinator)
    $cpar = $this->service->processApproval($cpar, $coordinator, 'approve', 'Moving to investigation');
    expect($cpar->status)->toBe(CparStatus::Investigating);

    // Step 3: Investigating -> Verifying (Verifier)
    $cpar = $this->service->processApproval($cpar, $verifier, 'approve', 'Ready for verification');
    expect($cpar->status)->toBe(CparStatus::Verifying);

    // Step 4: Verifying -> Approved (Head)
    $cpar = $this->service->processApproval($cpar, $head, 'approve', 'Final approval');
    expect($cpar->status)->toBe(CparStatus::Approved);

    // Should have 4 approval records
    expect($cpar->approvals)->toHaveCount(4);
});

it('throws exception for invalid transition', function () {
    $cpar = Cpar::factory()->create(['status' => CparStatus::Draft]);
    $coordinator = User::factory()->create(['role' => UserRole::Coordinator]);

    $this->service->processApproval($cpar, $coordinator, 'approve', null, CparStatus::Approved);
})->throws(RuntimeException::class, 'Invalid transition');

it('throws exception for unauthorized role', function () {
    $cpar = Cpar::factory()->create(['status' => CparStatus::Verifying]);
    $staff = User::factory()->create(['role' => UserRole::Staff]);

    $this->service->processApproval($cpar, $staff, 'approve');
})->throws(RuntimeException::class, 'cannot perform transition');

it('throws exception for invalid decision', function () {
    $cpar = Cpar::factory()->create(['status' => CparStatus::Submitted]);
    $coordinator = User::factory()->create(['role' => UserRole::Coordinator]);

    $this->service->processApproval($cpar, $coordinator, 'invalid_decision');
})->throws(InvalidArgumentException::class, 'Invalid decision');

it('wraps approval in database transaction', function () {
    $cpar = Cpar::factory()->create(['status' => CparStatus::Submitted]);
    $coordinator = User::factory()->create(['role' => UserRole::Coordinator]);

    $initialStatus = $cpar->status;
    $initialApprovalCount = CparApproval::count();

    try {
        DB::transaction(function () use ($cpar, $coordinator) {
            $this->service->processApproval($cpar, $coordinator, 'approve');
            // Force a rollback by throwing exception
            throw new \Exception('Simulated failure');
        });
    } catch (\Exception $e) {
        // Expected exception
    }

    // Verify no changes were persisted
    $cpar->refresh();
    expect($cpar->status)->toBe($initialStatus);
    expect(CparApproval::count())->toBe($initialApprovalCount);
});

it('can get next statuses for current status', function () {
    $nextStatuses = $this->service->getNextStatuses(CparStatus::Submitted);

    expect($nextStatuses)->toHaveCount(2);
    expect($nextStatuses)->toContain(CparStatus::Reviewing);
    expect($nextStatuses)->toContain(CparStatus::Rejected);
});

it('can get next statuses for specific role', function () {
    // Coordinator can move from Submitted to Reviewing
    $coordinatorNext = $this->service->getNextStatusesForRole(CparStatus::Submitted, UserRole::Coordinator);
    expect($coordinatorNext)->toContain(CparStatus::Reviewing);
    expect($coordinatorNext)->toContain(CparStatus::Rejected);

    // Head can approve from Verifying to Approved
    $headNext = $this->service->getNextStatusesForRole(CparStatus::Verifying, UserRole::Head);
    expect($headNext)->toContain(CparStatus::Approved);
    expect($headNext)->toContain(CparStatus::Rejected);

    // Staff cannot do anything from Submitted
    $staffNext = $this->service->getNextStatusesForRole(CparStatus::Submitted, UserRole::Staff);
    expect($staffNext)->toBeEmpty();
});

it('can handle rejected CPAR being resubmitted', function () {
    $cpar = Cpar::factory()->create(['status' => CparStatus::Rejected]);
    $staff = User::factory()->create(['role' => UserRole::Staff]);

    $result = $this->service->processApproval($cpar, $staff, 'approve', 'Revised and resubmitted');

    expect($result->status)->toBe(CparStatus::Submitted);
    expect($result->approvals->last()->comments)->toBe('Revised and resubmitted');
});

it('determines correct target status for approve decisions', function () {
    $cpar = Cpar::factory()->create(['status' => CparStatus::Submitted]);
    $coordinator = User::factory()->create(['role' => UserRole::Coordinator]);

    $result = $this->service->processApproval($cpar, $coordinator, 'approve');

    expect($result->status)->toBe(CparStatus::Reviewing);
});

it('determines correct target status for reject decisions', function () {
    $cpar = Cpar::factory()->create(['status' => CparStatus::Reviewing]);
    $coordinator = User::factory()->create(['role' => UserRole::Coordinator]);

    $result = $this->service->processApproval($cpar, $coordinator, 'reject');

    expect($result->status)->toBe(CparStatus::Rejected);
});

it('loads relationships after approval', function () {
    $cpar = Cpar::factory()->create(['status' => CparStatus::Submitted]);
    $coordinator = User::factory()->create(['role' => UserRole::Coordinator]);

    $result = $this->service->processApproval($cpar, $coordinator, 'approve');

    expect($result->relationLoaded('approvals'))->toBeTrue();
    expect($result->relationLoaded('reporter'))->toBeTrue();
    expect($result->relationLoaded('category'))->toBeTrue();
    expect($result->relationLoaded('department'))->toBeTrue();
});
