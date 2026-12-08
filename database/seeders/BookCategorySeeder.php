<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BookCategory;
use Illuminate\Support\Str;

class BookCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Fiksi',
            'Nonfiksi',
            'Pendidikan',
            'Ilmu Pengetahuan',
            'Agama',
            'Sejarah',
            'Sastra',
            'Teknologi',
            'Anak-anak',
            'Referensi',
        ];

        foreach ($categories as $index => $name) {
            BookCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
