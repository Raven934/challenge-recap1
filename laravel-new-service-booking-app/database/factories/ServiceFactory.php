<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\service>
 */
class serviceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
           'title'=>fake()->title(),
           'description'=> fake()->paragraph(),
           'duration' => fake()->numberBetween(30, 100),
           'price'=> fake()->randomFloat(2, 10, 500),
           'image'=> fake()->imageURL()

        ];
    }
}
