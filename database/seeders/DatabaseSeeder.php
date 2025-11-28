<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Use RolePermissionSeeder instead of the inline user factory seeding.
        // This will create roles, permissions and default role-based users.
        $this->call(RolePermissionSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(PostSeeder::class);

        // If you want to keep the old inline user creation for reference,
        // uncomment the block below. It's disabled to avoid running both seeders.
        /*
        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin'),
            // الاصناف
            'categories_index' => 1,
            'categories_create' => 1,
            'categories_edit' => 1,
            'categories_show' => 1,
            // المواد
            'materials_index' => 1,
            'materials_create' => 1,
            'materials_edit' => 1,
            'materials_show' => 1,
            // المستخدمين
            'users_index' => 1,
            'users_create' => 1,
            'users_edit' => 1,
            'users_show' => 1,

            // الفواتير
            'invoices_index' => 1,
            'invoices_create' => 1,
            'invoices_edit' => 1,
            'invoices_show' => 1,
        ]);
        */
    }
}
