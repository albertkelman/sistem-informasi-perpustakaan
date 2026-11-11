<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [ ['title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'category_id' => 1, 'stok' => 5], 
        ['title' => 'Bumi Manusia', 'author' => 'Pramoedya Ananta Toer', 'category_id' => 1, 'stok' => 3], 
        ['title' => 'Filosofi Teras', 'author' => 'Henry Manampiring', 'category_id' => 2, 'stok' => 4], 
        ['title' => 'Sapiens', 'author' => 'Yuval Noah Harari', 'category_id' => 2, 'stok' => 2], 
        ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'category_id' => 3, 'stok' => 6], 
        ['title' => 'The Pragmatic Programmer', 'author' => 'David Thomas', 'category_id' => 3, 'stok' => 4], 
        ['title' => 'Belajar Laravel', 'author' => 'Rahmat Awaludin', 'category_id' => 3, 'stok' => 3], 
        ['title' => 'Kalkulus Edisi 9', 'author' => 'Dale Varberg', 'category_id' => 4, 'stok' => 5], 
        ['title' => 'Fisika Dasar', 'author' => 'Halliday Resnick', 'category_id' => 4, 'stok' => 4], 
        ['title' => 'Algoritma dan Pemrograman', 'author' => 'Rinaldi Munir', 'category_id' => 4, 'stok' => 5], 
        ]; 
        foreach ($books as $book) 
            { Book::create($book); }
    }
}
