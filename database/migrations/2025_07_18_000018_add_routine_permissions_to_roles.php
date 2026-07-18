<?php

use App\Models\Role;
use Illuminate\Database\Migrations\Migration;

/**
 * Grant the new routine permissions to existing roles so upgrading
 * installs don't lose access to a menu that just appeared.
 * Administrators hold '*' and are unaffected.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (Role::all() as $role) {
            $perms = $role->permissions ?? [];

            if (in_array('*', $perms, true)) {
                continue;
            }

            // Anyone who already sees academic output can read the routine.
            if (array_intersect($perms, ['academics.manage', 'exams.manage', 'reportcards.view'])) {
                $perms[] = 'routines.view';
            }

            // Only academic setup managers may edit it.
            if (in_array('academics.manage', $perms, true)) {
                $perms[] = 'routines.manage';
            }

            $role->update(['permissions' => array_values(array_unique($perms))]);
        }
    }

    public function down(): void
    {
        foreach (Role::all() as $role) {
            $perms = array_values(array_diff($role->permissions ?? [], ['routines.view', 'routines.manage']));
            $role->update(['permissions' => $perms]);
        }
    }
};
