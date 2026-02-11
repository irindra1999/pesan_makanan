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
            [
                'name' => 'Makanan Berat',
                'slug' => 'makanan-berat',
                'description' => 'Berbagai macam makanan berat seperti nasi goreng, mie goreng, dan lain-lain',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Makanan Ringan',
                'slug' => 'makanan-ringan',
                'description' => 'Cemilan dan makanan ringan seperti gorengan, bakso, dan lain-lain',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Minuman Dingin',
                'slug' => 'minuman-dingin',
                'description' => 'Minuman dingin seperti es teh, es jeruk, jus, dan lain-lain',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Minuman Hangat',
                'slug' => 'minuman-hangat',
                'description' => 'Minuman hangat seperti kopi, teh hangat, susu, dan lain-lain',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Dessert',
                'slug' => 'dessert',
                'description' => 'Pencuci mulut seperti puding, es krim, dan lain-lain',
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
