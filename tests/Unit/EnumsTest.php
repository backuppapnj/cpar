<?php

use App\Enums\CparStatus;
use App\Enums\UrgencyLevel;
use App\Enums\UserRole;

describe('CparStatus Enum', function () {
    it('should have correct number of cases', function () {
        expect(CparStatus::cases())->toHaveCount(8);
    });

    it('should return correct labels', function () {
        expect(CparStatus::Draft->label())->toBe('Draft');
        expect(CparStatus::Submitted->label())->toBe('Diajukan');
        expect(CparStatus::Approved->label())->toBe('Disetujui');
    });

    it('should return correct colors', function () {
        expect(CparStatus::Draft->color())->toBe('gray');
        expect(CparStatus::Approved->color())->toBe('green');
        expect(CparStatus::Rejected->color())->toBe('red');
    });
});

describe('UserRole Enum', function () {
    it('should have correct number of cases', function () {
        expect(UserRole::cases())->toHaveCount(5);
    });

    it('should return correct labels', function () {
        expect(UserRole::Admin->label())->toBe('Administrator');
        expect(UserRole::Staff->label())->toBe('Staf/PP/JSP');
        expect(UserRole::Head->label())->toBe('Ketua/Wakil Ketua');
    });

    it('should return correct permission levels', function () {
        expect(UserRole::Admin->permissionLevel())->toBe(5);
        expect(UserRole::Staff->permissionLevel())->toBe(1);
        expect(UserRole::Head->permissionLevel())->toBe(4);
    });

    it('should have hierarchical permission levels', function () {
        expect(UserRole::Admin->permissionLevel())
            ->toBeGreaterThan(UserRole::Staff->permissionLevel());
        expect(UserRole::Head->permissionLevel())
            ->toBeGreaterThan(UserRole::Coordinator->permissionLevel());
    });
});

describe('UrgencyLevel Enum', function () {
    it('should have correct number of cases', function () {
        expect(UrgencyLevel::cases())->toHaveCount(4);
    });

    it('should return correct labels', function () {
        expect(UrgencyLevel::Low->label())->toBe('Rendah');
        expect(UrgencyLevel::Critical->label())->toBe('Kritis');
    });

    it('should return correct colors', function () {
        expect(UrgencyLevel::Critical->color())->toBe('red');
        expect(UrgencyLevel::Low->color())->toBe('gray');
    });

    it('should have values method for validation', function () {
        $values = UrgencyLevel::values();
        expect($values)->toBeArray();
        expect($values)->toContain('low', 'medium', 'high', 'critical');
    });
});
