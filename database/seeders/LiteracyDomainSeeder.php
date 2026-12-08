<?php

namespace Database\Seeders;

use App\Models\LiteracyDomain;
use Illuminate\Database\Seeder;

class LiteracyDomainSeeder extends Seeder
{
    public function run(): void
    {
        $domains = [
            [
                'name' => 'Literasi Baca dan Tulis',
                'slug' => 'literasi-baca-tulis',
                'description' => 'Kemampuan membaca, memahami, menafsirkan, mengevaluasi, dan menghasilkan informasi tertulis untuk memperluas wawasan serta pengetahuan.',
                'icon' => 'bi bi-book-half',
                'sort_order' => 1,
            ],
            [
                'name' => 'Literasi Numerasi',
                'slug' => 'literasi-numerasi',
                'description' => 'Kemampuan menggunakan angka, simbol, data, dan konsep matematika untuk memahami serta menyelesaikan berbagai persoalan dalam kehidupan sehari-hari.',
                'icon' => 'bi bi-calculator',
                'sort_order' => 2,
            ],
            [
                'name' => 'Literasi Sains',
                'slug' => 'literasi-sains',
                'description' => 'Kemampuan memahami fenomena alam, menerapkan pengetahuan ilmiah, berpikir kritis, dan mengambil keputusan berdasarkan bukti.',
                'icon' => 'bi bi-lightbulb',
                'sort_order' => 3,
            ],
            [
                'name' => 'Literasi Digital',
                'slug' => 'literasi-digital',
                'description' => 'Kemampuan menggunakan teknologi digital secara cerdas, aman, kreatif, dan bertanggung jawab serta mengevaluasi informasi di ruang digital.',
                'icon' => 'bi bi-laptop',
                'sort_order' => 4,
            ],
            [
                'name' => 'Literasi Finansial',
                'slug' => 'literasi-finansial',
                'description' => 'Kemampuan memahami dan mengelola keuangan, menyusun anggaran, menabung, mengenali risiko, serta mengambil keputusan keuangan secara bijak.',
                'icon' => 'bi bi-wallet2',
                'sort_order' => 5,
            ],
            [
                'name' => 'Literasi Budaya dan Kewargaan',
                'slug' => 'literasi-budaya-kewargaan',
                'description' => 'Kemampuan memahami keberagaman budaya, sejarah, identitas bangsa, hak dan kewajiban warga negara, serta berpartisipasi dalam kehidupan bermasyarakat.',
                'icon' => 'bi bi-bank',
                'sort_order' => 6,
            ],
            [
                'name' => 'Literasi Lingkungan',
                'slug' => 'literasi-lingkungan',
                'description' => 'Kemampuan memahami isu lingkungan, menjaga kelestarian alam, mengelola sampah, menghemat sumber daya, dan menerapkan perilaku hidup berkelanjutan.',
                'icon' => 'bi bi-recycle',
                'sort_order' => 7,
            ],
            [
                'name' => 'Literasi Sosial',
                'slug' => 'literasi-sosial',
                'description' => 'Kemampuan memahami kehidupan sosial, membangun komunikasi, mengembangkan empati, bekerja sama, menghargai perbedaan, dan berkontribusi bagi masyarakat.',
                'icon' => 'bi bi-people',
                'sort_order' => 8,
            ],
        ];

        foreach ($domains as $domain) {
            LiteracyDomain::updateOrCreate(
                ['slug' => $domain['slug']],
                [
                    'name' => $domain['name'],
                    'description' => $domain['description'],
                    'icon' => $domain['icon'],
                    'sort_order' => $domain['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
