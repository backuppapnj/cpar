<?php

use App\Enums\CparStatus;
use App\Enums\UserRole;
use App\Models\Cpar;
use App\Models\User;
use App\Services\ApprovalService;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\mock;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->approver = User::factory()->create(['role' => UserRole::Coordinator]);
});

describe('approve', function () {
    it('processes approval successfully with valid data', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Reviewing,
            'reporter_id' => $this->user->id,
        ]);

        // Mock the ApprovalService
        $mockService = mock(ApprovalService::class);
        $mockService->shouldReceive('processApproval')
            ->once()
            ->with(
                \Mockery::type(Cpar::class),
                \Mockery::type(User::class),
                'approve',
                'Looks good to me'
            )
            ->andReturn($cpar);

        $response = actingAs($this->approver)->post(route('cpar.approve', $cpar), [
            'decision' => 'approve',
            'comment' => 'Looks good to me',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'CPAR berhasil disetujui.');
    });

    it('processes rejection successfully', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Reviewing,
            'reporter_id' => $this->user->id,
        ]);

        $mockService = mock(ApprovalService::class);
        $mockService->shouldReceive('processApproval')
            ->once()
            ->with(
                \Mockery::type(Cpar::class),
                \Mockery::type(User::class),
                'reject',
                'Does not meet requirements'
            )
            ->andReturn($cpar);

        $response = actingAs($this->approver)->post(route('cpar.approve', $cpar), [
            'decision' => 'reject',
            'comment' => 'Does not meet requirements',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'CPAR berhasil ditolak.');
    });

    it('processes revision request successfully', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Reviewing,
            'reporter_id' => $this->user->id,
        ]);

        $mockService = mock(ApprovalService::class);
        $mockService->shouldReceive('processApproval')
            ->once()
            ->with(
                \Mockery::type(Cpar::class),
                \Mockery::type(User::class),
                'revise',
                'Please add more details'
            )
            ->andReturn($cpar);

        $response = actingAs($this->approver)->post(route('cpar.approve', $cpar), [
            'decision' => 'revise',
            'comment' => 'Please add more details',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'CPAR dikembalikan untuk revisi.');
    });

    it('accepts approval without comment', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Reviewing,
            'reporter_id' => $this->user->id,
        ]);

        $mockService = mock(ApprovalService::class);
        $mockService->shouldReceive('processApproval')
            ->once()
            ->with(
                \Mockery::type(Cpar::class),
                \Mockery::type(User::class),
                'approve',
                null
            )
            ->andReturn($cpar);

        $response = actingAs($this->approver)->post(route('cpar.approve', $cpar), [
            'decision' => 'approve',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    });

    it('validates required decision field', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Reviewing,
            'reporter_id' => $this->user->id,
        ]);

        $response = actingAs($this->approver)->post(route('cpar.approve', $cpar), [
            'comment' => 'Some comment',
        ]);

        $response->assertSessionHasErrors('decision');
    });

    it('validates decision must be valid value', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Reviewing,
            'reporter_id' => $this->user->id,
        ]);

        $response = actingAs($this->approver)->post(route('cpar.approve', $cpar), [
            'decision' => 'invalid_decision',
            'comment' => 'Some comment',
        ]);

        $response->assertSessionHasErrors('decision');
    });

    it('validates comment max length', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Reviewing,
            'reporter_id' => $this->user->id,
        ]);

        $response = actingAs($this->approver)->post(route('cpar.approve', $cpar), [
            'decision' => 'approve',
            'comment' => str_repeat('a', 1001), // Exceeds 1000 char limit
        ]);

        $response->assertSessionHasErrors('comment');
    });

    it('handles service exceptions gracefully', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Reviewing,
            'reporter_id' => $this->user->id,
        ]);

        $mockService = mock(ApprovalService::class);
        $mockService->shouldReceive('processApproval')
            ->once()
            ->andThrow(new \Exception('Service error occurred'));

        $response = actingAs($this->approver)->post(route('cpar.approve', $cpar), [
            'decision' => 'approve',
            'comment' => 'Approved',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        expect(session('error'))->toContain('Gagal memproses approval');
    });

    it('requires authentication', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Reviewing,
        ]);

        $response = $this->post(route('cpar.approve', $cpar), [
            'decision' => 'approve',
            'comment' => 'Approved',
        ]);

        $response->assertRedirect(route('login'));
    });

    it('enforces authorization policy', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Draft, // Draft status, unauthorized
            'reporter_id' => $this->user->id,
        ]);

        $response = actingAs($this->user)->post(route('cpar.approve', $cpar), [
            'decision' => 'approve',
            'comment' => 'Approved',
        ]);

        $response->assertForbidden();
    });
});
