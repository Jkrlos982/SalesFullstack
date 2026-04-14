<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => $this->faker->words(3, true),
            'description' => $this->faker->sentence(),
            'price'       => $this->faker->randomFloat(2, 10, 500),
            'stock'       => $this->faker->randomElement([0, 0, 5, 10, 20, 50, 100]),
            'active'      => $this->faker->boolean(85),
        ];
    }
}
