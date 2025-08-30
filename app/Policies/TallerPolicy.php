<?php

namespace App\Policies;

use App\Models\Taller;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TallerPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Todos pueden ver la lista de talleres
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Taller $taller): bool
    {
        return true; // Todos pueden ver los detalles de un taller
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Taller $taller): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Taller $taller): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Taller $taller): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Taller $taller): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can finalizar the model.
     */
    public function finalizar(User $user, Taller $taller): bool
    {
        return $user->isAdmin();
    }
}
