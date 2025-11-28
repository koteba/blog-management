<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User management
            'view users',
            'create users',
            'edit users',
            'delete users',
            
            // Content management
            'view content',
            'create content',
            'edit content',
            'delete content',
            
            // Categories
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',
            
            // Materials
                // Materials (removed)
            

            
            // Posts
            'view posts',
            'create posts',
            'edit posts',
            'delete posts',
            'publish posts',
            
            // System settings
            'manage settings',
            'view reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        
        // System Admin - Full access
        $adminRole = Role::firstOrCreate(['name' => 'System Admin']);
        $adminRole->syncPermissions(Permission::all());

        // Editor - Content management without user management
        $editorRole = Role::firstOrCreate(['name' => 'Editor']);
        $editorRole->syncPermissions([
            'view content',
            'create content',
            'edit content',
            'view categories',
            'create categories',
            'edit categories',

            'view posts',
            'create posts',
            'edit posts',
            'publish posts',
        ]);

        // Visitor - Read-only access
        $visitorRole = Role::firstOrCreate(['name' => 'Visitor']);
        $visitorRole->syncPermissions([
            'view content',
            'view categories',

            'view posts',
        ]);

        // Create default users
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password123'),
            ]
        );
        $admin->assignRole('System Admin');

        $editor = User::firstOrCreate(
            ['email' => 'editor@example.com'],
            [
                'name' => 'Editor User',
                'password' => Hash::make('password123'),
            ]
        );
        $editor->assignRole('Editor');

        $visitor = User::firstOrCreate(
            ['email' => 'visitor@example.com'],
            [
                'name' => 'Visitor User',
                'password' => Hash::make('password123'),
            ]
        );
        $visitor->assignRole('Visitor');
    }
}