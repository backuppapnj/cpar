<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\CparController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

    Route::get('test-styling', function () {
        return Inertia::render('test-styling');
    })->name('test.styling');

    // CPAR Routes
    Route::resource('cpar', CparController::class);
    Route::post('cpar/{cpar}/progress', [CparController::class, 'updateProgress'])
        ->name('cpar.progress');

    // CPAR Approval Routes
    Route::post('cpar/{cpar}/approve', [ApprovalController::class, 'approve'])
        ->name('cpar.approve');

    // Admin Routes - Only accessible by Admin role
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('can:viewAny,App\Models\User')
        ->group(function () {
            Route::resource('users', UserController::class);
            Route::resource('departments', DepartmentController::class);
            Route::resource('categories', CategoryController::class);
        });
});

require __DIR__.'/settings.php';
