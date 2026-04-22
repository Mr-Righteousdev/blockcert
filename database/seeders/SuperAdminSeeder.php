<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@certify.ug'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('Admin@2024!'),
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ]
        );

        $superAdmin->assignRole('super_admin');

        // Create a backup super admin
        $backupAdmin = User::firstOrCreate(
            ['email' => 'supervisor@certify.ug'],
            [
                'name' => 'Platform Supervisor',
                'password' => Hash::make('Supervisor@2024!'),
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ]
        );

        $backupAdmin->assignRole('super_admin');

        $this->command->info('Super Admin accounts created:');
        $this->command->table(
            ['Name', 'Email', 'Password'],
            [
                ['System Administrator', 'admin@certify.ug', 'Admin@2024!'],
                ['Platform Supervisor', 'supervisor@certify.ug', 'Supervisor@2024!'],
            ]
        );
    }
}
