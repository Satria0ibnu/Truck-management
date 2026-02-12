<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Truck;
use App\Models\Trip;
use App\Service\TripService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TripServiceTest extends TestCase
{
    use RefreshDatabase;

    protected TripService $tripService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tripService = new TripService();
    }

    /** @test */
    public function it_can_create_trip_successfully()
    {
        $truck = Truck::factory()->create(['status' => 'available']);
        $driver = Driver::factory()->create();

        $data = [
            'truck_id' => $truck->id,
            'driver_id' => $driver->id,
            'start_location' => 'Jakarta',
            'end_location' => 'Bandung',
            'distance' => 150000, // Menggunakan meter sesuai schema
            'trip_date' => now()->format('Y-m-d'),
        ];

        $trip = $this->tripService->createTrip($data);

        $this->assertDatabaseHas('trips', ['id' => $trip->id]);
        $this->assertEquals('on_trip', $truck->fresh()->status);
    }

    /** @test */
    public function it_fails_to_create_trip_when_truck_id_is_invalid()
    {
        $driver = Driver::factory()->create();

        $data = [
            'truck_id' => 999,
            'driver_id' => $driver->id,
            'start_location' => 'Jakarta',
            'end_location' => 'Bandung',
            'distance' => 150000,
            'trip_date' => now()->format('Y-m-d'),
        ];

        $this->expectException(\Exception::class);

        $this->tripService->createTrip($data);
    }

    /** @test */
    public function it_fails_to_create_trip_when_driver_id_is_invalid()
    {
        $truck = Truck::factory()->create(['status' => 'available']);

        $data = [
            'truck_id' => $truck->id,
            'driver_id' => 888,
            'start_location' => 'Jakarta',
            'end_location' => 'Bandung',
            'distance' => 150000,
            'trip_date' => now()->format('Y-m-d'),
        ];

        $this->expectException(\Exception::class);

        $this->tripService->createTrip($data);
    }

    /** @test */
    public function it_cannot_create_trip_if_truck_status_is_not_available()
    {
        $truck = Truck::factory()->create(['status' => 'maintenance']);
        $driver = Driver::factory()->create();

        $data = [
            'truck_id' => $truck->id,
            'driver_id' => $driver->id,
            'start_location' => 'Jakarta',
            'end_location' => 'Bandung',
            'distance' => 150000,
            'trip_date' => now()->format('Y-m-d'),
        ];

        $this->expectException(\Exception::class);

        $this->tripService->createTrip($data);
    }
}
