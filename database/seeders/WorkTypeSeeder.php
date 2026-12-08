<?php

namespace Database\Seeders;

use App\Models\WorkType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WorkTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Artikel', 'submission_type' => 'pdf', 'xp_track' => 'penjelajah', 'xp_amount' => 20],
            ['name' => 'Esai', 'submission_type' => 'pdf', 'xp_track' => 'penjelajah', 'xp_amount' => 20],
            ['name' => 'Puisi', 'submission_type' => 'pdf', 'xp_track' => 'penjelajah', 'xp_amount' => 15],
            ['name' => 'Cerpen', 'submission_type' => 'pdf', 'xp_track' => 'penjelajah', 'xp_amount' => 25],
            ['name' => 'Novel', 'submission_type' => 'pdf', 'xp_track' => 'cendekia', 'xp_amount' => 50],
            ['name' => 'Resensi Buku', 'submission_type' => 'pdf', 'xp_track' => 'penjelajah', 'xp_amount' => 20],
            ['name' => 'Jurnal Ilmiah', 'submission_type' => 'pdf', 'xp_track' => 'ksatria', 'xp_amount' => 75],
            ['name' => 'Karya Tulis Ilmiah', 'submission_type' => 'pdf', 'xp_track' => 'cendekia', 'xp_amount' => 50],
            ['name' => 'Buku Digital', 'submission_type' => 'pdf', 'xp_track' => 'ksatria', 'xp_amount' => 75],
            ['name' => 'Video Literasi', 'submission_type' => 'youtube', 'xp_track' => 'cendekia', 'xp_amount' => 40],
            ['name' => 'Infografis Literasi', 'submission_type' => 'image', 'xp_track' => 'penjelajah', 'xp_amount' => 20],
            ['name' => 'Karya Visual Literasi', 'submission_type' => 'image', 'xp_track' => 'penjelajah', 'xp_amount' => 20],
        ];

        foreach ($types as $index => $type) {
            WorkType::updateOrCreate(
                ['slug' => Str::slug($type['name'])],
                [
                    'name' => $type['name'],
                    'description' => 'Jenis karya literasi ' . strtolower($type['name']),
                    'submission_type' => $type['submission_type'],
                    'xp_track' => $type['xp_track'],
                    'xp_amount' => $type['xp_amount'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
