<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'                => $this->faker->words(2, true) . ' Service',
            'description'         => $this->faker->sentence(),
            'price'               => $this->faker->randomFloat(2, 20, 300),
            'available'           => $this->faker->boolean(80),
            'required_product_id' => null,
        ];
    }
}
