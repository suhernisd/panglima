<?php

namespace Database\Seeders;

use App\Models\ContributionType;
use Illuminate\Database\Seeder;

class ContributionTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            // KARYA TULIS
            [
                'name' => 'Puisi',
                'slug' => 'puisi',
                'description' => 'Karya sastra berbentuk puisi.',
                'xp_track' => 'ksatria',
                'xp_amount' => 10,
                'sort_order' => 1,
            ],
            [
                'name' => 'Cerpen',
                'slug' => 'cerpen',
                'description' => 'Karya cerita pendek orisinal.',
                'xp_track' => 'ksatria',
                'xp_amount' => 30,
                'sort_order' => 2,
            ],
            [
                'name' => 'Artikel',
                'slug' => 'artikel',
                'description' => 'Artikel informatif dan edukatif.',
                'xp_track' => 'ksatria',
                'xp_amount' => 40,
                'sort_order' => 3,
            ],
            [
                'name' => 'Resensi Buku',
                'slug' => 'resensi-buku',
                'description' => 'Ulasan dan penilaian terhadap buku.',
                'xp_track' => 'cendekia',
                'xp_amount' => 20,
                'sort_order' => 4,
            ],
            [
                'name' => 'Resume Buku',
                'slug' => 'resume-buku',
                'description' => 'Ringkasan isi buku yang telah dibaca.',
                'xp_track' => 'cendekia',
                'xp_amount' => 15,
                'sort_order' => 5,
            ],

            // KONTRIBUSI BUKU
            [
                'name' => 'Berbagi Buku Digital',
                'slug' => 'berbagi-buku-digital',
                'description' => 'Kontribusi buku digital dengan hak distribusi yang sah.',
                'xp_track' => 'panglima',
                'xp_amount' => 100,
                'sort_order' => 6,
            ],

            // KEGIATAN LITERASI
            [
                'name' => 'Kunjungan Perpustakaan',
                'slug' => 'kunjungan-perpustakaan',
                'description' => 'Kunjungan dan aktivitas membaca di perpustakaan.',
                'xp_track' => 'penjelajah',
                'xp_amount' => 10,
                'sort_order' => 7,
            ],
            [
                'name' => 'Mengikuti Kegiatan Literasi',
                'slug' => 'mengikuti-kegiatan-literasi',
                'description' => 'Partisipasi dalam kegiatan literasi.',
                'xp_track' => 'penjelajah',
                'xp_amount' => 15,
                'sort_order' => 8,
            ],
            [
                'name' => 'Menyelenggarakan Kegiatan Literasi',
                'slug' => 'menyelenggarakan-kegiatan-literasi',
                'description' => 'Menginisiasi dan menyelenggarakan kegiatan literasi.',
                'xp_track' => 'panglima',
                'xp_amount' => 75,
                'sort_order' => 9,
            ],
            [
                'name' => 'Penggerak Literasi',
                'slug' => 'penggerak-literasi',
                'description' => 'Kontribusi nyata dalam menggerakkan literasi masyarakat.',
                'xp_track' => 'panglima',
                'xp_amount' => 100,
                'sort_order' => 10,
            ],
        ];

        foreach ($types as $type) {
            ContributionType::updateOrCreate(
                ['slug' => $type['slug']],
                array_merge($type, [
                    'requires_evidence' => true,
                    'is_active' => true,
                ])
            );
        }
    }
}
