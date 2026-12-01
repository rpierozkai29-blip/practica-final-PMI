<?php

namespace App\Policies;

use App\Models\SupportTicket;
use App\Models\User;

/**
 * Verifica la propiedad de cada solicitud.
 * Aunque el usuario cambie el ID en la URL (/tickets/5/edit), si no es suyo recibe 403.
 */
class SupportTicketPolicy
{
    public function view(User $user, SupportTicket $ticket): bool
    {
        return $user->id === $ticket->user_id;
    }

    public function update(User $user, SupportTicket $ticket): bool
    {
        return $user->id === $ticket->user_id;
    }

    public function delete(User $user, SupportTicket $ticket): bool
    {
        return $user->id === $ticket->user_id;
    }
}
