<?php

namespace App\Policies;

use App\Models\EstadoProducto;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EstadoProductoPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->rol, ['admin', 'recepcionista']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, EstadoProducto $estadoProducto): bool
    {
        return in_array($user->rol, ['admin', 'recepcionista']);
    }

    /**
     * Determine whether the user can create models.
     * Los estados solo se administran desde los seeders.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, EstadoProducto $estadoProducto): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, EstadoProducto $estadoProducto): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, EstadoProducto $estadoProducto): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, EstadoProducto $estadoProducto): bool
    {
        return false;
    }
}