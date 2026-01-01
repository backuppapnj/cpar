<?php

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => UserRole::Admin]);
    $this->staff = User::factory()->create(['role' => UserRole::Staff]);
    $this->department = Department::factory()->create();
});

describe('index', function () {
    it('displays user list for admin', function () {
        $initialCount = User::count(); // Count beforeEach users + seeded users
        $users = User::factory()->count(5)->create();
        $expectedTotal = $initialCount + 5;

        $response = $this->actingAs($this->admin)->get(route('admin.users.index'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Users/Index')
            ->has('users.data', $expectedTotal)
        );
    });

    it('denies access to non-admin users', function () {
        $response = $this->actingAs($this->staff)->get(route('admin.users.index'));

        $response->assertForbidden();
    });

    it('can search users by name', function () {
        User::factory()->create(['name' => 'John Doe']);
        User::factory()->create(['name' => 'Jane Smith']);

        $response = $this->actingAs($this->admin)->get(route('admin.users.index', ['search' => 'John']));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('users.data.0.name', 'John Doe')
        );
    });

    it('can filter by role', function () {
        User::factory()->count(3)->create(['role' => UserRole::Staff]);
        User::factory()->count(2)->create(['role' => UserRole::Coordinator]);

        $response = $this->actingAs($this->admin)->get(route('admin.users.index', ['role' => UserRole::Staff->value]));

        $response->assertSuccessful();
    });
});

describe('create', function () {
    it('displays create form for admin', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.users.create'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Users/Create')
            ->has('departments')
        );
    });

    it('denies access to non-admin', function () {
        $response = $this->actingAs($this->staff)->get(route('admin.users.create'));

        $response->assertForbidden();
    });
});

describe('store', function () {
    it('creates new user with valid data', function () {
        $userData = [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'nip' => '123456',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => UserRole::Staff->value,
            'department_id' => $this->department->id,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.users.store'), $userData);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'newuser@example.com',
            'name' => 'New User',
        ]);
    });

    it('validates required fields', function () {
        $response = $this->actingAs($this->admin)->post(route('admin.users.store'), []);

        $response->assertSessionHasErrors(['name', 'email', 'password', 'role', 'department_id']);
    });

    it('validates unique email', function () {
        $existingUser = User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Test',
            'email' => 'existing@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => UserRole::Staff->value,
            'department_id' => $this->department->id,
        ]);

        $response->assertSessionHasErrors('email');
    });

    it('requires password confirmation', function () {
        $response = $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Test',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different',
            'role' => UserRole::Staff->value,
            'department_id' => $this->department->id,
        ]);

        $response->assertSessionHasErrors('password');
    });

    it('denies access to non-admin', function () {
        $response = $this->actingAs($this->staff)->post(route('admin.users.store'), []);

        $response->assertForbidden();
    });
});

describe('show', function () {
    it('displays user details for admin', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($this->admin)->get(route('admin.users.show', $user));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Users/Show')
            ->has('user')
        );
    });

    it('allows user to view their own profile', function () {
        $response = $this->actingAs($this->staff)->get(route('admin.users.show', $this->staff));

        $response->assertSuccessful();
    });

    it('denies staff from viewing other users', function () {
        $otherUser = User::factory()->create();

        $response = $this->actingAs($this->staff)->get(route('admin.users.show', $otherUser));

        $response->assertForbidden();
    });
});

describe('edit', function () {
    it('displays edit form for admin', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($this->admin)->get(route('admin.users.edit', $user));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Users/Edit')
            ->has('user')
            ->has('departments')
        );
    });

    it('allows user to edit their own profile', function () {
        $response = $this->actingAs($this->staff)->get(route('admin.users.edit', $this->staff));

        $response->assertSuccessful();
    });

    it('denies staff from editing other users', function () {
        $otherUser = User::factory()->create();

        $response = $this->actingAs($this->staff)->get(route('admin.users.edit', $otherUser));

        $response->assertForbidden();
    });
});

describe('update', function () {
    it('updates user with valid data', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($this->admin)->put(route('admin.users.update', $user), [
            'name' => 'Updated Name',
            'email' => $user->email,
            'role' => $user->role->value,
            'department_id' => $this->department->id,
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
        ]);
    });

    it('updates password when provided', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($this->admin)->put(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
            'role' => $user->role->value,
            'department_id' => $this->department->id,
        ]);

        $response->assertRedirect();
        expect(Hash::check('newpassword123', $user->fresh()->password))->toBeTrue();
    });

    it('does not update password when not provided', function () {
        $user = User::factory()->create();
        $originalPassword = $user->password;

        $response = $this->actingAs($this->admin)->put(route('admin.users.update', $user), [
            'name' => 'New Name',
            'email' => $user->email,
            'role' => $user->role->value,
            'department_id' => $this->department->id,
        ]);

        expect($user->fresh()->password)->toBe($originalPassword);
    });

    it('validates unique email except for current user', function () {
        $user1 = User::factory()->create(['email' => 'user1@example.com']);
        $user2 = User::factory()->create(['email' => 'user2@example.com']);

        // Should fail - email taken by another user
        $response = $this->actingAs($this->admin)->put(route('admin.users.update', $user1), [
            'name' => $user1->name,
            'email' => 'user2@example.com',
            'role' => $user1->role->value,
            'department_id' => $this->department->id,
        ]);

        $response->assertSessionHasErrors('email');

        // Should succeed - same email as current user
        $response = $this->actingAs($this->admin)->put(route('admin.users.update', $user1), [
            'name' => $user1->name,
            'email' => 'user1@example.com',
            'role' => $user1->role->value,
            'department_id' => $this->department->id,
        ]);

        $response->assertRedirect();
    });

    it('denies non-admin from updating other users', function () {
        $otherUser = User::factory()->create();

        $response = $this->actingAs($this->staff)->put(route('admin.users.update', $otherUser), [
            'name' => 'Hacked',
        ]);

        $response->assertForbidden();
    });
});

describe('destroy', function () {
    it('deletes user for admin', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('admin.users.destroy', $user));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    });

    it('prevents admin from deleting themselves', function () {
        $response = $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->admin));

        $response->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    });

    it('denies non-admin from deleting users', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($this->staff)->delete(route('admin.users.destroy', $user));

        $response->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    });
});

it('requires authentication for all admin routes', function () {
    $user = User::factory()->create();

    $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    $this->get(route('admin.users.create'))->assertRedirect(route('login'));
    $this->post(route('admin.users.store'))->assertRedirect(route('login'));
    $this->get(route('admin.users.show', $user))->assertRedirect(route('login'));
    $this->get(route('admin.users.edit', $user))->assertRedirect(route('login'));
    $this->put(route('admin.users.update', $user))->assertRedirect(route('login'));
    $this->delete(route('admin.users.destroy', $user))->assertRedirect(route('login'));
});

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
