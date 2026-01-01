<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Cpar;
use App\Models\User;

class CparPolicy
{
    /**
     * Determine whether the user can view any models.
     * All authenticated users can view CPARs (staff sees own, others see all).
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can access the index
        // The controller will handle filtering based on role
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * All authenticated users can view any CPAR.
     */
    public function view(User $user, Cpar $cpar): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     * All authenticated users can create CPARs.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     * Only the reporter (owner) or Admin can update a CPAR.
     */
    public function update(User $user, Cpar $cpar): bool
    {
        return $user->role === UserRole::Admin || $user->id === $cpar->reporter_id;
    }

    /**
     * Determine whether the user can delete the model.
     * Only Admin can delete CPARs.
     */
    public function delete(User $user, Cpar $cpar): bool
    {
        return $user->role === UserRole::Admin;
    }

    /**
     * Determine whether the user can restore the model.
     * Only Admin can restore soft-deleted CPARs.
     */
    public function restore(User $user, Cpar $cpar): bool
    {
        return $user->role === UserRole::Admin;
    }

    /**
     * Determine whether the user can permanently delete the model.
     * Only Admin can force delete CPARs.
     */
    public function forceDelete(User $user, Cpar $cpar): bool
    {
        return $user->role === UserRole::Admin;
    }

    /**
     * Determine whether the user can approve the model.
     * Only Coordinator, Verifier, and Head can approve CPARs.
     */
    public function approve(User $user, Cpar $cpar): bool
    {
        return in_array($user->role, [
            UserRole::Coordinator,
            UserRole::Verifier,
            UserRole::Head,
        ]);
    }

    /**
     * Determine whether the user can assign the CPAR to someone.
     * Only Admin, Coordinator, and Head can assign CPARs.
     */
    public function assign(User $user, Cpar $cpar): bool
    {
        return in_array($user->role, [
            UserRole::Admin,
            UserRole::Coordinator,
            UserRole::Head,
        ]);
    }
}
