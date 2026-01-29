<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@codebank.com',
            'password' => 'Codebank@123',
        ]);

        /**
         * Below code is commented out.
         * Uncomment and modify as needed to assign
         * roles and permissions.
         * We are using spatie/laravel-permission package for roles and permissions.
         * */

        $role = Role::create(['name' => 'admin']);
        $permission = Permission::create(['name' => 'manage_dashboard']);
        $role->givePermissionTo($permission);
        $user->assignRole('admin');
    }
}
