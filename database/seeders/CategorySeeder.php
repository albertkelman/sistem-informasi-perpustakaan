<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [ 
        ['name' => 'Fiksi', 'description' => 'Novel, cerpen, dan karya fiksi'], 
        ['name' => 'Non-Fiksi', 'description' => 'Biografi, sejarah, dan karya ilmiah populer'], 
        ['name' => 'Teknologi', 'description' => 'Pemrograman, komputer, dan teknik'], 
        ['name' => 'Pendidikan', 'description' => 'Buku pelajaran dan referensi akademik'], 
        ]; 
        
         foreach ($categories as $cat) { 
            Category::create($cat);
    }
    } 
    }