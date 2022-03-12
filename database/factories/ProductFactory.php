<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'id' => rand(999, 9999999),
            'name' => $this->faker->userName(),
            'in_stock' => $this->faker->boolean(),
        ];
    }

}
