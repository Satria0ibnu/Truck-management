<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Service\TripService;
use Illuminate\Http\Request;

class TripController extends Controller
{
    protected TripService $tripService;

    public function __construct(TripService $tripService)
    {
        $this->tripService = $tripService;
    }

    public function index(Request $request)
    {
        $trips = $this->tripService->getAllTrips($request->input('per_page', 15));
        return view('trips.index', compact('trips'));
    }

    public function create()
    {
        $trucks = $this->tripService->getAvailableTrucks();
        $drivers = $this->tripService->getAllDrivers();
        return view('trips.create', compact('trucks', 'drivers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'truck_id' => 'required|exists:trucks,id',
            'driver_id' => 'required|exists:drivers,id',
            'start_location' => 'required|string|max:255',
            'end_location' => 'required|string|max:255',
            'distance' => 'required|integer|min:0',
            'trip_date' => 'required|date',
        ]);

        try {
            $this->tripService->createTrip($validated);
            return redirect()->route('trips.index')->with('success', 'Trip berhasil dibuat');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id)
    {
        $trip = $this->tripService->getTripById($id);
        return view('trips.show', compact('trip'));
    }

    public function edit(int $id)
    {
        $trip = $this->tripService->getTripById($id);
        $trucks = $this->tripService->getAllTrucks(); // Ambil semua truk untuk edit
        $drivers = $this->tripService->getAllDrivers();

        return view('trips.edit', compact('trip', 'trucks', 'drivers'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'truck_id' => 'sometimes|required|exists:trucks,id',
            'driver_id' => 'sometimes|required|exists:drivers,id',
            'start_location' => 'sometimes|required|string|max:255',
            'end_location' => 'sometimes|required|string|max:255',
            'distance' => 'sometimes|required|integer|min:0',
            'trip_date' => 'sometimes|required|date',
        ]);

        try {
            $this->tripService->updateTrip($id, $validated);
            return redirect()->route('trips.index')->with('success', 'Trip berhasil diupdate');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->tripService->deleteTrip($id);
            return redirect()->route('trips.index')->with('success', 'Trip berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
