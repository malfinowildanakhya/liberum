<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Main Categories
        $fiksi = Category::create([
            'name' => 'Fiksi',
            'slug' => 'fiksi',
            'description' => 'Kategori untuk karya fiksi seperti novel, cerpen, puisi, dan lainnya',
            'type' => 'main',
            'icon' => 'book-open'
        ]);

        $nonFiksi = Category::create([
            'name' => 'Non-Fiksi',
            'slug' => 'non-fiksi',
            'description' => 'Kategori untuk karya non-fiksi seperti biografi, buku ilmiah, dan lainnya',
            'type' => 'main',
            'icon' => 'academic-cap'
        ]);

        // Fiksi Subcategories
        $fiksiSubcategories = [
            ['name' => 'Novel', 'slug' => 'novel', 'icon' => 'book'],
            ['name' => 'Cerpen', 'slug' => 'cerpen', 'icon' => 'document-text'],
            ['name' => 'Puisi', 'slug' => 'puisi', 'icon' => 'pencil'],
            ['name' => 'Dongeng', 'slug' => 'dongeng', 'icon' => 'sparkles'],
            ['name' => 'Komik', 'slug' => 'komik', 'icon' => 'photograph'],
            ['name' => 'Drama', 'slug' => 'drama', 'icon' => 'theater-masks'],
            ['name' => 'Thriller', 'slug' => 'thriller', 'icon' => 'exclamation'],
            ['name' => 'Romantis', 'slug' => 'romantis', 'icon' => 'heart'],
            ['name' => 'Horor', 'slug' => 'horor', 'icon' => 'ghost']
        ];

        foreach ($fiksiSubcategories as $sub) {
            Category::create([
                'name' => $sub['name'],
                'slug' => $sub['slug'],
                'description' => 'Kategori ' . $sub['name'] . ' dalam fiksi',
                'parent_id' => $fiksi->id,
                'type' => 'sub',
                'icon' => $sub['icon']
            ]);
        }

        // Non-Fiksi Subcategories
        $nonFiksiSubcategories = [
            ['name' => 'Biografi', 'slug' => 'biografi', 'icon' => 'user'],
            ['name' => 'Buku Ilmiah', 'slug' => 'buku-ilmiah', 'icon' => 'beaker'],
            ['name' => 'Karya Ilmiah', 'slug' => 'karya-ilmiah', 'icon' => 'document-report'],
            ['name' => 'Ensiklopedia', 'slug' => 'ensiklopedia', 'icon' => 'library'],
            ['name' => 'Kamus', 'slug' => 'kamus', 'icon' => 'translate'],
            ['name' => 'Atlas', 'slug' => 'atlas', 'icon' => 'map'],
            ['name' => 'Buku Pendidikan', 'slug' => 'buku-pendidikan', 'icon' => 'academic-cap']
        ];

        foreach ($nonFiksiSubcategories as $sub) {
            Category::create([
                'name' => $sub['name'],
                'slug' => $sub['slug'],
                'description' => 'Kategori ' . $sub['name'] . ' dalam non-fiksi',
                'parent_id' => $nonFiksi->id,
                'type' => 'sub',
                'icon' => $sub['icon']
            ]);
        }
    }
} 