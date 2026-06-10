<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat 4 role utama (jika belum ada)
        $roles = [
            'Admin Gudang',
            'Kepala Produksi',
            'Staff QC',
            'Pimpinan',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate([
                'name'       => $roleName,
                'guard_name' => 'web',
            ]);
        }

        // Buat user demo untuk setiap role
        $users = [
            [
                'name'     => 'Admin Gudang',
                'email'    => 'gudang@simbah.com',
                'password' => Hash::make('password'),
                'role'     => 'Admin Gudang',
            ],
            [
                'name'     => 'Kepala Produksi',
                'email'    => 'produksi@simbah.com',
                'password' => Hash::make('password'),
                'role'     => 'Kepala Produksi',
            ],
            [
                'name'     => 'Staff QC',
                'email'    => 'qc@simbah.com',
                'password' => Hash::make('password'),
                'role'     => 'Staff QC',
            ],
            [
                'name'     => 'Pimpinan',
                'email'    => 'pimpinan@simbah.com',
                'password' => Hash::make('password'),
                'role'     => 'Pimpinan',
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);

            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );

            $user->syncRoles([$role]);
        }

        $this->command->info('✅ 4 Role dan user demo berhasil dibuat.');
        $this->command->table(
            ['Email', 'Password', 'Role'],
            [
                ['gudang@simbah.com',   'password', 'Admin Gudang'],
                ['produksi@simbah.com', 'password', 'Kepala Produksi'],
                ['qc@simbah.com',       'password', 'Staff QC'],
                ['pimpinan@simbah.com', 'password', 'Pimpinan'],
            ]
        );
    }
}
