<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Truck>
 */
class TruckFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'license_plate' => $this->faker->unique()->bothify('B #### ???'),
            'model' => $this->faker->randomElement(['Isuzu Giga', 'Hino Ranger', 'Mitsubishi Fuso']),
            'capacity' => $this->faker->numberBetween(5000, 20000), // dalam kg
            'exp_kir' => $this->faker->dateTimeBetween('+1 week', '+1 year'),
            'status' => 'available',
        ];
    }
}
