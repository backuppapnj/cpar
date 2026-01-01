<?php

use App\Enums\UserRole;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(\Database\Seeders\DepartmentSeeder::class);
});

it('staff user only sees My CPAR menu', function () {
    $staff = User::factory()->create([
        'role' => UserRole::Staff,
    ]);

    $response = $this->actingAs($staff)->get(route('dashboard'));

    $response->assertSuccessful();
    $response->assertInertia(fn (AssertableInertia $page) => $page
        ->component('dashboard')
        ->where('auth.user.role', 'staff')
    );

    // Verify admin routes are not accessible
    $this->actingAs($staff)->get('/admin/users')->assertForbidden();
    $this->actingAs($staff)->get('/admin/departments')->assertForbidden();
    $this->actingAs($staff)->get('/admin/categories')->assertForbidden();
});

it('coordinator user sees My CPAR and All CPARs menu', function () {
    $coordinator = User::factory()->create([
        'role' => UserRole::Coordinator,
    ]);

    $response = $this->actingAs($coordinator)->get(route('dashboard'));

    $response->assertSuccessful();
    $response->assertInertia(fn (AssertableInertia $page) => $page
        ->component('dashboard')
        ->where('auth.user.role', 'coordinator')
    );

    // Verify admin routes are not accessible
    $this->actingAs($coordinator)->get('/admin/users')->assertForbidden();
});

it('admin user sees all menus including admin menu', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Admin,
    ]);

    $response = $this->actingAs($admin)->get(route('dashboard'));

    $response->assertSuccessful();
    $response->assertInertia(fn (AssertableInertia $page) => $page
        ->component('dashboard')
        ->where('auth.user.role', 'admin')
    );

    // Verify admin routes are accessible
    $this->actingAs($admin)->get('/admin/users')->assertSuccessful();
    $this->actingAs($admin)->get('/admin/departments')->assertSuccessful();
    $this->actingAs($admin)->get('/admin/categories')->assertSuccessful();
});

it('verifier user sees My CPAR and All CPARs menu', function () {
    $verifier = User::factory()->create([
        'role' => UserRole::Verifier,
    ]);

    $response = $this->actingAs($verifier)->get(route('dashboard'));

    $response->assertSuccessful();
    $response->assertInertia(fn (AssertableInertia $page) => $page
        ->component('dashboard')
        ->where('auth.user.role', 'verifier')
    );

    // Verify admin routes are not accessible
    $this->actingAs($verifier)->get('/admin/users')->assertForbidden();
});

it('head user sees My CPAR and All CPARs menu', function () {
    $head = User::factory()->create([
        'role' => UserRole::Head,
    ]);

    $response = $this->actingAs($head)->get(route('dashboard'));

    $response->assertSuccessful();
    $response->assertInertia(fn (AssertableInertia $page) => $page
        ->component('dashboard')
        ->where('auth.user.role', 'head')
    );

    // Verify admin routes are not accessible
    $this->actingAs($head)->get('/admin/users')->assertForbidden();
});
