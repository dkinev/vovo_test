<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        return [
            'name' => $this->faker->words(3, true),
            'price' => $this->faker->randomFloat(2, 5, 5000),
            'category_id' => Category::factory(),
            'in_stock' => $this->faker->boolean(80), // 80% в наличии
            'rating' => $this->faker->randomFloat(1, 0, 5),
        ];
    }
}
