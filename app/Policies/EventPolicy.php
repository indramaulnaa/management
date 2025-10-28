<?php

    namespace App\Policies;

    use App\Models\User;
    use App\Models\Event;

    class EventPolicy
    {
        /**
         * Determine whether the user can view any models.
         * Admin dan Organizer bisa lihat semua event miliknya/semua. Attendee bisa lihat semua.
         */
        public function viewAny(User $user): bool
        {
            // Semua role yang login bisa lihat daftar event
            return true;
        }

        /**
         * Determine whether the user can view the model.
         * Semua role bisa lihat detail event individu.
         */
        public function view(User $user, Event $event): bool
        {
             // Logika bisa disesuaikan, misalnya event private vs public
            return true;
        }

        /**
         * Determine whether the user can create models.
         * Hanya user dengan permission create_event (biasanya Organizer).
         */
        public function create(User $user): bool
        {
            return $user->hasPermission('create_event');
        }

        /**
         * Determine whether the user can update the model.
         * Hanya user PEMILIK event DAN punya permission update_event.
         */
        public function update(User $user, Event $event): bool
        {
            // Cek kepemilikan DAN permission
            return $user->id === $event->organizer_id
                && $user->hasPermission('update_event'); // <-- Gunakan nama permission yang benar
        }

        /**
         * Determine whether the user can delete the model.
         * Hanya user PEMILIK event DAN punya permission delete_event.
         */
        public function delete(User $user, Event $event): bool
        {
            return $user->id === $event->organizer_id
                && $user->hasPermission('delete_event');
        }

        /**
         * Determine whether the user can restore the model.
         * (Jika menggunakan Soft Deletes)
         */
        public function restore(User $user, Event $event): bool
        {
            // Biasanya sama dengan update/delete logic
            return $user->id === $event->organizer_id
                && $user->hasPermission('update_event'); // Atau permission khusus 'restore_event'
        }

        /**
         * Determine whether the user can permanently delete the model.
         * (Jika menggunakan Soft Deletes)
         */
        public function forceDelete(User $user, Event $event): bool
        {
            // Biasanya sama dengan delete logic atau hanya admin
            return $user->id === $event->organizer_id
                && $user->hasPermission('delete_event'); // Atau hanya admin ($user->isAdmin())
        }
    }
    
