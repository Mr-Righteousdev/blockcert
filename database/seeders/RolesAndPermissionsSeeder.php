<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            // Institution Management
            'view_institutions',
            'create_institutions',
            'edit_institutions',
            'delete_institutions',
            'approve_institutions',
            'suspend_institutions',

            // User Management
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'assign_roles',

            // Certificate Batch Management
            'view_batches',
            'create_batches',
            'edit_batches',
            'delete_batches',
            'approve_batches',
            'reject_batches',
            'issue_batches',

            // Certificate Management
            'view_certificates',
            'create_certificates',
            'edit_certificates',
            'delete_certificates',
            'revoke_certificates',
            'generate_certificates',
            'download_certificates',

            // Verification & Audit
            'view_verification_logs',
            'view_audit_trail',
            'export_verification_logs',

            // Reports
            'view_reports',
            'export_reports',
            'view_analytics',

            // Settings
            'manage_institution_settings',
            'manage_system_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create Roles and Assign Permissions

        // 1. Super Admin Role
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        // 2. Institution Admin Role
        $institutionAdmin = Role::firstOrCreate(['name' => 'institution_admin', 'guard_name' => 'web']);
        $institutionAdmin->syncPermissions([
            // Institution Management (limited)
            'view_institutions',
            'edit_institutions',

            // User Management (within their institution)
            'view_users',
            'create_users',
            'edit_users',

            // Certificate Batch Management
            'view_batches',
            'create_batches',
            'edit_batches',
            'approve_batches',
            'issue_batches',

            // Certificate Management
            'view_certificates',
            'create_certificates',
            'edit_certificates',
            'revoke_certificates',
            'generate_certificates',
            'download_certificates',

            // Verification & Audit
            'view_verification_logs',
            'view_audit_trail',
            'export_verification_logs',

            // Reports
            'view_reports',
            'export_reports',
            'view_analytics',

            // Settings
            'manage_institution_settings',
        ]);

        // 3. Signer Role
        $signer = Role::firstOrCreate(['name' => 'signer', 'guard_name' => 'web']);
        $signer->syncPermissions([
            'view_batches',
            'view_certificates',
            'approve_batches',
            'view_verification_logs',
            'view_audit_trail',
        ]);
    }
}
