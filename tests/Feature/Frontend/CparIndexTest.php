<?php

use App\Enums\CparStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Cpar;
use App\Models\Department;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(\Database\Seeders\DepartmentSeeder::class);
    $this->seed(\Database\Seeders\CategorySeeder::class);

    $this->user = User::factory()->create([
        'role' => UserRole::Staff,
    ]);
});

it('displays CPAR list page', function () {
    Cpar::factory()->count(5)->create([
        'reporter_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->get(route('cpar.index'));

    $response->assertSuccessful();
    $response->assertInertia(
        fn (AssertableInertia $page) => $page
            ->component('Cpar/Index')
            ->has('cpars.data', 5)
            ->has('cpars.current_page')
            ->has('cpars.last_page'),
    );
});

it('filters CPAR by status', function () {
    Cpar::factory()->create([
        'reporter_id' => $this->user->id,
        'status' => CparStatus::Draft,
    ]);
    Cpar::factory()->create([
        'reporter_id' => $this->user->id,
        'status' => CparStatus::Submitted,
    ]);

    $response = $this->actingAs($this->user)->get(
        route('cpar.index', ['status' => 'draft']),
    );

    $response->assertSuccessful();
    $response->assertInertia(
        fn (AssertableInertia $page) => $page
            ->component('Cpar/Index')
            ->has('cpars.data', 1)
            ->where('cpars.data.0.status', 'draft'),
    );
});

it('searches CPAR by ticket number', function () {
    $cpar = Cpar::factory()->create([
        'reporter_id' => $this->user->id,
        'ticket_number' => 'CPAR/2026/01/001',
    ]);
    Cpar::factory()->create([
        'reporter_id' => $this->user->id,
        'ticket_number' => 'CPAR/2026/01/002',
    ]);

    $response = $this->actingAs($this->user)->get(
        route('cpar.index', ['search' => '001']),
    );

    $response->assertSuccessful();
    $response->assertInertia(
        fn (AssertableInertia $page) => $page
            ->component('Cpar/Index')
            ->has('cpars.data', 1)
            ->where('cpars.data.0.ticket_number', 'CPAR/2026/01/001'),
    );
});

it('paginates CPAR list', function () {
    Cpar::factory()->count(20)->create([
        'reporter_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->get(route('cpar.index'));

    $response->assertSuccessful();
    $response->assertInertia(
        fn (AssertableInertia $page) => $page
            ->component('Cpar/Index')
            ->has('cpars.data', 15) // Default per page is 15
            ->where('cpars.total', 20)
            ->where('cpars.last_page', 2),
    );
});

it('shows empty state when no CPARs exist', function () {
    $response = $this->actingAs($this->user)->get(route('cpar.index'));

    $response->assertSuccessful();
    $response->assertInertia(
        fn (AssertableInertia $page) => $page
            ->component('Cpar/Index')
            ->has('cpars.data', 0),
    );
});

it('filters CPAR by department', function () {
    $department = Department::factory()->create();

    Cpar::factory()->create([
        'reporter_id' => $this->user->id,
        'department_id' => $department->id,
    ]);
    Cpar::factory()->create([
        'reporter_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->get(
        route('cpar.index', ['department_id' => $department->id]),
    );

    $response->assertSuccessful();
    $response->assertInertia(
        fn (AssertableInertia $page) => $page
            ->component('Cpar/Index')
            ->has('cpars.data', 1)
            ->where('cpars.data.0.department_id', $department->id),
    );
});

it('filters CPAR by category', function () {
    $category = Category::first();

    Cpar::factory()->create([
        'reporter_id' => $this->user->id,
        'category_id' => $category->id,
    ]);
    Cpar::factory()->create([
        'reporter_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->get(
        route('cpar.index', ['category_id' => $category->id]),
    );

    $response->assertSuccessful();
    $response->assertInertia(
        fn (AssertableInertia $page) => $page
            ->component('Cpar/Index')
            ->has('cpars.data', 1)
            ->where('cpars.data.0.category_id', $category->id),
    );
});
