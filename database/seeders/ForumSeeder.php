<?php

namespace Database\Seeders;

use App\Models\Forum;
use Illuminate\Database\Seeder;

class ForumSeeder extends Seeder
{
    public function run(): void
    {
        $forums = [
            [
                'name' => 'Ruang Baca',
                'slug' => 'ruang-baca',
                'description' => 'Tempat berbagi cerita, ulasan, dan pengalaman membaca buku.',
                'icon' => 'bi-book',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Literasi Digital',
                'slug' => 'literasi-digital',
                'description' => 'Diskusi teknologi, internet, media digital, dan kecakapan digital.',
                'icon' => 'bi-laptop',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Pendidikan',
                'slug' => 'pendidikan',
                'description' => 'Berbagi pengetahuan, pengalaman belajar, dan dunia pendidikan.',
                'icon' => 'bi-mortarboard',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Budaya dan Sejarah',
                'slug' => 'budaya-sejarah',
                'description' => 'Mengenal budaya, sejarah, tradisi, dan kearifan lokal.',
                'icon' => 'bi-bank',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Lingkungan',
                'slug' => 'lingkungan',
                'description' => 'Diskusi kepedulian lingkungan, alam, dan kehidupan berkelanjutan.',
                'icon' => 'bi-tree',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Ruang Kreatif',
                'slug' => 'ruang-kreatif',
                'description' => 'Berbagi ide, karya, inspirasi, dan kreativitas.',
                'icon' => 'bi-lightbulb',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Obrolan Umum',
                'slug' => 'obrolan-umum',
                'description' => 'Ruang diskusi santai seputar kehidupan dan kegiatan literasi.',
                'icon' => 'bi-chat-dots',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Literasi Keluarga',
                'slug' => 'literasi-keluarga',
                'description' => 'Membahas budaya membaca di rumah, pengasuhan, dan pendidikan anak.',
                'icon' => 'bi-house-heart',
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Sains dan Teknologi',
                'slug' => 'sains-teknologi',
                'description' => 'Membahas ilmu pengetahuan, penemuan, teknologi, dan inovasi.',
                'icon' => 'bi-cpu',
                'sort_order' => 9,
                'is_active' => true,
            ],
            [
                'name' => 'Ekonomi dan Keuangan',
                'slug' => 'ekonomi-keuangan',
                'description' => 'Membahas literasi keuangan, menabung, kewirausahaan, dan ekonomi.',
                'icon' => 'bi-wallet2',
                'sort_order' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Sosial dan Kemasyarakatan',
                'slug' => 'sosial-kemasyarakatan',
                'description' => 'Membahas kepedulian sosial, gotong royong, dan pemberdayaan masyarakat.',
                'icon' => 'bi-people',
                'sort_order' => 11,
                'is_active' => true,
            ],
            [
                'name' => 'Sumedang dan Kearifan Lokal',
                'slug' => 'sumedang-kearifan-lokal',
                'description' => 'Mengenal sejarah, budaya, tradisi, kuliner, dan potensi Sumedang.',
                'icon' => 'bi-geo-alt',
                'sort_order' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Kegiatan Literasi',
                'slug' => 'kegiatan-literasi',
                'description' => 'Berbagi informasi kegiatan membaca, pelatihan, lomba, dan komunitas literasi.',
                'icon' => 'bi-calendar-event',
                'sort_order' => 13,
                'is_active' => true,
            ],
            [
                'name' => 'Tanya Jawab',
                'slug' => 'tanya-jawab',
                'description' => 'Tempat bertanya, meminta saran, dan saling berbagi solusi.',
                'icon' => 'bi-question-circle',
                'sort_order' => 14,
                'is_active' => true,
            ],
            [
                'name' => 'Hobi dan Komunitas',
                'slug' => 'hobi-komunitas',
                'description' => 'Berbagi minat, keterampilan, seni, olahraga, dan komunitas.',
                'icon' => 'bi-palette',
                'sort_order' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Opini dan Gagasan',
                'slug' => 'opini-gagasan',
                'description' => 'Menyampaikan pendapat, gagasan, kritik membangun, dan solusi.',
                'icon' => 'bi-lightbulb',
                'sort_order' => 16,
                'is_active' => true,
            ],
            [
                'name' => 'Kesehatan dan Kehidupan',
                'slug' => 'kesehatan-kehidupan',
                'description' => 'Berbagi pengetahuan tentang kesehatan, kebiasaan baik, dan kualitas hidup.',
                'icon' => 'bi-heart-pulse',
                'sort_order' => 17,
                'is_active' => true,
            ],
        ];

        foreach ($forums as $forum) {
            Forum::updateOrCreate(
                ['slug' => $forum['slug']],
                $forum
            );
        }
    }
}
