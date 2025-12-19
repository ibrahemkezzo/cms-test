<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // =============================================
        // 1. Granular Permissions (مفصلة لكل عملية)
        // =============================================

        $permissions = [
            // Articles Management
            'view-articles',
            'create-articles',
            'edit-articles',
            'delete-articles',
            'publish-articles',      // Publish / Unpublish
            'unpublish-articles',

            // Categories Management
            'view-categories',
            'create-categories',
            'edit-categories',
            'delete-categories',

            // Comments Management
            'view-comments',
            'approve-comments',
            'reject-comments',
            'delete-comments',

            // Contact Messages Management
            'view-contact-messages',
            'mark-contact-as-reviewed',
            'delete-contact-messages',

            // Users Management
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',

            // Roles & Permissions Management (RBAC itself)
            'view-roles',
            'create-roles',
            'edit-roles',
            'delete-roles',
            'assign-roles',

            'view-permissions',
            'create-permissions',
            'edit-permissions',
            'delete-permissions',
            'assign-permissions',

            'access-settings',
            'edit-profile',
            'edit-website-settings',
            'manage-settings',
            'access-dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // =============================================
        // 2. Roles Definition
        // =============================================

        // Super Admin - Full control (all permissions)
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        // Editor - Content manager only (articles, categories, comments)
        $editor = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'web']);
        $editor->syncPermissions([
            'view-articles',
            'create-articles',
            'edit-articles',
            'delete-articles',
            'publish-articles',
            'unpublish-articles',

            'view-categories',
            'create-categories',
            'edit-categories',
            'delete-categories',

            'view-comments',
            'approve-comments',
            'reject-comments',
            'delete-comments',
            'access-settings',
            'access-dashboard',
            'edit-profile',
        ]);

        // Optional: Moderator role (for future expansion)
        $moderator = Role::firstOrCreate(['name' => 'moderator', 'guard_name' => 'web']);
        $moderator->syncPermissions([
            'view-comments',
            'approve-comments',
            'reject-comments',
            'delete-comments',
            'view-contact-messages',
            'mark-contact-as-reviewed',
            'access-settings',
            'edit-profile',
            'access-dashboard',
        ]);

        // =============================================
        // 3. Default Users
        // =============================================

        $superAdminUser = User::firstOrCreate([
            'email' => 'admin@gmail.com',
        ], [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $superAdminUser->syncRoles('super-admin');

        $editorUser = User::firstOrCreate([
            'email' => 'editor@gmail.com',
        ], [
            'name' => 'Content Editor',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $editorUser->syncRoles('editor');

        $moderatorUser = User::firstOrCreate([
            'email' => 'moderator@gmail.com',
        ], [
            'name' => 'Moderator',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $moderatorUser->syncRoles('moderator');
    }
}
