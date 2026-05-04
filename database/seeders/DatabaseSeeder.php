<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 6; $i++) {
            Article::create([
                'title' => "Artikel Trending Ke-$i",
                'desc'  => "Ini deskripsi otomatis buat artikel ke-$i. Gambarnya pake Picsum biar cakep.",
            ]);
        }
    }
}