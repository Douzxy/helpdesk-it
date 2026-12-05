<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use App\Settings\TicketSettings;

class TicketPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        // Display all tickets to Super Admin, Global Viewer, Global Staff, or IT team
        if ($user->hasAnyRole(['Super Admin', 'Global Viewer', 'Global Staff']) || $user->unit_id == 1) {
            return true;
        }

        // The Admin Unit/Unit Viewer can view tickets in their unit, owned by them, or assigned to them
        if ($user->hasAnyRole(['Admin Unit', 'Unit Viewer'])) {
            return $user->id == $ticket->owner_id || $ticket->unit_id == $user->unit_id || $ticket->responsible_id == $user->id || $ticket->transfer_target_id == $user->id;
        }

        // The staff unit can view tickets that have been assigned to them
        if ($user->hasRole('Staff Unit')) {
            return $user->id == $ticket->owner_id || $ticket->responsible_id == $user->id || $ticket->transfer_target_id == $user->id;
        }

        // The user can view their own ticket
        return $user->id == $ticket->owner_id || $ticket->responsible_id == $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Ticket $ticket): bool
    {
        // ticket closed
        if (in_array($ticket->ticketStatus->id, app(TicketSettings::class)->closed_status)) {
            return false;
        }

        // IT team / Super Admin / Global Staff can update tickets
        if ($user->hasAnyRole(['Super Admin', 'Global Staff']) || $user->unit_id == 1) {
            return true;
        }

        // The admin unit can update tickets in their unit or assigned to them
        if ($user->hasRole('Admin Unit')) {
            return $user->id == $ticket->owner_id || $ticket->unit_id == $user->unit_id || $ticket->responsible_id == $user->id;
        }

        // The staff unit can update tickets that have been assigned to them
        if ($user->hasRole('Staff Unit')) {
            return $user->id == $ticket->owner_id || $ticket->responsible_id == $user->id;
        }

        // The user can update their own ticket
        return $user->id == $ticket->owner_id || $ticket->responsible_id == $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Ticket $ticket): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Ticket $ticket): bool
    {
        return $user->id == $ticket->owner_id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Ticket $ticket): bool
    {
        return $user->id == $ticket->owner_id;
    }
}
