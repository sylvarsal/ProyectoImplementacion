<?php

namespace App\Policies;

use App\Models\Pedido;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PedidoPolicy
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
    public function view(User $user, Pedido $pedido): bool
    {
        return in_array($user->rol, ['admin', 'recepcionista']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->rol, ['admin', 'recepcionista']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Pedido $pedido): bool
    {
        return in_array($user->rol, ['admin', 'recepcionista']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Pedido $pedido): bool
    {
        return $user->rol === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Pedido $pedido): bool
    {
        return $user->rol === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Pedido $pedido): bool
    {
        return $user->rol === 'admin';
    }

    /**
     * Determine whether the user can change the order status (sin cancelar).
     */
    public function cambiarEstado(User $user, Pedido $pedido): bool
    {
        return in_array($user->rol, ['admin', 'recepcionista']);
    }

    /**
     * Determine whether the user can cancel the order.
     * RN13: solo se cancela si el pedido está en "Recibido".
     */
    public function cancelar(User $user, Pedido $pedido): bool
    {
        return $user->rol === 'admin'
            && $pedido->estadoPedido?->nombre_estado === 'Recibido';
    }
}