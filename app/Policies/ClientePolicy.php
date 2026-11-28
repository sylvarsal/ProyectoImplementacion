<?php

namespace App\Policies;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ClientePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->rol, ['admin', 'recepcionista']);
    }

    public function view(User $user, Cliente $cliente): bool
    {
        return in_array($user->rol, ['admin', 'recepcionista']);
    }

    public function create(User $user): bool
    {
        return in_array($user->rol, ['admin', 'recepcionista']);
    }

    public function update(User $user, Cliente $cliente): bool
    {
        return in_array($user->rol, ['admin', 'recepcionista']);
    }

    public function delete(User $user, Cliente $cliente): bool
    {
        return $user->rol === 'admin';
    }

    public function restore(User $user, Cliente $cliente): bool
    {
        return $user->rol === 'admin';
    }

    public function forceDelete(User $user, Cliente $cliente): bool
    {
        return $user->rol === 'admin';
    }
}