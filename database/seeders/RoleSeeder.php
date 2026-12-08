<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => 'Super Admin',
                'description' => 'Memiliki seluruh akses dan kewenangan tertinggi dalam pengelolaan PANGLIMA.',
            ],
            [
                'name' => 'admin',
                'display_name' => 'Admin',
                'description' => 'Mengelola operasional PANGLIMA sesuai hak akses yang diberikan.',
            ],
            [
                'name' => 'member',
                'display_name' => 'Anggota',
                'description' => 'Pengguna yang mengikuti aktivitas dan layanan literasi PANGLIMA.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                array_merge($role, [
                    'is_active' => true,
                ])
            );
        }
    }
}
