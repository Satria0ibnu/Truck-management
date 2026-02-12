<?php

namespace App\Service;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\Truck;
use Illuminate\Support\Facades\DB;

class TripService
{
    public function getAllTrips(int $perPage = 15)
    {
        return Trip::with(['truck', 'driver'])->latest()->paginate($perPage);
    }

    public function getTripById(int $id): Trip
    {
        return Trip::with(['truck', 'driver'])->findOrFail($id);
    }

    public function createTrip(array $data): Trip
    {
        return DB::transaction(function () use ($data) {
            $truck = Truck::findOrFail($data['truck_id']);

            // Truk harus available
            if ($truck->status !== 'available') {
                throw new \Exception('Truk sedang tidak tersedia (status: ' . $truck->status . ')');
            }

            // Update status truk menjadi on_trip
            $truck->update(['status' => 'on_trip']);

            return Trip::create($data);
        });
    }

    public function updateTrip(int $id, array $data): Trip
    {
        return DB::transaction(function () use ($id, $data) {
            $trip = Trip::findOrFail($id);

            // Jika truk diganti, urus status truk lama dan baru
            if (isset($data['truck_id']) && $trip->truck_id != $data['truck_id']) {
                // Kembalikan status truk lama
                $trip->truck->update(['status' => 'available']);

                // Set status truk baru
                $newTruck = Truck::findOrFail($data['truck_id']);
                if ($newTruck->status !== 'available') {
                    throw new \Exception('Truk baru tidak tersedia.');
                }
                $newTruck->update(['status' => 'on_trip']);
            }

            $trip->update($data);
            return $trip;
        });
    }

    public function deleteTrip(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $trip = Trip::findOrFail($id);

            // Kembalikan status truk menjadi available sebelum dihapus
            $trip->truck->update(['status' => 'available']);

            return $trip->delete();
        });
    }

    public function getAvailableTrucks()
    {
        return Truck::where('status', 'available')->get();
    }

    public function getAllTrucks()
    {
        return Truck::all();
    }

    public function getAllDrivers()
    {
        return Driver::all();
    }
}
