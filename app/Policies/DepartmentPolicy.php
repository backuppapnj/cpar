<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\User;

class DepartmentPolicy
{
    /**
     * Determine whether the user can view any models.
     * All authenticated users can view departments.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * All authenticated users can view any department.
     */
    public function view(User $user, Department $department): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     * Only Admin can create departments.
     */
    public function create(User $user): bool
    {
        return $user->role === UserRole::Admin;
    }

    /**
     * Determine whether the user can update the model.
     * Only Admin can update departments.
     */
    public function update(User $user, Department $department): bool
    {
        return $user->role === UserRole::Admin;
    }

    /**
     * Determine whether the user can delete the model.
     * Only Admin can delete departments.
     */
    public function delete(User $user, Department $department): bool
    {
        return $user->role === UserRole::Admin;
    }

    /**
     * Determine whether the user can restore the model.
     * Only Admin can restore departments.
     */
    public function restore(User $user, Department $department): bool
    {
        return $user->role === UserRole::Admin;
    }

    /**
     * Determine whether the user can permanently delete the model.
     * Only Admin can force delete departments.
     */
    public function forceDelete(User $user, Department $department): bool
    {
        return $user->role === UserRole::Admin;
    }
}
