<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\Truck;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Buat 10 Driver
        Driver::factory(10)->create();

        // Buat 5 Truck dengan status beragam
        Truck::factory()->create(['status' => 'available', 'model' => 'Isuzu Giga']);
        Truck::factory()->create(['status' => 'available', 'model' => 'Hino Ranger']);
        Truck::factory()->create(['status' => 'on_trip', 'model' => 'Mitsubishi Fuso']);
        Truck::factory()->create(['status' => 'maintenance', 'model' => 'Isuzu Elf']);
        Truck::factory()->create(['status' => 'available', 'model' => 'Scania R450']);

        // Buat 20 Trip acak menggunakan Truck dan Driver yang sudah ada
        Trip::factory(20)->create([
            'truck_id' => Truck::all()->random()->id,
            'driver_id' => Driver::all()->random()->id,
        ]);
    }
}
