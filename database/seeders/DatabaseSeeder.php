<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run Shield and RolePermission seeders first to create roles/permissions
        $this->call([
            ShieldSeeder::class,
            RolePermissionSeeder::class,
        ]);

        User::factory(10)->create();

        $admin = User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@admin.com',
        ]);

        $admin->assignRole('super_admin');

        // Call resource seeders
        $this->call([
            BahanBakuSeeder::class,
            PostSeeder::class,
            ContactSeeder::class,
        ]);
    }
}
