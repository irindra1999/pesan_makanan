<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Makanan Berat
            [
                'category_id' => 1,
                'name' => 'Nasi Goreng Spesial',
                'slug' => 'nasi-goreng-spesial',
                'description' => 'Nasi goreng dengan telur, ayam, dan sayuran segar',
                'price' => 25000,
                'image' => null,
                'stock' => 50,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Mie Goreng Jawa',
                'slug' => 'mie-goreng-jawa',
                'description' => 'Mie goreng dengan bumbu khas Jawa dan topping melimpah',
                'price' => 22000,
                'image' => null,
                'stock' => 40,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => 1,
                'name' => 'Kwetiau Goreng',
                'slug' => 'kwetiau-goreng',
                'description' => 'Kwetiau goreng dengan seafood dan sayuran',
                'price' => 28000,
                'image' => null,
                'stock' => 30,
                'is_active' => true,
                'is_featured' => true,
            ],
            // Makanan Ringan
            [
                'category_id' => 2,
                'name' => 'Bakso Goreng',
                'slug' => 'bakso-goreng',
                'description' => 'Bakso goreng crispy dengan sambal',
                'price' => 15000,
                'image' => null,
                'stock' => 60,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => 2,
                'name' => 'Tahu Isi',
                'slug' => 'tahu-isi',
                'description' => 'Tahu isi sayuran dengan bumbu kacang',
                'price' => 12000,
                'image' => null,
                'stock' => 45,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => 2,
                'name' => 'Siomay',
                'slug' => 'siomay',
                'description' => 'Siomay ikan dengan sayuran dan saus kacang',
                'price' => 18000,
                'image' => null,
                'stock' => 35,
                'is_active' => true,
                'is_featured' => true,
            ],
            // Minuman Dingin
            [
                'category_id' => 3,
                'name' => 'Es Teh Manis',
                'slug' => 'es-teh-manis',
                'description' => 'Teh manis dingin dengan es batu',
                'price' => 8000,
                'image' => null,
                'stock' => 100,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => 3,
                'name' => 'Es Jeruk Segar',
                'slug' => 'es-jeruk-segar',
                'description' => 'Jeruk segar dengan es dan gula',
                'price' => 10000,
                'image' => null,
                'stock' => 80,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Jus Alpukat',
                'slug' => 'jus-alpukat',
                'description' => 'Jus alpukat segar dengan susu dan es krim',
                'price' => 15000,
                'image' => null,
                'stock' => 50,
                'is_active' => true,
                'is_featured' => true,
            ],
            // Minuman Hangat
            [
                'category_id' => 4,
                'name' => 'Kopi Hitam',
                'slug' => 'kopi-hitam',
                'description' => 'Kopi hitam panas dengan aroma khas',
                'price' => 8000,
                'image' => null,
                'stock' => 70,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => 4,
                'name' => 'Teh Hangat',
                'slug' => 'teh-hangat',
                'description' => 'Teh hangat dengan pilihan rasa',
                'price' => 6000,
                'image' => null,
                'stock' => 90,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => 4,
                'name' => 'Susu Hangat',
                'slug' => 'susu-hangat',
                'description' => 'Susu hangat dengan rasa vanilla',
                'price' => 12000,
                'image' => null,
                'stock' => 60,
                'is_active' => true,
                'is_featured' => true,
            ],
            // Dessert
            [
                'category_id' => 5,
                'name' => 'Puding Coklat',
                'slug' => 'puding-coklat',
                'description' => 'Puding coklat lembut dengan topping',
                'price' => 12000,
                'image' => null,
                'stock' => 40,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'Es Krim Vanilla',
                'slug' => 'es-krim-vanilla',
                'description' => 'Es krim vanilla dengan topping coklat',
                'price' => 15000,
                'image' => null,
                'stock' => 30,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => 5,
                'name' => 'Brownies',
                'slug' => 'brownies',
                'description' => 'Brownies lembut dengan coklat topping',
                'price' => 18000,
                'image' => null,
                'stock' => 25,
                'is_active' => true,
                'is_featured' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
