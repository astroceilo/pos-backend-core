<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Food', 'slug' => 'food', 'description' => 'Food items', 'status' => true],
            ['name' => 'Beverage', 'slug' => 'beverage', 'description' => 'Drinks and beverages', 'status' => true],
            ['name' => 'Snack', 'slug' => 'snack', 'description' => 'Light snacks', 'status' => true],
            ['name' => 'Dessert', 'slug' => 'dessert', 'description' => 'Sweet treats', 'status' => true],
            ['name' => 'Electronics', 'slug' => 'electronics', 'description' => 'Electronic devices', 'status' => true],
            ['name' => 'Accessories', 'slug' => 'accessories', 'description' => 'Useful accessories', 'status' => true],
            ['name' => 'Household', 'slug' => 'household', 'description' => 'Household essentials', 'status' => true],
            ['name' => 'Stationery', 'slug' => 'stationery', 'description' => 'Office supplies', 'status' => true],
            ['name' => 'Beauty', 'slug' => 'beauty', 'description' => 'Beauty products', 'status' => true],
            ['name' => 'Health', 'slug' => 'health', 'description' => 'Health and wellness', 'status' => true],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
