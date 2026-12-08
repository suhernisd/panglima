<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            [
                'name' => 'dashboard',
                'display_name' => 'Dashboard',
                'description' => 'Ringkasan dan informasi utama portal admin.',
                'icon' => 'bi bi-speedometer2',
                'sort_order' => 1,
            ],
            [
                'name' => 'manajemen-anggota',
                'display_name' => 'Manajemen Anggota',
                'description' => 'Pengelolaan data dan keanggotaan PANGLIMA.',
                'icon' => 'bi bi-people',
                'sort_order' => 2,
            ],
            [
                'name' => 'perpustakaan-digital',
                'display_name' => 'Perpustakaan Digital',
                'description' => 'Pengelolaan koleksi dan layanan perpustakaan digital.',
                'icon' => 'bi bi-book',
                'sort_order' => 3,
            ],
            [
                'name' => 'aktivitas-literasi',
                'display_name' => 'Aktivitas Literasi',
                'description' => 'Pengelolaan kuis, permainan, dan aktivitas literasi.',
                'icon' => 'bi bi-controller',
                'sort_order' => 4,
            ],
            [
                'name' => 'kontribusi-dan-karya',
                'display_name' => 'Kontribusi dan Karya',
                'description' => 'Pengelolaan kontribusi anggota dan karya literasi.',
                'icon' => 'bi bi-journal-richtext',
                'sort_order' => 5,
            ],
            [
                'name' => 'komunitas-dan-moderasi',
                'display_name' => 'Komunitas dan Moderasi',
                'description' => 'Pengelolaan forum diskusi dan moderasi komunitas.',
                'icon' => 'bi bi-chat-square-text',
                'sort_order' => 6,
            ],
            [
                'name' => 'layanan-ai',
                'display_name' => 'Layanan AI',
                'description' => 'Pengelolaan layanan kecerdasan buatan PANGLIMA.',
                'icon' => 'bi bi-robot',
                'sort_order' => 7,
            ],
            [
                'name' => 'data-master',
                'display_name' => 'Data Master',
                'description' => 'Pengelolaan data referensi dan konfigurasi utama.',
                'icon' => 'bi bi-database',
                'sort_order' => 8,
            ],
            [
                'name' => 'xp-dan-pangkat-literasi',
                'display_name' => 'XP dan Pangkat Literasi',
                'description' => 'Pengaturan XP dan perkembangan pangkat literasi.',
                'icon' => 'bi bi-trophy',
                'sort_order' => 9,
            ],
            [
                'name' => 'analitik-dan-laporan',
                'display_name' => 'Analitik dan Laporan',
                'description' => 'Penyajian analitik dan laporan kegiatan PANGLIMA.',
                'icon' => 'bi bi-bar-chart-line',
                'sort_order' => 10,
            ],
            [
                'name' => 'pengguna-dan-hak-akses',
                'display_name' => 'Pengguna dan Hak Akses',
                'description' => 'Pengelolaan pengguna, role, permission, dan modul.',
                'icon' => 'bi bi-shield-lock',
                'sort_order' => 11,
            ],
            [
                'name' => 'pengaturan-sistem',
                'display_name' => 'Pengaturan Sistem',
                'description' => 'Pengaturan umum dan konfigurasi sistem.',
                'icon' => 'bi bi-gear',
                'sort_order' => 12,
            ],
        ];

        foreach ($modules as $module) {
            Module::updateOrCreate(
                ['name' => $module['name']],
                array_merge($module, [
                    'is_active' => true,
                ])
            );
        }
    }
}
