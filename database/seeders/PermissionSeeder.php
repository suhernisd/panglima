<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [

            // DASHBOARD
            'dashboard' => [
                [
                    'name' => 'admin.access',
                    'display_name' => 'Dashboard',
                    'route_name' => 'admin.dashboard',
                    'icon' => 'bi bi-house-door',
                    'description' => 'Mengakses halaman dashboard admin.',
                ],
            ],

            // MANAJEMEN ANGGOTA
            'manajemen-anggota' => [
                [
                    'name' => 'members.view',
                    'display_name' => 'Data Anggota',
                    'route_name' => 'admin.members.index',
                    'icon' => 'bi bi-person-lines-fill',
                    'description' => 'Melihat dan mengelola data anggota.',
                ],
            ],

            // PERPUSTAKAAN DIGITAL
            'perpustakaan-digital' => [
                [
                    'name' => 'books.manage',
                    'display_name' => 'Manajemen Buku',
                    'route_name' => 'admin.books.index',
                    'icon' => 'bi bi-book-half',
                    'description' => 'Mengelola koleksi buku digital.',
                ],
            ],

            // AKTIVITAS LITERASI
            'aktivitas-literasi' => [
                [
                    'name' => 'quizzes.view',
                    'display_name' => 'Manajemen Kuis',
                    'route_name' => 'admin.activities.quizzes.index',
                    'icon' => 'bi bi-patch-question',
                    'description' => 'Mengelola aktivitas kuis literasi.',
                ],
                [
                    'name' => 'question-groups.view',
                    'display_name' => 'Kelompok Soal',
                    'route_name' => 'admin.question-groups.index',
                    'icon' => 'bi bi-collection',
                    'description' => 'Mengelola kelompok soal kuis.',
                ],
            ],

            // KONTRIBUSI DAN KARYA
            'kontribusi-dan-karya' => [
                [
                    'name' => 'contribution-types.view',
                    'display_name' => 'Jenis Kontribusi',
                    'route_name' => 'admin.contribution-types.index',
                    'icon' => 'bi bi-list-check',
                    'description' => 'Mengelola jenis kontribusi anggota.',
                ],
                [
                    'name' => 'literary-works.view',
                    'display_name' => 'Karya Literasi',
                    'route_name' => 'admin.literary-works.index',
                    'icon' => 'bi bi-file-earmark-text',
                    'description' => 'Mengelola karya literasi anggota.',
                ],
            ],

            // KOMUNITAS DAN MODERASI
            'komunitas-dan-moderasi' => [
                [
                    'name' => 'forum.view',
                    'display_name' => 'Forum Diskusi',
                    'route_name' => 'admin.forum-topics.index',
                    'icon' => 'bi bi-chat-dots',
                    'description' => 'Mengelola forum dan diskusi anggota.',
                ],
            ],

            // LAYANAN AI
            'layanan-ai' => [
                [
                    'name' => 'ai-reading.manage',
                    'display_name' => 'Teman Baca AI',
                    'route_name' => 'admin.ai-reading.index',
                    'icon' => 'bi bi-robot',
                    'description' => 'Mengelola layanan Teman Baca AI.',
                ],
            ],

            // DATA MASTER
            'data-master' => [
                [
                    'name' => 'literacy-domains.manage',
                    'display_name' => 'Domain Literasi',
                    'route_name' => 'admin.literacy-domains.index',
                    'icon' => 'bi bi-grid',
                    'description' => 'Mengelola domain literasi.',
                ],
                [
                    'name' => 'question-topics.manage',
                    'display_name' => 'Topik Soal',
                    'route_name' => 'admin.question-topics.index',
                    'icon' => 'bi bi-tags',
                    'description' => 'Mengelola topik soal.',
                ],
            ],

            // XP DAN PANGKAT LITERASI
            'xp-dan-pangkat-literasi' => [
                [
                    'name' => 'xp.manage',
                    'display_name' => 'Pengaturan XP',
                    'route_name' => 'admin.xp-track-settings.index',
                    'icon' => 'bi bi-stars',
                    'description' => 'Mengelola pengaturan XP dan pangkat literasi.',
                ],
            ],

            // ANALITIK DAN LAPORAN
            'analitik-dan-laporan' => [
                [
                    'name' => 'reports.view',
                    'display_name' => 'Laporan',
                    'route_name' => 'admin.reports.index',
                    'icon' => 'bi bi-file-earmark-bar-graph',
                    'description' => 'Melihat laporan dan analitik PANGLIMA.',
                ],
            ],

            // PENGGUNA DAN HAK AKSES
            'pengguna-dan-hak-akses' => [
                [
                    'name' => 'roles.manage',
                    'display_name' => 'Manajemen Role',
                    'route_name' => 'admin.roles.index',
                    'icon' => 'bi bi-person-gear',
                    'description' => 'Mengelola role pengguna.',
                ],
                [
                    'name' => 'permissions.manage',
                    'display_name' => 'Manajemen Permission',
                    'route_name' => 'admin.permissions.index',
                    'icon' => 'bi bi-key',
                    'description' => 'Mengelola permission aplikasi.',
                ],
                [
                    'name' => 'modules.manage',
                    'display_name' => 'Manajemen Modul',
                    'route_name' => 'admin.modules.index',
                    'icon' => 'bi bi-grid-3x3-gap',
                    'description' => 'Mengelola kelompok menu aplikasi.',
                ],
            ],

            // PENGATURAN SISTEM
            'pengaturan-sistem' => [
                [
                    'name' => 'settings.manage',
                    'display_name' => 'Pengaturan Umum',
                    'route_name' => 'admin.settings.index',
                    'icon' => 'bi bi-sliders',
                    'description' => 'Mengelola pengaturan umum sistem.',
                ],
            ],
        ];

        foreach ($permissions as $moduleName => $items) {
            $module = Module::where('name', $moduleName)->firstOrFail();

            foreach ($items as $item) {
                Permission::updateOrCreate(
                    ['name' => $item['name']],
                    array_merge($item, [
                        'module_id' => $module->id,
                        'is_coming_soon' => false,
                    ])
                );
            }
        }
    }
}
