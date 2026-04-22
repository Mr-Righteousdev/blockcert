<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::query()->updateOrCreate(['name' => 'admin']);
        $permissions = Permission::all()->pluck('name')->toArray();
        $role->givePermissionTo($permissions);

        $admin = User::factory()->create([
            'name' => 'Admin Main',
            'email' => 'admin@gmail.com',
        ]);

        $admin->assignRole('admin');

    }
}
