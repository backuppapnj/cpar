<?php

use App\Enums\UserRole;
use App\Models\Cpar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('CparPolicy viewAny', function () {
    it('allows Admin to view any CPARs', function () {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        expect($admin->can('viewAny', Cpar::class))->toBeTrue();
    });

    it('allows Coordinator to view any CPARs', function () {
        $coordinator = User::factory()->create(['role' => UserRole::Coordinator]);

        expect($coordinator->can('viewAny', Cpar::class))->toBeTrue();
    });

    it('allows Verifier to view any CPARs', function () {
        $verifier = User::factory()->create(['role' => UserRole::Verifier]);

        expect($verifier->can('viewAny', Cpar::class))->toBeTrue();
    });

    it('allows Head to view any CPARs', function () {
        $head = User::factory()->create(['role' => UserRole::Head]);

        expect($head->can('viewAny', Cpar::class))->toBeTrue();
    });

    it('denies Staff from viewing any CPARs', function () {
        $staff = User::factory()->create(['role' => UserRole::Staff]);

        expect($staff->can('viewAny', Cpar::class))->toBeFalse();
    });
});

describe('CparPolicy view', function () {
    it('allows any authenticated user to view a CPAR', function () {
        $user = User::factory()->create(['role' => UserRole::Staff]);
        $cpar = Cpar::factory()->create();

        expect($user->can('view', $cpar))->toBeTrue();
    });
});

describe('CparPolicy create', function () {
    it('allows any authenticated user to create a CPAR', function () {
        $user = User::factory()->create(['role' => UserRole::Staff]);

        expect($user->can('create', Cpar::class))->toBeTrue();
    });
});

describe('CparPolicy update', function () {
    it('allows Admin to update any CPAR', function () {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $cpar = Cpar::factory()->create();

        expect($admin->can('update', $cpar))->toBeTrue();
    });

    it('allows reporter to update their own CPAR', function () {
        $reporter = User::factory()->create(['role' => UserRole::Staff]);
        $cpar = Cpar::factory()->create(['reporter_id' => $reporter->id]);

        expect($reporter->can('update', $cpar))->toBeTrue();
    });

    it('denies non-reporter from updating CPAR', function () {
        $user = User::factory()->create(['role' => UserRole::Staff]);
        $cpar = Cpar::factory()->create();

        expect($user->can('update', $cpar))->toBeFalse();
    });
});

describe('CparPolicy delete', function () {
    it('allows Admin to delete a CPAR', function () {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $cpar = Cpar::factory()->create();

        expect($admin->can('delete', $cpar))->toBeTrue();
    });

    it('denies non-Admin from deleting a CPAR', function () {
        $user = User::factory()->create(['role' => UserRole::Coordinator]);
        $cpar = Cpar::factory()->create();

        expect($user->can('delete', $cpar))->toBeFalse();
    });
});

describe('CparPolicy restore', function () {
    it('allows Admin to restore a deleted CPAR', function () {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $cpar = Cpar::factory()->create();
        $cpar->delete();

        expect($admin->can('restore', $cpar))->toBeTrue();
    });

    it('denies non-Admin from restoring a CPAR', function () {
        $user = User::factory()->create(['role' => UserRole::Coordinator]);
        $cpar = Cpar::factory()->create();
        $cpar->delete();

        expect($user->can('restore', $cpar))->toBeFalse();
    });
});

describe('CparPolicy forceDelete', function () {
    it('allows Admin to force delete a CPAR', function () {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $cpar = Cpar::factory()->create();

        expect($admin->can('forceDelete', $cpar))->toBeTrue();
    });

    it('denies non-Admin from force deleting a CPAR', function () {
        $user = User::factory()->create(['role' => UserRole::Head]);
        $cpar = Cpar::factory()->create();

        expect($user->can('forceDelete', $cpar))->toBeFalse();
    });
});

describe('CparPolicy approve', function () {
    it('allows Coordinator to approve a CPAR', function () {
        $coordinator = User::factory()->create(['role' => UserRole::Coordinator]);
        $cpar = Cpar::factory()->create();

        expect($coordinator->can('approve', $cpar))->toBeTrue();
    });

    it('allows Verifier to approve a CPAR', function () {
        $verifier = User::factory()->create(['role' => UserRole::Verifier]);
        $cpar = Cpar::factory()->create();

        expect($verifier->can('approve', $cpar))->toBeTrue();
    });

    it('allows Head to approve a CPAR', function () {
        $head = User::factory()->create(['role' => UserRole::Head]);
        $cpar = Cpar::factory()->create();

        expect($head->can('approve', $cpar))->toBeTrue();
    });

    it('denies Admin from approving a CPAR', function () {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $cpar = Cpar::factory()->create();

        expect($admin->can('approve', $cpar))->toBeFalse();
    });

    it('denies Staff from approving a CPAR', function () {
        $staff = User::factory()->create(['role' => UserRole::Staff]);
        $cpar = Cpar::factory()->create();

        expect($staff->can('approve', $cpar))->toBeFalse();
    });
});

describe('CparPolicy assign', function () {
    it('allows Admin to assign a CPAR', function () {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $cpar = Cpar::factory()->create();

        expect($admin->can('assign', $cpar))->toBeTrue();
    });

    it('allows Coordinator to assign a CPAR', function () {
        $coordinator = User::factory()->create(['role' => UserRole::Coordinator]);
        $cpar = Cpar::factory()->create();

        expect($coordinator->can('assign', $cpar))->toBeTrue();
    });

    it('allows Head to assign a CPAR', function () {
        $head = User::factory()->create(['role' => UserRole::Head]);
        $cpar = Cpar::factory()->create();

        expect($head->can('assign', $cpar))->toBeTrue();
    });

    it('denies Verifier from assigning a CPAR', function () {
        $verifier = User::factory()->create(['role' => UserRole::Verifier]);
        $cpar = Cpar::factory()->create();

        expect($verifier->can('assign', $cpar))->toBeFalse();
    });

    it('denies Staff from assigning a CPAR', function () {
        $staff = User::factory()->create(['role' => UserRole::Staff]);
        $cpar = Cpar::factory()->create();

        expect($staff->can('assign', $cpar))->toBeFalse();
    });
});
