<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\booking>
 */
class bookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'service_id'=> Service::factory(),
            'date' => fake()->date(),
            'time'=> fake()->time(),
            'status'=> fake()->randomElement(['pending','confirmed', 'cancelled']),
        ];
    }
}
