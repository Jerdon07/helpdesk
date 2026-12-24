<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TicketPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole('administrator')) return true;

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('tickets.view');
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo('tickets.view')
            && in_array($user->id, [
                $ticket->created_by,
                $ticket->assigned_to,
            ], true);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('tickets.create');
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo('tickets.update')
            && $ticket->created_by === $user->id;
    }

    public function assign(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo('tickets.assign');
    }

    public function resolve(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo('tickets.resolve')
            && $ticket->assigned_to === $user->id;
    }

    public function close(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo('tickets.close')
            && $ticket->created_by === $user->id;
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo('tickets.delete')
            && $ticket->created_by === $user->id;
    }
}
