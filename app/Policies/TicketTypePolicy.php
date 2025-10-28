<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TicketTypePolicy
{
    /**
     * Determine whether the user can create models.
     * User mendapat $event dari controller
     */
    public function create(User $user, Event $event): bool
    {
        // Hanya user yang memiliki event yang bisa membuat tipe tiket
        // PERBAIKAN: Menggunakan 'organizer_id' sesuai dengan skema database
        return $user->id === $event->organizer_id;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TicketType $ticketType): bool
    {
        // Hanya user yang memiliki event terkait yang bisa mengupdate
        // PERBAIKAN: Menggunakan 'organizer_id' sesuai dengan skema database
        return $user->id === $ticketType->event->organizer_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TicketType $ticketType): bool
    {
        // Hanya user yang memiliki event terkait yang bisa menghapus
        // PERBAIKAN: Menggunakan 'organizer_id' sesuai dengan skema database
        return $user->id === $ticketType->event->organizer_id;
    }
}
