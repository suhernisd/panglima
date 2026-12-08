<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;

class MakeSuperAdmin extends Command
{
    protected $signature = 'panglima:make-super-admin {email}';

    protected $description = 'Memberikan akses Super Admin kepada akun PANGLIMA';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (!$user) {
            $this->error('Akun dengan email tersebut tidak ditemukan.');
            return self::FAILURE;
        }

        $role = Role::firstOrCreate(
            ['name' => 'super_admin'],
            [
                'display_name' => 'Super Admin',
                'description' => 'Memiliki seluruh akses PANGLIMA.',
                'is_active' => true,
            ]
        );

        $role->update(['is_active' => true]);

        $user->roles()->syncWithoutDetaching([$role->id]);

        $user->update([
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->info('Akun berhasil diberikan akses Super Admin.');
        $this->line('Nama: ' . $user->name);
        $this->line('Email: ' . $user->email);

        return self::SUCCESS;
    }
}
