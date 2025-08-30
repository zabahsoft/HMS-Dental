<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $permissions = [
            'create',
            'edit',
            'delete',
            'read'
        ];
          foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create the roles
        Role::firstOrCreate(['name' => 'docotor']);
        Role::firstOrCreate(['name' => 'assistant']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
           $adminRole->syncPermissions($permissions);
    $adminUser = User::firstOrCreate(
            ['email' => 'admin@gmail.com'], // Use a unique email
            ['name' => 'Admin User', 'password' => bcrypt('password')] // Set a password
        );
         $adminUser->assignRole($adminRole);

    }
}
