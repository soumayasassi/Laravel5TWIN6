<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\Category;
use App\Models\Catalogue;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        return [
            'name' => $this->faker->words(3, true), // 3 mots aléatoires
            'description' => $this->faker->text(),
            'price' => $this->faker->randomFloat(2, 10, 500), // prix entre 10 et 500
            'stock' => $this->faker->numberBetween(0, 100),
            'category_id' => Category::factory(), // random category

        ];
    }
}
