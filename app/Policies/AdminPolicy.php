<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AdminPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view admin dashboard.
     */
    public function viewAdminDashboard(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view statistics.
     */
    public function viewStats(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can manage users.
     */
    public function manageUsers(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can manage all inscriptions.
     */
    public function manageInscriptions(User $user): bool
    {
        return $user->isAdmin();
    }
}
