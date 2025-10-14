<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true), // Genera un nombre de producto con 3 palabras
            'description' => fake()->sentence(10), // Genera una descripción de unas 10 palabras
            'price' => fake()->randomFloat(2, 1, 1000),
        ];
    }
}
