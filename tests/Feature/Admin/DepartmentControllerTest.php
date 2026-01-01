<?php

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => UserRole::Admin]);
    $this->staff = User::factory()->create(['role' => UserRole::Staff]);
});

describe('index', function () {
    it('displays department list for admin', function () {
        $initialCount = Department::count();
        $departments = Department::factory()->count(5)->create();
        $expectedTotal = $initialCount + 5;

        $response = $this->actingAs($this->admin)->get(route('admin.departments.index'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Departments/Index')
            ->has('departments.data', $expectedTotal)
        );
    });

    it('allows staff to view departments list', function () {
        $response = $this->actingAs($this->staff)->get(route('admin.departments.index'));

        $response->assertSuccessful();
    });

    it('can search departments by name', function () {
        Department::factory()->create(['name' => 'Human Resources']);
        Department::factory()->create(['name' => 'Engineering']);

        $response = $this->actingAs($this->admin)->get(route('admin.departments.index', ['search' => 'Human']));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('departments.data.0.name', 'Human Resources')
        );
    });
});

describe('create', function () {
    it('displays create form for admin', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.departments.create'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Departments/Create')
        );
    });

    it('denies access to non-admin', function () {
        $response = $this->actingAs($this->staff)->get(route('admin.departments.create'));

        $response->assertForbidden();
    });
});

describe('store', function () {
    it('creates new department with valid data', function () {
        $departmentData = [
            'name' => 'Quality Assurance',
            'description' => 'QA Department',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.departments.store'), $departmentData);

        $response->assertRedirect(route('admin.departments.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('departments', [
            'name' => 'Quality Assurance',
            'description' => 'QA Department',
        ]);
    });

    it('validates required fields', function () {
        $response = $this->actingAs($this->admin)->post(route('admin.departments.store'), []);

        $response->assertSessionHasErrors(['name']);
    });

    it('validates unique name', function () {
        $existingDept = Department::factory()->create(['name' => 'Existing Department']);

        $response = $this->actingAs($this->admin)->post(route('admin.departments.store'), [
            'name' => 'Existing Department',
        ]);

        $response->assertSessionHasErrors('name');
    });

    it('can create department with parent', function () {
        $parent = Department::factory()->create(['name' => 'Parent Dept']);

        $response = $this->actingAs($this->admin)->post(route('admin.departments.store'), [
            'name' => 'Child Dept',
            'parent_id' => $parent->id,
        ]);

        $response->assertRedirect(route('admin.departments.index'));

        $this->assertDatabaseHas('departments', [
            'name' => 'Child Dept',
            'parent_id' => $parent->id,
        ]);
    });

    it('denies access to non-admin', function () {
        $response = $this->actingAs($this->staff)->post(route('admin.departments.store'), []);

        $response->assertForbidden();
    });
});

describe('show', function () {
    it('displays department details', function () {
        $department = Department::factory()->create();

        $response = $this->actingAs($this->admin)->get(route('admin.departments.show', $department));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Departments/Show')
            ->has('department')
        );
    });

    it('allows staff to view department details', function () {
        $department = Department::factory()->create();

        $response = $this->actingAs($this->staff)->get(route('admin.departments.show', $department));

        $response->assertSuccessful();
    });
});

describe('edit', function () {
    it('displays edit form for admin', function () {
        $department = Department::factory()->create();

        $response = $this->actingAs($this->admin)->get(route('admin.departments.edit', $department));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Departments/Edit')
        );
    });

    it('denies access to non-admin', function () {
        $department = Department::factory()->create();

        $response = $this->actingAs($this->staff)->get(route('admin.departments.edit', $department));

        $response->assertForbidden();
    });
});

describe('update', function () {
    it('updates department with valid data', function () {
        $department = Department::factory()->create();

        $response = $this->actingAs($this->admin)->put(route('admin.departments.update', $department), [
            'name' => 'Updated Department',
            'description' => 'Updated description',
        ]);

        $response->assertRedirect(route('admin.departments.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'Updated Department',
        ]);
    });

    it('validates unique name except for current department', function () {
        $dept1 = Department::factory()->create(['name' => 'Department 1']);
        $dept2 = Department::factory()->create(['name' => 'Department 2']);

        // Should fail - name taken by another department
        $response = $this->actingAs($this->admin)->put(route('admin.departments.update', $dept1), [
            'name' => 'Department 2',
        ]);

        $response->assertSessionHasErrors('name');

        // Should succeed - keeping same name
        $response = $this->actingAs($this->admin)->put(route('admin.departments.update', $dept1), [
            'name' => 'Department 1',
            'description' => 'Updated',
        ]);

        $response->assertRedirect(route('admin.departments.index'));
    });

    it('prevents department from being its own parent', function () {
        $department = Department::factory()->create();

        $response = $this->actingAs($this->admin)->put(route('admin.departments.update', $department), [
            'name' => $department->name,
            'parent_id' => $department->id,
        ]);

        $response->assertSessionHasErrors('parent_id');
    });

    it('denies non-admin from updating', function () {
        $department = Department::factory()->create();

        $response = $this->actingAs($this->staff)->put(route('admin.departments.update', $department), [
            'name' => 'Hacked',
        ]);

        $response->assertForbidden();
    });
});

describe('destroy', function () {
    it('deletes department for admin', function () {
        $department = Department::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('admin.departments.destroy', $department));

        $response->assertRedirect(route('admin.departments.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    });

    it('prevents deletion of department with users', function () {
        $department = Department::factory()->create();
        User::factory()->create(['department_id' => $department->id]);

        $response = $this->actingAs($this->admin)->delete(route('admin.departments.destroy', $department));

        $response->assertRedirect(route('admin.departments.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('departments', ['id' => $department->id]);
    });

    it('denies non-admin from deleting', function () {
        $department = Department::factory()->create();

        $response = $this->actingAs($this->staff)->delete(route('admin.departments.destroy', $department));

        $response->assertForbidden();
        $this->assertDatabaseHas('departments', ['id' => $department->id]);
    });
});

it('requires authentication for all admin routes', function () {
    $department = Department::factory()->create();

    $this->get(route('admin.departments.index'))->assertRedirect(route('login'));
    $this->get(route('admin.departments.create'))->assertRedirect(route('login'));
    $this->post(route('admin.departments.store'))->assertRedirect(route('login'));
    $this->get(route('admin.departments.show', $department))->assertRedirect(route('login'));
    $this->get(route('admin.departments.edit', $department))->assertRedirect(route('login'));
    $this->put(route('admin.departments.update', $department))->assertRedirect(route('login'));
    $this->delete(route('admin.departments.destroy', $department))->assertRedirect(route('login'));
});
