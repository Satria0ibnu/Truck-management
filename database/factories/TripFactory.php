<?php

namespace Database\Factories;

use App\Models\Driver;
use App\Models\Truck;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Trip>
 */
class TripFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'truck_id' => Truck::factory(),
            'driver_id' => Driver::factory(),
            'start_location' => $this->faker->city(),
            'end_location' => $this->faker->city(),
            'distance' => $this->faker->numberBetween(10000, 500000), // dalam meter sesuai comment migrasimu
            'trip_date' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
