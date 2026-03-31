<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'mark-attendance', 'view-attendance',
            'submit-leave', 'approve-leave',
            'assign-task', 'submit-task', 'approve-task',
            'view-reports', 'manage-users',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        $student = Role::firstOrCreate(['name' => 'student']);
        $student->syncPermissions([
            'mark-attendance', 'view-attendance',
            'submit-leave', 'submit-task'
        ]);

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        $hr = Role::firstOrCreate(['name' => 'hr']);
        $hr->syncPermissions(['approve-leave', 'view-reports', 'manage-users']);
    }
}