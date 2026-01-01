<?php

use App\Enums\CparStatus;
use App\Enums\UrgencyLevel;
use App\Models\Category;
use App\Models\Cpar;
use App\Models\Department;
use App\Models\User;

test('cpar model has correct fillable attributes', function () {
    $fillable = (new Cpar)->getFillable();

    expect($fillable)->toContain('ticket_number', 'title', 'description', 'status', 'urgency');
});

test('cpar model casts status to CparStatus enum', function () {
    $cpar = Cpar::factory()->create(['status' => CparStatus::Draft]);

    expect($cpar->status)->toBeInstanceOf(CparStatus::class);
    expect($cpar->status)->toBe(CparStatus::Draft);
});

test('cpar model casts urgency to UrgencyLevel enum', function () {
    $cpar = Cpar::factory()->create(['urgency' => UrgencyLevel::High]);

    expect($cpar->urgency)->toBeInstanceOf(UrgencyLevel::class);
    expect($cpar->urgency)->toBe(UrgencyLevel::High);
});

test('cpar belongs to category', function () {
    $category = Category::factory()->create();
    $cpar = Cpar::factory()->create(['category_id' => $category->id]);

    expect($cpar->category)->toBeInstanceOf(Category::class);
    expect($cpar->category->id)->toBe($category->id);
});

test('cpar belongs to reporter user', function () {
    $user = User::factory()->create();
    $cpar = Cpar::factory()->create(['reporter_id' => $user->id]);

    expect($cpar->reporter)->toBeInstanceOf(User::class);
    expect($cpar->reporter->id)->toBe($user->id);
});

test('cpar belongs to department', function () {
    $department = Department::factory()->create();
    $cpar = Cpar::factory()->create(['department_id' => $department->id]);

    expect($cpar->department)->toBeInstanceOf(Department::class);
    expect($cpar->department->id)->toBe($department->id);
});

test('cpar has many comments', function () {
    $cpar = Cpar::factory()->create();

    expect($cpar->comments())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class);
});

test('cpar has soft deletes', function () {
    $cpar = Cpar::factory()->create();
    $id = $cpar->id;

    $cpar->delete();

    expect(Cpar::find($id))->toBeNull();
    expect(Cpar::withTrashed()->find($id))->not->toBeNull();
});
