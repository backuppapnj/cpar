<?php

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Cpar;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => UserRole::Admin]);
    $this->staff = User::factory()->create(['role' => UserRole::Staff]);
});

describe('index', function () {
    it('displays category list for admin', function () {
        Category::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.categories.index'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Categories/Index')
            ->has('categories')
        );
    });

    it('allows staff to view categories list', function () {
        Category::factory()->count(3)->create();

        $response = $this->actingAs($this->staff)->get(route('admin.categories.index'));

        $response->assertSuccessful();
    });

    it('can search categories by name', function () {
        Category::factory()->create(['name' => 'Corrective Action']);
        Category::factory()->create(['name' => 'Preventive Action']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.categories.index', ['search' => 'Corrective']));

        $response->assertSuccessful();
    });
});

describe('create', function () {
    it('displays create form for admin', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.categories.create'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Categories/Create')
        );
    });

    it('denies access to non-admin', function () {
        $response = $this->actingAs($this->staff)->get(route('admin.categories.create'));

        $response->assertForbidden();
    });
});

describe('store', function () {
    it('creates new category with valid data', function () {
        $data = [
            'name' => 'Test Category',
            'description' => 'Test Description',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.categories.store'), $data);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('categories', $data);
    });

    it('validates required fields', function () {
        $response = $this->actingAs($this->admin)->post(route('admin.categories.store'), []);

        $response->assertSessionHasErrors(['name']);
    });

    it('validates unique name', function () {
        Category::factory()->create(['name' => 'Existing Category']);

        $response = $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name' => 'Existing Category',
        ]);

        $response->assertSessionHasErrors(['name']);
    });

    it('denies access to non-admin', function () {
        $response = $this->actingAs($this->staff)->post(route('admin.categories.store'), [
            'name' => 'Test Category',
        ]);

        $response->assertForbidden();
    });
});

describe('show', function () {
    it('displays category details', function () {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->admin)->get(route('admin.categories.show', $category));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Categories/Show')
            ->has('category')
        );
    });

    it('allows staff to view category details', function () {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->staff)->get(route('admin.categories.show', $category));

        $response->assertSuccessful();
    });
});

describe('edit', function () {
    it('displays edit form for admin', function () {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->admin)->get(route('admin.categories.edit', $category));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Categories/Edit')
        );
    });

    it('denies access to non-admin', function () {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->staff)->get(route('admin.categories.edit', $category));

        $response->assertForbidden();
    });
});

describe('update', function () {
    it('updates category with valid data', function () {
        $category = Category::factory()->create();

        $data = [
            'name' => 'Updated Name',
            'description' => 'Updated Description',
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.categories.update', $category), $data);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('categories', $data);
    });

    it('validates unique name except for current category', function () {
        $category1 = Category::factory()->create(['name' => 'Category 1']);
        $category2 = Category::factory()->create(['name' => 'Category 2']);

        // Can use same name
        $response = $this->actingAs($this->admin)
            ->put(route('admin.categories.update', $category1), [
                'name' => 'Category 1',
            ]);
        $response->assertSessionHasNoErrors();

        // Cannot use other category's name
        $response = $this->actingAs($this->admin)
            ->put(route('admin.categories.update', $category1), [
                'name' => 'Category 2',
            ]);
        $response->assertSessionHasErrors(['name']);
    });

    it('denies non-admin from updating', function () {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->staff)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Updated',
            ]);

        $response->assertForbidden();
    });
});

describe('destroy', function () {
    it('deletes category for admin', function () {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $category));

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');
        $this->assertModelMissing($category);
    });

    it('prevents deletion of category with CPARs', function () {
        $category = Category::factory()->create();
        Cpar::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $category));

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('error');
        $this->assertModelExists($category);
    });

    it('denies non-admin from deleting', function () {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->staff)
            ->delete(route('admin.categories.destroy', $category));

        $response->assertForbidden();
    });
});

it('requires authentication for all admin routes', function () {
    $category = Category::factory()->create();

    $routes = [
        ['GET', route('admin.categories.index')],
        ['GET', route('admin.categories.create')],
        ['POST', route('admin.categories.store')],
        ['GET', route('admin.categories.show', $category)],
        ['GET', route('admin.categories.edit', $category)],
        ['PUT', route('admin.categories.update', $category)],
        ['DELETE', route('admin.categories.destroy', $category)],
    ];

    foreach ($routes as [$method, $url]) {
        $response = $this->call($method, $url);
        $response->assertRedirect(route('login'));
    }
});
