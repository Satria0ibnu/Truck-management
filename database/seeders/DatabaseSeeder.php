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
        // 1. Buat 10 Driver
        Driver::factory(10)->create();

        // 2. Buat Truck dengan berbagai status
        Truck::factory(5)->create(['status' => 'available']);
        Truck::factory(3)->create(['status' => 'on_trip']);
        Truck::factory(2)->create(['status' => 'maintenance']);

        // 3. Buat 20 Trip menggunakan ID yang sudah ada
        $truckIds = Truck::pluck('id');
        $driverIds = Driver::pluck('id');

        for ($i = 0; $i < 20; $i++) {
            Trip::factory()->create([
                'truck_id' => $truckIds->random(),
                'driver_id' => $driverIds->random(),
            ]);
        }
    }
}
