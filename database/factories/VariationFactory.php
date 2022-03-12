<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Variation;
use Illuminate\Database\Eloquent\Factories\Factory;

class VariationFactory extends Factory
{
    protected $model = Variation::class;

    public function definition(): array
    {
        return [
            'id' => rand(999, 9999999),
            'product_id' => Product::factory(),
            'ean' => $this->faker->ean13(),
            'data' => []
        ];
    }

}
