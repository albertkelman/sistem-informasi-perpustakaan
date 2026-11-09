<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Fiksi',
                'description' => 'Buku-buku fiksi, novel, dan cerita rekaan.',
            ],
            [
                'name' => 'Non-Fiksi',
                'description' => 'Buku berdasarkan kisah nyata, fakta, atau sejarah.',
            ],
            [
                'name' => 'Teknologi',
                'description' => 'Buku pemrograman, ilmu komputer, dan teknologi.',
            ],
            [
                'name' => 'Sains',
                'description' => 'Buku pengetahuan alam, matematika, dan ilmu pengetahuan.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}