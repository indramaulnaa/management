<?php

    namespace Database\Seeders;

    use App\Models\Permission;
    use App\Models\Role;
    use Illuminate\Database\Seeder;

    class RolePermissionSeeder extends Seeder
    {
        /**
         * Run the database seeds.
         */
        public function run(): void
        {
            $adminRole = Role::where('name', 'admin')->first();
            $organizerRole = Role::where('name', 'organizer')->first();
            $attendeeRole = Role::where('name', 'attendee')->first();

            // Ambil semua permission yang ada
            $allPermissions = Permission::pluck('id');
            // Query permission manajemen event (gunakan nama baru: update_event)
            $eventManagementPermissions = Permission::whereIn('name', [
                'create_event',
                //'edit_event', // <-- NAMA LAMA
                'update_event', // <-- NAMA BARU
                'delete_event',
                'view_event'
            ])->pluck('id');
            $attendeePermissions = Permission::whereIn('name', ['view_event', 'join_event', 'review_event'])->pluck('id');

            // 1. Admin mendapat SEMUA permission (Termasuk manage_users)
            if ($adminRole) {
                // Ambil semua ID permission
                $adminPermissions = Permission::pluck('id');
                $adminRole->permissions()->sync($adminPermissions);
            }

            // 2. Organizer mendapat permission manajemen event dan attendee
            if ($organizerRole) {
                $organizerPermissions = $eventManagementPermissions->merge($attendeePermissions)->unique();
                $organizerRole->permissions()->sync($organizerPermissions);
            }

            // 3. Attendee mendapat permission sebagai pengunjung
            if ($attendeeRole) {
                $attendeeRole->permissions()->sync($attendeePermissions);
            }
        }
    }
    
