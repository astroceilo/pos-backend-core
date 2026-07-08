<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $name = $this->faker->randomElement([
            'Food',
            'Beverage',
            'Snack',
            'Dessert',
            'Electronics',
            'Accessories',
            'Household',
            'Stationery',
            'Beauty',
            'Health',
            'Furniture',
            'Apparel',
        ]);

        return [
            'name' => $name,
            'slug' => $this->faker->unique()->slug(2),
            'description' => $this->faker->optional()->sentence(),
            'status' => $this->faker->boolean(90),
        ];
    }
}
