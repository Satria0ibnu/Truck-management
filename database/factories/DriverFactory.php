<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Driver>
 */
class DriverFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'license_number' => $this->faker->unique()->numerify('################'), // 16 digit
            'exp_sim' => $this->faker->dateTimeBetween('+1 week', '+1 year'),
            'experience_years' => $this->faker->numberBetween(1, 15),
        ];
    }
}
