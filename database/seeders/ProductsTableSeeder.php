<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductsTableSeeder extends Seeder
{
    public function run()
    {
        // Create some categories
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics'],
            ['name' => 'Clothing', 'slug' => 'clothing'],
            ['name' => 'Home & Garden', 'slug' => 'home-garden'],
            ['name' => 'Books', 'slug' => 'books'],
            ['name' => 'Sports', 'slug' => 'sports'],
        ];

        foreach ($categories as $categoryData) {
            $category = Category::firstOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );

            // Create 5 products for each category
            for ($i = 1; $i <= 5; $i++) {
                $name = "{$category->name} Product {$i}";
                $slug = Str::slug($name);
                
                Product::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $name,
                        'slug' => $slug,
                        'description' => "This is a test product in the {$category->name} category. " . 
                                      "This is a detailed description of the product.",
                        'short_description' => "A great {$category->name} product for all your needs.",
                        'price' => rand(1000, 10000) / 100, // Random price between 10.00 and 100.00
                        'compare_price' => rand(1200, 12000) / 100, // Slightly higher than price
                        'cost_per_item' => rand(500, 8000) / 100, // Cost between 5.00 and 80.00
                        'sku' => strtoupper(substr($category->name, 0, 3)) . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                        'barcode' => 'PROD' . rand(1000000000, 9999999999),
                        'quantity' => rand(0, 100),
                        'weight' => (string)(rand(1, 50) / 10), // 0.1 to 5.0 kg as string
                        'dimensions' => rand(5, 100) . 'x' . rand(5, 50) . 'x' . rand(5, 30), // LxWxH in cm
                        'is_visible' => rand(0, 1),
                        'is_featured' => rand(0, 1),
                        'is_bestseller' => rand(0, 1),
                        'is_new' => rand(0, 1),
                        'category_id' => $category->id,
                    ]
                );
            }
        }
        
        $this->command->info('Products and categories seeded successfully!');
    }
}
